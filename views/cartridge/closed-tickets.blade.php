@extends('layouts.default')
@section('title', 'All Tickets')
@section('content')
<div class="panel">
    @if(Session::has('success'))
    <div class="alert alert-success">
        {{ Session::get('success') }}
    </div>
    @endif
    <div class="panel-heading card-bg-color text-white d-flex justify-content-between align-items-center">
        <h4 class="panel-title mb-0">
            <i class="fa-solid fa-print"></i> Closed Tickets
        </h4>
        <a href="{{ url('cartridge-ticket') }}" class="btn btn-secondary btn-sm" target="_blank">
            <i class="fa-solid fa-plus"></i> Add New Ticket
        </a>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>SN.</th>
                            <th>Requested By</th>
                            <th>Printer Model No.</th>
                            <th>Toner Model No.</th>
                            <th>Requested Date</th>
                            <th>Status</th>
                            <th>Closed By</th>
                            <th>Closed Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $ticket->requested_by }}</td>
                            <td>{{ $ticket->printer_model_no }}</td>
                            <td>{{ $ticket->toner_model_no }}</td>
                            <td>{{ $ticket->request_date->format('d-m-y') }}</td>
                            <td>{{ $ticket->status == 'completed' ? 'Completed' : 'Pending' }}</td>
                            <td>@if($ticket->status == 'closed') {{ $ticket->closed_by }} @else - @endif</td>
                            <td>{{ $ticket->close_date->format('d-m-y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No Toner Records Found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <a href="{{ url('toner-dashboard') }}" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-2"></i>Toner Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection