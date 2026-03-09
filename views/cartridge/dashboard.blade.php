@extends('layouts.default')
@section('title', 'Toner Cartridge Dashboard')
@section('content')
<div class="panel">
    <div class="panel-heading card-bg-color text-white">
        <h4 class="panel-title"><i class="fa-solid fa-print"></i> Toner Cartridge Dashboard</h4>
    </div>
    <div class="panel-body">
        <h4 class="panel-title mt-4">Toner Request Refill Management</h4>
        <div class="row">
            <!-- Toner Requests -->
            <div class="col-xl-4 col-md-6">
                <div class="widget widget-stats bg-blue">
                    <div class="stats-icon"><i class="fa fa-print"></i></div>
                    <div class="stats-info">
                        <h4>Toner Requests</h4>
                        <p>0</p>
                    </div>
                    <div class="stats-link">
                        <a href="{{ url('toner/requests') }}">View Detail <i class="fa fa-arrow-alt-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Refill In Progress -->
            <div class="col-xl-4 col-md-6">
                <div class="widget widget-stats bg-secondary">
                    <div class="stats-icon"><i class="fa fa-screwdriver-wrench"></i></div>
                    <div class="stats-info">
                        <h4>Refill In Progress</h4>
                        <p>0</p>
                    </div>
                    <div class="stats-link">
                        <a href="{{ url('toner/refill-progress') }}">View Detail <i class="fa fa-arrow-alt-circle-right"></i></a>
                    </div>
                </div>
            </div>
            <!-- Completed Refills -->
            <div class="col-xl-4 col-md-6">
                <div class="widget widget-stats bg-purple">
                    <div class="stats-icon"><i class="fa fa-circle-check"></i></div>
                    <div class="stats-info">
                        <h4>Refill Completed</h4>
                        <p>0</p>
                    </div>
                    <div class="stats-link">
                        <a href="{{ url('toner/completed') }}">View Detail <i class="fa fa-arrow-alt-circle-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <h4 class="panel-title mt-4">Toner Stock Management</h4>
        <div class="row">
            <div class="col-xl-6">
                <div class="widget widget-stats bg-blue">
                    <div class="stats-icon"><i class="fa fa-plus-circle"></i></div>
                    <div class="stats-info">
                        <h4>Manage Stock</h4>
                        <p>{{ $total_toners }}</p>
                    </div>
                    <div class="stats-link">
                        <a href="{{ url('/toners') }}">View Detail <i class="fa fa-arrow-alt-circle-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                @php
                if($total_toners < 7){
                    $status_class='bg-danger' ;
                    $status_text='Low' ;
                    $status_icon='<i class="fa fa-exclamation-triangle"></i>' ;
                    } elseif($total_toners>= 7 && $total_toners <= 15){
                        $status_class='bg-warning' ; 
                        $status_text='Average' ;
                        $status_icon='<i class="fa fa-exclamation-circle"></i>' ;
                        } else {
                        $status_class='bg-success' ;
                        $status_text='Good / High' ;
                        $status_icon='<i class="fa fa-check-circle"></i>' ;
                        }
                        @endphp

                        <div class="widget widget-stats {{ $status_class }}">
                        <div class="stats-icon">{!! $status_icon !!}</div>
                        <div class="stats-info">
                            <h4>Stock Status</h4>
                            <p>{{ $total_toners }} - {{ $status_text }}</p>
                        </div>
                        <div class="stats-link">
                            <a href="#">View Stock <i class="fa fa-arrow-alt-circle-right"></i></a>
                        </div>
            </div>
        </div>
    </div>

</div>
</div>
</div>
@endsection
@push('scripts')
@endpush