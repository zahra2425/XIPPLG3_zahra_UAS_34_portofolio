@extends('layouts.app')

@section('title', 'Tentang - Zahra Thanya Dewi')

@section('content')
<section style="padding: 80px 0;">
    <div class="container">
        <h2 class="section-title">Abouts</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-5">
                        <p class="lead">{{ $data->about->description }}</p>
                        <hr>
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt text-primary fa-2x me-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-muted">Lokasi</h6>
                                        <p class="mb-0 fw-bold">{{ $data->about->location }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt text-primary fa-2x me-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-muted">Tanggal Lahir</h6>
                                        <p class="mb-0 fw-bold">{{ date('d F Y', strtotime($data->about->date_of_birth)) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection