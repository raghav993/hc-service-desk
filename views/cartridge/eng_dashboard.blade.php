@extends('layouts.default')
@section('title', 'Toner Cartridge Dashboard')
@section('content')
<div class="panel">
    <div class="container mt-4">
        <div class="row">

            <!-- Assigned Tickets Box -->
            <div class="col-md-6 mb-3">
                <div class="card text-white bg-warning h-100" style="cursor:pointer;" data-bs-toggle="collapse" data-bs-target="#assignedTable">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fa-solid fa-tasks me-2"></i> Assigned Requests</h5>
                        <h2 class="card-text">{{ $assignedTickets->count() }}</h2>
                    </div>
                </div>
            </div>

            <!-- Closed Tickets Box -->
            <div class="col-md-6 mb-3">
                <div class="card text-white bg-success h-100" style="cursor:pointer;" data-bs-toggle="collapse" data-bs-target="#closedTable">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fa-solid fa-check me-2"></i> Closed Requests</h5>
                        <h2 class="card-text">{{ $closedTickets->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="collapse mt-3" id="assignedTable">
            <div class="card card-body">
                <h5>Your Assigned Requests</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Requested By</th>
                                <th>Printer Model No.</th>
                                <th>Toner Model No.</th>
                                <th>Department</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignedTickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ticket->requested_by }}</td>
                                <td>{{ $ticket->printer_model_no }}</td>
                                <td>{{ $ticket->toner_model_no }}</td>
                                <td>---</td>
                                <td>
                                    <span class="badge bg-warning text-dark">Assigned</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No assigned tickets</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="collapse mt-3" id="closedTable">
            <div class="card card-body">
                <h5>Your Closed Requests</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Requested By</th>
                                <th>Printer Model No.</th>
                                <th>Toner Model No.</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Closed At</th>
                                <th>Closing Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($closedTickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ticket->requested_by }}</td>
                                <td>{{ $ticket->printer_model_no }}</td>
                                <td>{{ $ticket->toner_model_no }}</td>
                                <td>---</td>
                                <td><span class="badge bg-success">Closed</span></td>
                                <td>{{ $ticket->close_date->format('d-m-Y H:i') }}</td>
                                <td>{{ $ticket->closing_remark }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No closed tickets</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
   
</script>
@endpush