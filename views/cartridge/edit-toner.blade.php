@extends('layouts.default')
@section('title', 'Toner Cartridge Refill Request')
@section('content')
<div class="container mt-5">
    <div class="panel">
        @if(Session::has('error'))
        <div class="alert alert-danger">
            {{ Session::get('error') }}
        </div>
        @endif
        @if(Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
        @endif
        <div class="panel-heading card-bg-color text-white d-flex justify-content-between align-items-center">

            <h4 class="panel-title mb-0">
                <i class="fa-solid fa-edit"></i> Update Toner Quantity
            </h4>

            <a href="{{ url('toner-dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>

        </div>

        <div class="panel-body">
            <form action="{{ url('/update-toner/'.$toner->id) }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="printer_model_no">Printer Model No.</label>
                        <input type="text" name="printer_model_no" id="printer_model_no" class="form-control" value="{{ $toner->printer_model_no }}" readonly>
                    </div>

                    <div class="col-md-4">
                        <label for="toner_model_no">Toner Model No.</label>
                        <input type="text" name="toner_model_no" id="toner_model_no" class="form-control" value="{{ $toner->toner_model_no }}" readonly>
                    </div>

                    <div class="col-md-4">
                        <label for="receiving_date" class="form-label">Recieving Date</label>
                        <input type="date" name="receiving_date" id="receiving_date" class="form-control" value="" required>
                    </div>

                    <div class="col-md-4">
                        <label for="vendor_name" class="form-label">Vendor Name</label>
                        <input type="text" name="vendor_name" id="vendor_name" class="form-control" value="{{ $toner->vendor_name }}" readonly>
                    </div>

                    <div class="col-md-4">
                        <label for="purchase_date" class="form-label">Purchase Date</label>
                        <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="" required>
                    </div>

                    <div class="col-md-4">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="{{ $toner->quantity }}" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Update Toner</button>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    const tonerData = {
        "HP-LJ-4004dw": ["HP Tonner-152A"],
        "HP-LESAR JET-8600/8610/8620": [
            "HP Tonner-950-XL-BLACK",
            "HP Tonner-951-XL-CYAN",
            "HP Tonner-951-XL-MAGENTA",
            "HP Tonner-951-XL-YELLOW"
        ],
        "HP-LESAR JET-9010 Series": [
            "HP Tonner-965-XL-BLACK",
            "HP Tonner-965-XL-CYAN",
            "HP Tonner-965-XL-MAGENTA",
            "HP Tonner-965-XL-YELLOW"
        ],
        "HP-LJMFP-M-72630": ["HP-W1002YC-00901"],
        "Canon-LBP162dw": ["Canon-051 Toner Cartridges", "Canon-051 Drum Unit"],
        "Kyocera-Ecosys- M-4125idn": ["Kyocera-TK-6110 Toner Cartridges", "Kyocera-dK-6115 Drum Unit"],
        "Kyocera-Ecosys-FS6525": ["Kyocera-TK-479 Toner Cartridges", "Kyocera-DK-475 Drum Unit"],
        "Kyocera-2235dn": ["Kyocera-TK-1158 Toner Cartridges", "Kyocera-DK-1153 Drum Unit"],
        "Sharp-AR-6026NV": ["Sharp-MX-237AT"],
        "Toshiba e-studio 2829A DM": ["Toshiba-T-2323P"],
        "K.M.Bizhub-423": ["Konika Minolta-TN-414"],
        "K.M.Bizhub-554e": ["Konika Minolta-TN-513"],
        "K.M.Bizhub-958": ["Konika Minolta-TN-912"]
    };

    const printerSelect = document.getElementById("printer_model_no");
    const tonerSelect = document.getElementById("toner_model_no");

    printerSelect.addEventListener("change", function() {
        const selectedPrinter = this.value;

        // Clear previous toner options
        tonerSelect.innerHTML = '<option value="">Select Toner Model</option>';

        if (selectedPrinter && tonerData[selectedPrinter]) {
            tonerData[selectedPrinter].forEach(toner => {
                const option = document.createElement("option");
                option.value = toner;
                option.textContent = toner;
                tonerSelect.appendChild(option);
            });
        }
    });
</script>
@endpush