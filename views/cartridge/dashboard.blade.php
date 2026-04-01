@extends('layouts.default')
@section('title', 'Toner Cartridge Dashboard')
@section('content')
<div class="panel">
    <div class="panel-heading card-bg-color text-white">
        <h4 class="panel-title"><i class="fa-solid fa-print"></i> Toner Cartridge Dashboard</h4>
    </div>
    <div class="panel-body">
        <h4 class="panel-title mt-4">Toner Request Refill and Stock Management</h4>
        <div class="row">
            <div class="col-md-3">
                <div class="widget widget-stats bg-primary">
                    <div class="stats-icon"><i class="fa fa-print"></i></div>
                    <div class="stats-info">
                        <h4>Total Toner Requests</h4>
                        <p>{{ $total_tickets }}</p>
                    </div>
                    <div class="stats-link">
                        <a href="{{ url('toner/all-requests') }}">View Details <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="widget widget-stats bg-success">
                    <div class="stats-icon"><i class="fa fa-check-circle"></i></div>
                    <div class="stats-info">
                        <h4>Closed Requests</h4>
                        <p>{{ $total_closed_tickets }}</p>
                    </div>
                    <div class="stats-link">
                        <a href="{{ url('toner/closed-requests') }}">View Details <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="widget widget-stats bg-info">
                    <div class="stats-icon"><i class="fa fa-boxes"></i></div>
                    <div class="stats-info">
                        <h4>Total Toners</h4>
                        <p>{{ $total_toners }}</p>
                    </div>
                    <div class="stats-link">
                        <a href="{{ url('/all-stock') }}">Manage Stock <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="widget widget-stats bg-warning">
                    <div class="stats-icon"><i class="fa fa-boxes"></i></div>
                    <div class="stats-info">
                        <h4>Stock Report</h4>
                        <p>All Transactions</p>
                    </div>
                    <div class="stats-link">
                         <a href="{{ url('/toner-transactions') }}">View Reports <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

           
        </div>
    </div>
</div>
@endsection
@push('scripts')
@endpush