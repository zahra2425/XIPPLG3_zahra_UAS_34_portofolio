@extends('layouts.app')

@section('title', 'Kontak - Zahra Thanya Dewi')

@section('content')
<section style="padding: 80px 0;">
    <div class="container">
        <h2 class="section-title"> Contacts</h2>
        <div class="row justify-content-center">
            @foreach($data->contacts as $contact)
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="contact-icon mx-auto">
                            <i class="fas 
                                @if($contact->contact_type == 'email') fa-envelope
                                @elseif($contact->contact_type == 'phone' || $contact->contact_type == 'whatsapp') fa-phone
                                @else fa-link
                                @endif
                            "></i>
                        </div>
                        <h5 class="text-uppercase">{{ $contact->contact_type }}</h5>
                        <p class="mb-0">{{ $contact->contact_value }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection