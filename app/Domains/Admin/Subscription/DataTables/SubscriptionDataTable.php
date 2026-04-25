<?php

namespace App\Domains\Admin\Subscription\DataTables;

use App\Domains\Core\Subscription\Models\UserSubscription;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Gate;

class SubscriptionDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->addColumn('user_name', fn($sub) => $sub->user?->name ?? '-')
            ->addColumn('plan_name', fn($sub) => $sub->plan?->name ?? '-')
            ->editColumn('price', function ($sub) {
                if ($sub->plan) {
                    // $currency = $sub->plan->currency ?? '';
                    // $price = number_format($sub->plan->price, 2);
                    return formatPrice($sub->plan->price, $sub->plan->currency) ?? '';
                }
                return '-';
            })
            ->editColumn(
                'start_date',
                fn($sub) =>
                $sub->start_date ? \Carbon\Carbon::parse($sub->start_date)->format(config('constant.date_format.date')) : '-'
            )
            ->editColumn(
                'end_date',
                fn($sub) =>
                $sub->end_date ? \Carbon\Carbon::parse($sub->end_date)->format(config('constant.date_format.date')) : '-'
            )
            ->editColumn('status', function ($sub) {

                $statusColors = [
                    'active'            => 'success',
                    'expired'           => 'danger',
                    'cancelled'         => 'warning',
                    'active_cancelled'  => 'info',
                    'in_grace'          => 'secondary',
                ];

                $statusLabels = config('constant.subscription_status');

                $color = $statusColors[$sub->status] ?? 'secondary';
                $label = $statusLabels[$sub->status] ?? ucfirst($sub->status);

                return '<span class="badge bg-' . $color . '">' . $label . '</span>';
            })
            ->editColumn(
                'created_at',
                fn($sub) =>
                $sub->created_at?->format(config('constant.date_format.date_time')) ?? '-'
            )

            ->addColumn('action', function ($record) {
                $actionHtml = '<div class="action-col">';
                if (Gate::check('subscription_plan_show')) {
                    $actionHtml .= view('Components::action-button', [
                        'route' => route('subscriptions.show', $record->id),
                        'class' => 'btnViewSubscription',
                        'btnType' => 'view',
                    ])->render();
                }
                $actionHtml .= '</div>';
                return $actionHtml;
            })

            ->rawColumns(['status', 'action'])

            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereHas('user', function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%{$keyword}%");
                });
            })
            ->filterColumn('plan_name', function ($query, $keyword) {
                $query->whereHas('plan', function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%{$keyword}%");
                });
            })
            ->filterColumn('price', function ($query, $keyword) {
                $query->whereHas('plan', function ($q) use ($keyword) {
                    $q->where('price', 'LIKE', "%{$keyword}%");
                });
            })
            ->filterColumn('currency', function ($query, $keyword) {
                $query->whereHas('plan', function ($q) use ($keyword) {
                    $q->where('currency', 'LIKE', "%{$keyword}%");
                });
            })
            ->orderColumn('user_name', function ($query, $order) {
                $query->join('users', 'users.id', '=', 'user_subscriptions.user_id')
                    ->orderBy('users.name', $order)
                    ->select('user_subscriptions.*');
            })
            ->orderColumn('plan_name', function ($query, $order) {
                $query->join('subscription_plans as plans', 'plans.id', '=', 'user_subscriptions.plan_id')
                    ->orderBy('plans.name', $order)
                    ->select('user_subscriptions.*');
            })
            ->orderColumn('price', function ($query, $order) {
                $query->join('subscription_plans as plans', 'plans.id', '=', 'user_subscriptions.plan_id')
                    ->orderBy('plans.price', $order)
                    ->select('user_subscriptions.*');
            })
            ->orderColumn('currency', function ($query, $order) {
                $query->join('subscription_plans as plans', 'plans.id', '=', 'user_subscriptions.plan_id')
                    ->orderBy('plans.currency', $order)
                    ->select('user_subscriptions.*');
            });
    }

    public function query(UserSubscription $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['plan', 'user'])
            ->whereIn('user_subscriptions.status', ['active', 'active_cancelled', 'in_grace']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('subscription-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(7, 'desc')
            ->parameters([
                'responsive' => true,
                'language' => ['emptyTable' => 'No subscriptions available'],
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

            Column::make('user_name')->title(trans('cruds.subscription.fields.name')),
            Column::make('plan_name')->title(trans('cruds.subscription.fields.plan')),
            Column::make('price')->title(trans('cruds.subscription.fields.price')),
            Column::make('start_date')->title(trans('cruds.subscription.fields.start_date')),
            Column::make('end_date')->title(trans('cruds.subscription.fields.end_date')),
            Column::make('status')->title(trans('cruds.subscription.fields.status')),
            Column::make('created_at')->title(trans('cruds.subscription.fields.created_at')),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'subscriptions_' . date('YmdHis');
    }
}
