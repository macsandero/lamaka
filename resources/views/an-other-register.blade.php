@extends('layouts.an-other')

@section('title', 'Registrati — An-Other (green world)')

@section('content')
    <div class="content-page registration-page">
        <img class="foundation-logo" src="{{ asset('images/an-other/fondazione-marchesani.png') }}" width="120" height="86" alt="Fondazione Giorgio e Armanda Marchesani">
        <a href="{{ route('an-other') }}">Torna al laboratorio</a>
        <h1>Registrati</h1>
        <p class="form-intro">Registrati se sei interessato a partecipare o ad essere coinvolto nel prossimo laboratorio.</p>
        @if (session('workshop_success'))
            <p class="form-status success" role="status">{{ session('workshop_success') }}</p>
        @else
            @include('partials.an-other-registration-form')
        @endif
    </div>
@endsection
