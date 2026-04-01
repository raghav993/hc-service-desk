@extends('layouts.default')
@section('title', 'Toner Transactions Report')

@section('content')
<div class="panel">
    @if(Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif

    <div class="panel-heading card-bg-color text-white d-flex justify-content-between align-items-center">
        <h4 class="panel-title mb-0">
            <i class="fa-solid fa-list"></i> All Toner Transactions
        </h4>
        <a href="{{ url('toner-dashboard') }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>SN.</th>
                        <th>Toner Model</th>
                        <th>Printer Model</th>
                        <th>Vendor</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Purchase Date</th>
                        <th>Receiving Date</th>
                        <th>Entry Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $transaction->toner->toner_model_no ?? 'N/A' }}</strong></td>
                            <td>{{ $transaction->toner->printer_model_no ?? 'N/A' }}</td>
                            <td>{{ $transaction->toner->vendor_name ?? 'N/A' }}</td>
                            <td>
                                @if($transaction->type == 'in')
                                    <span class="badge bg-success">IN (Stock Added)</span>
                                @else
                                    <span class="badge bg-danger">OUT (Stock Used)</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $transaction->quantity }}</strong>
                            </td>
                            <td>{{ $transaction->purchase_date ? $transaction->purchase_date->format('d-m-Y') : 'N/A' }}</td>
                            <td>{{ $transaction->receiving_date ? $transaction->receiving_date->format('d-m-Y') : 'N/A' }}</td>
                            <td>{{ $transaction->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No Transactions Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection