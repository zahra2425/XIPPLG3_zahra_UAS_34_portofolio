@extends('layouts.app')

@section('title', 'Keahlian - Zahra Thanya Dewi')

@section('content')
<section style="padding: 80px 0;">
    <div class="container">
        <h2 class="section-title">Skills</h2>
        <div class="row">
            @foreach($data->skills as $skill)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0">{{ $skill->skill_name }}</h5>
                            <span class="badge bg-primary rounded-pill">{{ $skill->proficiency_level }}%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar" style="width: {{ $skill->proficiency_level }}%"></div>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-tag me-1"></i> {{ $skill->category }}
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection