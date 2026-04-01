@extends('layouts.default')
@section('title', 'All Tickets')
@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="panel">
    @if(Session::has('success'))
    <div class="alert alert-success">
        {{ Session::get('success') }}
    </div>
    @endif
    <div class="panel-heading card-bg-color text-white d-flex justify-content-between align-items-center">
        <h4 class="panel-title mb-0">
            <i class="fa-solid fa-print"></i> All Tickets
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
                            <th>Assign To</th>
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
                            <td>@if($ticket->status == 'closed')
                                <span class="btn btn-success">Closed</span>
                                @else
                                <span class="btn btn-danger">Pending</span>
                                @endif
                            </td>
                            <td>{{ $ticket->status== 'closed' ? $ticket->closed_by : '' }}</td>
                            <td>{{ $ticket->close_date ? $ticket->close_date->format('d-m-y') : '' }}</td>
                            <td>
                                <select class="assign-user form-control btn-primary" data-request-id="{{ $ticket->id }}" name="assign_user">
                                    <option value="">Assign Call</option>
                                    @foreach ($eng_users as $user)
                                    <option value="{{ $user->id }}" @if($ticket->closed_by == $user->name) selected @endif >{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </td>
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
@push('scripts')
<script>
    document.querySelectorAll('.assign-user').forEach(function(select) {
        select.addEventListener('change', function() {
            let userId = this.value;
            let requestId = this.dataset.requestId;
            if (userId) {
                fetch('/toner/all-requests-assign', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            request_id: requestId,
                            user_id: userId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'User Assigned Successfully'
                            });
                            location.reload();
                        } else if (data.low_quantity) {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Toner quantity is low!'
                            })
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong!'
                            })
                        }
                    })
                    .catch(error => console.error(error));
            }
        });
    });
</script>
@endpush