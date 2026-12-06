@extends('layouts.an-other')

@section('title', 'Maggiori informazioni — An-Other (green world)')

@section('content')
    <article class="content-page">
        <img class="foundation-logo" src="{{ asset('images/an-other/fondazione-marchesani.png') }}" width="120" height="86" alt="Fondazione Giorgio e Armanda Marchesani">
        <a href="{{ route('an-other') }}">Torna al laboratorio</a>
        <h1>An-Other (green world)</h1>
        <p class="page-subtitle">Bottega d’artista</p>
        <div class="project-copy">
            <p>Il laboratorio è rivolto a soggetti in età preadolescenziale-adolescenziale (12-21 anni) e si pone in continuità con la sperimentazione effettuata nel 2026, che si conclude con la mostra “campodigranoconcorvi” (5-20 dicembre 2026), presso la sede della Fondazione Marchesani.</p>
            <p>Non sono richieste specifiche competenze artistiche ma una motivazione, presente o da coltivare.</p>
            <p>Il titolo si rifà a una precedente ricerca artistica e installazione omonima di Paolo Segalla, giocata in un continuo rimando fra gli aspetti pittorici del vegetale e i concetti di trasparenza, trasformazione, crescita, modificazione, propri dell’ambiente-serra.</p>
            <p>L’adolescenza è per definizione un’età di transizione, un momento in cui ci si sente in bilico tra dentro e fuori, infantile e adulto, protezione e apertura.</p>
            <p>La parola “another” suggerisce l’apertura alla dimensione immaginativa concretamente sperimentata nel fare artistico.</p>
            <p>Si utilizzeranno tecniche diverse: pittura, gestualità, elaborazioni fotografiche digitali, collage, album di bozzetti, ricerca di parole e testi.</p>
            <p>Il percorso mira a creare momenti di socialità condivisa orientata al compito e verrà modulato e adattato alle potenzialità del singolo e alle caratteristiche del gruppo.</p>
            <p>Le opere prodotte (book d’artista, pittura/installazione) e la documentazione del processo, saranno presentati in un evento aperto al pubblico inteso come restituzione comunitaria del percorso nell’autunno 2027.</p>
            <p class="venue"><strong>Sede:</strong> atelier presso la Fondazione Marchesani, Dorsoduro 2527, Fondamenta Rossa, 30123, Venezia.</p>
        </div>
        <div class="page-actions">
            <a class="project-button" href="{{ route('an-other.register') }}">REGISTRATI</a>
            <a href="{{ route('an-other') }}#contatti">Contatti</a>
        </div>
    </article>
@endsection
