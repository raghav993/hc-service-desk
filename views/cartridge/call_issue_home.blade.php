@extends('layouts.default')
@section('title', 'scan issue ')
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script> -->
<!-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script> -->
@push('head')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="/assets/plugins/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link href="/assets/plugins/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" />
    <script src="/assets/plugins/datatables.net/js/jquery.dataTables.min.js" defer></script>
    <script src="/assets/plugins/datatables.net-bs5/js/dataTables.bootstrap5.min.js" defer></script>
    <script src="/assets/plugins/datatables.net-responsive/js/dataTables.responsive.min.js" defer></script>
    <link href="/assets/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker.css" rel="stylesheet" />
    <script src="/assets/plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js" defer></script>
    <link href="/assets/plugins/select2/dist/css/select2.min.css" rel="stylesheet" />
    <script src="/assets/plugins/select2/dist/js/select2.min.js"></script>
    <!-- <script src="/assets/plugins/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script> -->
    <script src="/assets/plugins/sweetalert/dist/sweetalert.min.js"></script>
    <script src="{{ asset('js/serverroom/order_back.js') }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush
@section('content')
    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <div class="card-header p-3 bg-primary mb-4">
                        <h2 class="mb-3 text-white">Complaint For</h2>
                    </div>


                    <div class="row g-3">

                        <!-- Hardware -->
                        <div class="col-md-4">
                            <a href="#" class="card text-center shadow-sm text-decoration-none complaint-card">
                                <div class="card-body">
                                    <i class="fa-solid fa-desktop"></i>
                                    <h6 class="fw-semibold text-dark">Hardware</h6>
                                </div>
                            </a>
                        </div>

                        <!-- Software -->
                        <div class="col-md-4">
                            <a href="#" class="card text-center shadow-sm text-decoration-none complaint-card">
                                <div class="card-body">
                                    <i class="fa-solid fa-computer"></i>
                                    <h6 class="fw-semibold text-dark">Software</h6>
                                </div>
                            </a>
                        </div>

                        <!-- Network  url('complaint/network') -->
                        <div class="col-md-4">
                            <a href="#" class="card text-center shadow-sm text-decoration-none complaint-card">
                                <div class="card-body">
                                    <i class="fa-solid fa-globe"></i>
                                    <h6 class="fw-semibold text-dark">Network</h6>
                                </div>
                            </a>
                        </div>

                        <!-- Digitalization -->
                        <div class="col-md-4">
                            <a href="{{ url('/call_log_isse') }}"
                                class="card text-center shadow-sm text-decoration-none complaint-card">
                                <div class="card-body">
                                    <i class="fa-solid fa-folder-tree"></i>
                                    <h6 class="fw-semibold text-dark">Digitalization</h6>
                                </div>
                            </a>
                        </div>
                        <!-- Toner Cartridge -->
                        <div class="col-md-4">
                            <a href="{{ url('/cartridge-ticket') }}"
                                class="card text-center shadow-sm text-decoration-none complaint-card">
                                <div class="card-body">
                                     <i class="fa-solid fa-print"></i>
                                    <h6 class="fw-semibold text-dark">Toner Cartridge</h6>
                                </div>
                            </a>
                        </div>

                        <!-- Other -->
                        <div class="col-md-4">
                            <a href="#" class="card text-center shadow-sm text-decoration-none complaint-card">
                                <div class="card-body">
                                    <i class="fa-solid fa-circle-question"></i>
                                    <h6 class="fw-semibold text-dark">Other</h6>
                                </div>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
@push('scripts')
@endpush
