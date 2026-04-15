@extends('layouts.app')

@section('title', 'Pengalaman - Zahra Thanya Dewi')

@section('content')
<section style="padding: 80px 0;">
    <div class="container">
        <h2 class="section-title">Experiences</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @foreach($data->experiences as $exp)
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <h4 class="mb-1">{{ $exp->position_title }}</h4>
                                <h6 class="text-primary">{{ $exp->organization_name }}</h6>
                            </div>
                            <span class="badge bg-info">
                                {{ date('M Y', strtotime($exp->start_date)) }} - 
                                {{ $exp->is_current ? 'Sekarang' : date('M Y', strtotime($exp->end_date)) }}
                                @if($exp->is_current)
                                <span class="badge bg-success ms-1">Aktif</span>
                                @endif
                            </span>
                        </div>
                        <p class="mt-3">{{ $exp->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection