@extends('layouts.default')
@section('title', 'All Toners')
@section('content')
<div class="panel">
    @if(Session::has('success'))
    <div class="alert alert-success">
        {{ Session::get('success') }}
    </div>
    @endif
    <div class="panel-heading card-bg-color text-white d-flex justify-content-between align-items-center">
        <h4 class="panel-title mb-0">
            <i class="fa-solid fa-print"></i> All Toners
        </h4>
        <a href="{{ url('add-toner') }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-plus"></i> Add New Toner
        </a>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>SN.</th>
                            <th>Printer Model No.</th>
                            <th>Toner Model No.</th>
                            <th>Recieving Date</th>
                            <th>Entry Date</th>
                            <th>Vendor Name</th>
                            <th>Purchase Date</th>
                            <th>Quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($toners as $toner)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $toner->printer_model_no }}</td>
                            <td>{{ $toner->toner_model_no }}</td>
                            <td>{{ $toner->receiving_date->format('d-m-y') }}</td>
                            <td>{{ $toner->entry_date->format('d-m-y') }}</td>
                            <td>{{ $toner->vendor_name }}</td>
                            <td>{{ $toner->purchase_date->format('d-m-y') }}</td>
                            <td>{{ $toner->quantity }}</td>
                            <td>
                                <a href="{{ url('edit-toner/'.$toner->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ url('delete-toner/'.$toner->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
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
@endpush