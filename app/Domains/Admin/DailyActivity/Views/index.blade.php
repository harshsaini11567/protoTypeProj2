@extends('Layouts::app')
@section('title', 'Daily Activities')

@section('custom_css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.0/css/responsive.dataTables.min.css">

<link href="{{ asset('admin-assets/vendor/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
<!-- CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">

<style>
.select2-container {
    width: 100% !important;
}

.activity-item .btn {
    height: 45px;
}
.daterangepicker td.active, .daterangepicker td.active:hover {
    background-color: #357ebd;
    border-color: transparent;
    color: #000;
}
.daterangepicker .drp-buttons .btn{
    color:#000;
}
    </style>
@endsection

@section('main-content')
<div class="content_area">
    <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">Daily Activities</h2>

        <div class="top_right_panel d-flex">
            <a href="javascript:void(0);" class="fill-btn btnAddActivity">
                Create Activity
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="table-responsive common_table">
                    {{$dataTable->table(['class' => 'table mb-0', 'style' => 'width:100%;', 'id' => 'activity-table'])}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom_js')
@include('DailyActivity::partials.script')
@endsection