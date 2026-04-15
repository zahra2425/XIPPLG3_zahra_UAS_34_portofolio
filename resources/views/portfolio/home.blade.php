@extends('layouts.app')

@section('title', 'Users - Zahra Thanya Dewi')

@section('content')
<style>
    .hero-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        color: white;
    }
    .profile-img {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        margin-bottom: 20px;
    }
    .btn-light-custom {
        background: white;
        color: #35302e;
        border-radius: 30px;
        padding: 12px 30px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
        transition: transform 0.3s;
    }
    .btn-light-custom:hover {
        transform: translateY(-3px);
        color: #35302e;
    }
</style>

<section class="hero-section">
    <div class="container text-center">
       <img src="{{ asset('images/foto.png.jpeg') }}" class="profile-img" alt="Profile">
        <h1 class="display-4 fw-bold">{{ $data->name }}</h1>
        <!-- TULISAN MAHASISWA SUDAH DIHAPUS -->
        <a href="{{ route('contact') }}" class="btn-light-custom mt-3">
            <i class="fas fa-envelope me-2"></i>Contacts
        </a>
    </div>
</section>
@endsection