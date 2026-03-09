@extends('layouts.default')
@section('title', 'Toner Cartridge Refill Request')
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="m-3"><i class="fa-solid fa-print me-2 "></i>Toner Cartridge Refill Request</h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ url('/submit-cartridge-request') }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            <!-- Department -->
                            <div class="col-md-6">
                                <label class="form-label">Department/Section</label>
                                <select class="form-select" name="priority">
                                    <option value="">Select Section</option>
                                    @foreach ($case_types as $case_type)
                                    <option value="{{ $case_type->id }}">{{ $case_type->skey }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Location -->
                            <div class="col-md-6">
                                <label class="form-label">Office Location</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-location-dot"></i></span>
                                    <input type="text" class="form-control" name="location" placeholder="Office location">
                                </div>
                            </div>

                            <!-- Printer Model -->
                            <div class="col-md-6">
                                <label class="form-label">Printer Model</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-print"></i></span>
                                    <input type="text" class="form-control" name="printer_model" placeholder="Printer model">
                                </div>
                            </div>

                            <!-- Cartridge Number -->
                            <div class="col-md-6">
                                <label class="form-label">Cartridge Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-box"></i></span>
                                    <input type="text" class="form-control" name="cartridge_no" placeholder="e.g. 88A, 12A">
                                </div>
                            </div>

                            <!-- Contact -->
                            <div class="col-md-6">
                                <label class="form-label">Contact Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                    <input type="text" class="form-control" name="contact">
                                </div>
                            </div>

                            <!-- Urgency -->
                            <div class="col-md-6">
                                <label class="form-label">Priority</label>
                                <select class="form-select" name="priority">
                                    <option value="">Select Priority</option>
                                    <option>Normal</option>
                                    <option>Urgent</option>
                                    <option>High</option>
                                </select>
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label">Remarks / Issue Description</label>
                                <textarea class="form-control" rows="3" name="remarks" placeholder="Write details if needed"></textarea>
                            </div>

                            <!-- Buttons -->
                            <div class="col-12 text-center mt-3">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fa fa-paper-plane"></i> Submit Request
                                </button>

                                <button type="reset" class="btn btn-secondary px-4">
                                    <i class="fa fa-rotate"></i> Reset
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
@push('scripts')
@endpush