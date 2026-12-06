@extends('layouts.an-other')

@section('content')
        <header class="project-header">
            <img class="foundation-logo" src="{{ asset('images/an-other/fondazione-marchesani.png') }}" width="120" height="86" alt="Fondazione Giorgio e Armanda Marchesani">
            <h1>An-Other (green world)</h1>
            <p class="project-subtitle">Bottega d’artista</p>
            <p class="project-description">Laboratorio di arte sociale presso la Fondazione Marchesani di Venezia</p>
        </header>
        <figure class="project-image">
            <img src="{{ asset('images/an-other/green-world.png') }}" width="1080" height="1440" alt="Composizione astratta verde e azzurra attraversata dalla luce" fetchpriority="high">
        </figure>
        <dl class="project-details" aria-label="Informazioni sul laboratorio">
            <div>
                <dt>Artista:</dt>
                <dd>Paolo Segalla</dd>
            </div>
            <div>
                <dt>Coordinamento e laboratorio gruppale:</dt>
                <dd>Nicoletta Battistel</dd>
            </div>
            <div>
                <dt>Periodo:</dt>
                <dd>gennaio-giugno 2027</dd>
            </div>
            <div>
                <dt>Gruppo:</dt>
                <dd>3-7 soggetti</dd>
            </div>
            <div class="schedule">
                <dt>Cadenza:</dt>
                <dd>un incontro settimanale di 3 ore aperto, il martedì pomeriggio.</dd>
            </div>
        </dl>
        <section class="project-actions" aria-label="Partecipa e scopri il laboratorio">
            <div class="action-item">
                <p>Registrati se sei interessato a partecipare o ad essere coinvolto nel prossimo laboratorio.</p>
                <a class="project-button" href="{{ route('an-other.register') }}" data-open-registration aria-haspopup="dialog" aria-controls="registrazione">REGISTRATI</a>
            </div>
            <div class="action-item">
                <p>Scopri il progetto, le attività e a chi si rivolge il laboratorio.</p>
                <a class="project-button secondary" href="{{ route('an-other.information') }}">Maggiori informazioni</a>
            </div>
        </section>
        <details class="project-contacts" id="contatti">
            <summary>Contatti</summary>
            <div class="contact-list">
                <p><strong>Nicoletta Battistel</strong><br>
                    <a href="mailto:nicolbatt@gmail.com">nicolbatt@gmail.com</a><br>
                    Cell. <a href="tel:+393804533559">3804533559</a>
                </p>
                <p><strong>Paolo Segalla</strong><br>
                    <a href="mailto:segallapaolo@yahoo.com">segallapaolo@yahoo.com</a><br>
                    Cell. <a href="tel:+393334546844">3334546844</a>
                </p>
                <p class="foundation-contact"><strong>Fondazione Marchesani</strong><br>
                    <a href="https://fondazionemarchesani.org/">fondazionemarchesani.org</a>
                </p>
            </div>
        </details>
        <dialog class="registration-dialog" id="registrazione" aria-labelledby="registration-title">
            <div class="dialog-header">
                <h2 id="registration-title">Registrati</h2>
                <button class="dialog-close" type="button" data-close-registration>Chiudi</button>
            </div>
            <p class="form-intro">Registrati se sei interessato a partecipare o ad essere coinvolto nel prossimo laboratorio.</p>
            @include('partials.an-other-registration-form')
        </dialog>
@endsection
