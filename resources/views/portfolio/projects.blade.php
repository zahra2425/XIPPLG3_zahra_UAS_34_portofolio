@extends('layouts.app')

@section('title', 'Proyek - Zahra Thanya Dewi')

@section('content')
<section style="padding: 80px 0;">
    <div class="container">
        <h2 class="section-title">Projects</h2>
        <div class="row">
            @foreach($data->projects as $project)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $project->project_title }}</h5>
                        <div class="mb-3">
                            <span class="badge bg-primary">{{ $project->project_type }}</span>
                            <span class="badge bg-info">{{ $project->role }}</span>
                        </div>
                        <p class="card-text">{{ $project->description }}</p>
                        <div class="mb-3">
                            @foreach(explode(',', $project->technologies) as $tech)
                            <span class="badge bg-secondary me-1">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                        <a href="{{ $project->github_url }}" class="btn btn-sm btn-dark">
                            <i class="fab fa-github"></i> GitHub
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection