<?php

namespace App\Domains\Admin\Transaction\DataTables;

use App\Domains\Core\Subscription\Models\Transaction;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Gate;

class TransactionDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            // ->editColumn('name', fn($trx) => ucwords($trx->user_name) ?? '-')
            // ->editColumn('name', fn($trx) => $trx->user?->name ?? '-')
            ->editColumn('name', function ($trx) {
                return $trx->user?->name 
                    ?? ($trx->user_data['name'] ?? $trx->user_data ?? '-') ;
            })

            ->editColumn('plan_name', fn($trx) => $trx->subscription?->plan?->name ?? '-')
            // ->editColumn('plan_name', fn($trx) => $trx->plan_name ?? '-')
            ->editColumn('amount', fn($trx) => formatPrice($trx->amount, $trx->currency) ?? '-')
            ->editColumn('payment_status', function ($trx) {
                $statusColors = [
                    'pending'   => 'warning',
                    'paid'      => 'success',
                    'failed'    => 'danger',
                ];
                $color = $statusColors[$trx->payment_status] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . ucfirst($trx->payment_status) . '</span>';
            })
            ->editColumn('payment_method', fn($trx) => ucfirst($trx->payment_method))
            ->editColumn('created_at', fn($trx) => $trx->created_at->format(config('constant.date_format.date_time')))
            // ->addColumn('action', function ($trx) {
            //     $actions = '';
            //     if (Gate::allows('transaction_show')) {
            //         $actions .= '<a href="javascript:void(0);" data-href="' . route('transactions.show', $trx->id) . '" class="btnViewTransaction btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Show"><i class="ri-eye-line"></i></a>';
            //     }
            //     return $actions;
            // })
            ->addColumn('action', function ($record) {
                $actionHtml = '<div class="action-col">';
                if (Gate::check('transaction_show')) {
                    $actionHtml .= view('Components::action-button', [
                        'route' => route('transactions.show', $record->id),
                        'class' => 'btnViewTransaction',
                        'btnType' => 'view',
                    ])->render();
                }
                $actionHtml .= '</div>';
                return $actionHtml;
            })
            ->filterColumn('name', function ($query, $keyword) {
                $query->whereHas('user', function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(name) like ?', ["%" . strtolower($keyword) . "%"]);
                });
            })
            ->filterColumn('plan_name', function ($query, $keyword) {
                $query->whereHas('subscription.plan', function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(name) like ?', ["%" . strtolower($keyword) . "%"]);
                });
            })
            ->orderColumn('name', function ($query, $order) {
                $query->join('users', 'users.id', '=', 'transactions.user_id')
                    ->orderBy('users.name', $order)
                    ->select('transactions.*');
            })
            ->orderColumn('plan_name', function ($query, $order) {
                $query->join('user_subscriptions', 'user_subscriptions.id', '=', 'transactions.subscription_id')
                    ->join('subscription_plans as plans', 'plans.id', '=', 'user_subscriptions.plan_id')
                    ->orderBy('plans.name', $order)
                    ->select('transactions.*');
            })


            ->rawColumns(['payment_status', 'action']);
    }

    public function query(Transaction $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['user', 'subscription.plan'])
            ->select('transactions.*');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('transaction-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(6, 'desc')
            ->parameters([
                'responsive' => true,
                'language' => ['emptyTable' => 'No transactions available'],
                'pagingType' => 'simple_numbers',
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title(trans('global.sno'))
                ->orderable(false)
                ->searchable(false)
                ->width(30)
                ->addClass('dt-sno'),

            Column::make('name')->title(trans('cruds.transaction.fields.name')),
            Column::make('plan_name')->title(trans('cruds.transaction.fields.plan')),
            Column::make('amount')->title(trans('cruds.transaction.fields.amount')),
            Column::make('payment_status')->title(trans('cruds.transaction.fields.payment_status')),
            Column::make('payment_method')->title(trans('cruds.transaction.fields.payment_method')),
            Column::make('created_at')->title(trans('cruds.transaction.fields.created_at')),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'transactions_' . date('YmdHis');
    }
}
