@extends('Layouts::app')
@section('title', 'Projects')

@section('custom_css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.0/css/responsive.dataTables.min.css">

<link href="{{ asset('admin-assets/vendor/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
<style>
input[type="date"] {
    appearance: auto;
    -webkit-appearance: auto;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    display: block;
    cursor: pointer;
}
 </style>   
@endsection

@section('main-content')
<div class="content_area">
    <div class="d-flex align-items-center justify-content-between main-title-area">
        <h2 class="main-title">Projects</h2>

        <div class="top_right_panel d-flex">
            <a href="javascript:void(0);" class="fill-btn btnAddProject">
                Create Project
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="table-responsive common_table">
                    {{$dataTable->table([
                        'class' => 'table mb-0',
                        'style' => 'width:100%;',
                        'id' => 'project-table'
                    ])}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom_js')
@include('Project::partials.script')
@endsection