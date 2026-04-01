@extends('layouts.default')
@section('title', 'Toner Cartridge Dashboard')
@section('content')
<div class="panel">
    <div class="container mt-4">
        <div class="row">

            <!-- Assigned Tickets Box -->
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-warning h-100" style="cursor:pointer;" data-bs-toggle="collapse" data-bs-target="#totalComplaints">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fa-solid fa-tasks me-2"></i> Total Requests</h5>
                        <h2 class="card-text">{{ $totalTickets->count() }}</h2>
                    </div>
                </div>
            </div>

            <!-- Closed Tickets Box -->
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-success h-100" style="cursor:pointer;" data-bs-toggle="collapse" data-bs-target="#closedComplaints">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fa-solid fa-check me-2"></i> Closed Requests</h5>
                        <h2 class="card-text">{{ $closedTickets->count() }}</h2>
                    </div>
                </div>
            </div>
            <!-- Open Tickets Box -->
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-info h-100" style="cursor:pointer;" data-bs-toggle="collapse" data-bs-target="#openComplaints">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fa-solid fa-clock me-2"></i> Open Requests</h5>
                        <h2 class="card-text">{{ $openTickets->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="collapse mt-3" id="totalComplaints">
            <div class="card card-body">
                <h5>Your Total Requests</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Printer Model No.</th>
                                <th>Toner Model No.</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($totalTickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ticket->printer_model_no }}</td>
                                <td>{{ $ticket->toner_model_no }}</td>

                                <td>
                                    <span class="badge bg-warning text-dark">{{ $ticket->status }}</span>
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

        <div class="collapse mt-3" id="closedComplaints">
            <div class="card card-body">
                <h5>Your Closed Requests</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>SN.</th>
                                <th>Printer Model No.</th>
                                <th>Toner Model No.</th>
                                <th>Status</th>
                                <th>Closed At</th>
                                <th>Closing Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($closedTickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ticket->printer_model_no }}</td>
                                <td>{{ $ticket->toner_model_no }}</td>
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
        <div class="collapse mt-3" id="openComplaints">
            <div class="card card-body">
                <h5>Your Open Requests</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>SN.</th>
                                <th>Printer Model No.</th>
                                <th>Toner Model No.</th>
                                <th>Status</th>
                                <th>Close Call</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($openTickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ticket->printer_model_no }}</td>
                                <td>{{ $ticket->toner_model_no }}</td>
                                <td><span class="badge bg-primary">Open</span></td>
                                <td>
                                    <button class="close-call-btn btn btn-primary btn-sm"
                                        data-id="{{ $ticket->id }}"
                                        data-printer="{{ $ticket->printer_model_no }}"
                                        data-toner="{{ $ticket->toner_model_no }}">
                                        Close Call
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No open tickets</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="closeRemarkModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Close Call Remark</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- <textarea class="form-control mb-3" id="close_remark" placeholder="Enter close remark"></textarea> -->
                    <div class="mb-3">
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="close_remark" id="close_remark" value="New Toner/Ink Cartridge has been installed successfully !" required>
                                <label class="form-check-label" for="close_remark">✅ New Toner/Ink Cartridge has been installed successfully ! </label>
                            </div>

                            <!-- <div class="form-check">
                                <input class="form-check-input" type="radio" name="close_remark" id="partially_satisfied" value="Partially Satisfied">
                                <label class="form-check-label" for="partially_satisfied">New Toner has been installed successfully ! </label>
                            </div> -->
                        </div>
                    </div>

                    <input type="hidden" id="request_id">
                    <input type="hidden" id="printer_model_no">
                    <input type="hidden" id="toner_model_no">

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" id="submitCloseRemark">Submit</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    const closeModalInstance = new bootstrap.Modal(document.getElementById('closeRemarkModal'));

    document.querySelectorAll('.close-call-btn').forEach(btn => {

        btn.addEventListener('click', function() {

            document.getElementById('request_id').value = this.dataset.id;
            document.getElementById('printer_model_no').value = this.dataset.printer;
            document.getElementById('toner_model_no').value = this.dataset.toner;

            closeModalInstance.show();

        });

    });

    function closeModal() {
        closeModalInstance.hide();
    }

    function closeModal() {
        document.getElementById('closeRemarkModal').style.display = 'none';
    }


    document.getElementById('submitCloseRemark').addEventListener('click', function() {

        const requestData = {
            request_id: document.getElementById('request_id').value,
            printer_model_no: document.getElementById('printer_model_no').value,
            toner_model_no: document.getElementById('toner_model_no').value,
            close_remark: document.getElementById('close_remark').value,
            _token: "{{ csrf_token() }}"
        };

        fetch("{{ route('toner.close-call') }}", {

                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify(requestData)

            })
            .then(response => response.json())
            .then(data => {

                if (data.success) {
                    alert('Call closed successfully!');
                    location.reload();
                } else {
                    alert('Something went wrong!');
                }

            });

    });
</script>
@endpush