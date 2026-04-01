@extends('layouts.default')
@section('title', 'Toner Cartridge Dashboard')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📦 Add Toner Stock</h4>
        </div>
        @if(Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
        @endif
        <div class="card-body">
            <form method="POST" action="{{ route('update-toner-stock') }}">
                @csrf

                <div class="row g-3">

                    <!-- Toner -->
                    <div class="col-md-6">
                        <label class="form-label">Select Toner</label>
                        <select name="toner_id" class="form-select" required>
                            <option value="">-- Select Toner --</option>
                            @foreach($toners as $toner)
                            <option value="{{ $toner->id }}">{{ $toner->printer_model_no }} - {{ $toner->toner_model_no }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Quantity -->
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" placeholder="Enter quantity" required>
                    </div>

                    <!-- Purchase Date -->
                    <div class="col-md-6">
                        <label class="form-label">Purchase Date</label>
                        <input type="date" name="purchase_date" class="form-control">
                    </div>

                    <!-- Receiving Date -->
                    <div class="col-md-6">
                        <label class="form-label">Receiving Date</label>
                        <input type="date" name="receiving_date" class="form-control" required>
                    </div>

                </div>

                <!-- Button -->
                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-success px-4">
                        ➕ Add Stock
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection