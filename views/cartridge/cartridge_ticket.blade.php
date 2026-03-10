@extends('layouts.default')
@section('title', 'Toner Cartridge Refill Request')
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7 mx-auto">

            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="m-3"><i class="fa-solid fa-print me-2 "></i>Toner Cartridge Refill Request</h4>
                </div>
                @if(Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
                @endif

                <div class="card-body p-4">

                    <form action="{{ url('/cartridge-ticket') }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            <div class="col-md-12">
                                <label for="printer_model_no">Printer Model No.</label>
                                <select id="printer_model_no" name="printer_model_no" class="form-select">
                                    <option value="">Select Model No</option>
                                    <option value="HP-LJ-4004dw">HP-LJ-4004dw</option>
                                    <option value="HP-LESAR JET-8600/8610/8620">HP-LESAR JET-8600/8610/8620</option>
                                    <option value="HP-LESAR JET-9010 Series">HP-LESAR JET-9010 Series</option>
                                    <option value="HP-LJMFP-M-72630">HP-LJMFP-M-72630</option>
                                    <option value="Canon-LBP162dw">Canon-LBP162dw</option>
                                    <option value="Kyocera-Ecosys- M-4125idn">Kyocera-Ecosys- M-4125idn</option>
                                    <option value="Kyocera-Ecosys-FS6525">Kyocera-Ecosys-FS6525</option>
                                    <option value="Kyocera-2235dn">Kyocera-2235dn</option>
                                    <option value="Sharp-AR-6026NV">Sharp-AR-6026NV</option>
                                    <option value="Toshiba e-studio 2829A DM">Toshiba e-studio 2829A DM</option>
                                    <option value="K.M.Bizhub-423">K.M.Bizhub-423</option>
                                    <option value="K.M.Bizhub-554e">K.M.Bizhub-554e</option>
                                    <option value="K.M.Bizhub-958">K.M.Bizhub-958</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="toner_model_no">Toner Model No.</label>
                                <select id="toner_model_no" name="toner_model_no" class="form-select">
                                    <option value="">Select Toner Model</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="problem_found">Problem Found</label>
                                <input type="text" name="problem_found" id="problem_found" class="form-control">
                            </div>

                            <!-- Description -->
                            <div class="col-md-12">
                                <label class="form-label">Remarks / Issue Description</label>
                                <textarea class="form-control" rows="3" name="remark" placeholder="Write details if needed"></textarea>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fa fa-paper-plane me-2"></i> Submit Request
                                </button>
                            </div>

                            <div class="col-md-12">
                                <button type="reset" class="btn btn-secondary w-100">
                                    <i class="fa fa-rotate me-2"></i> Reset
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