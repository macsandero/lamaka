@extends('layouts.an-other')

@section('title', 'Scheda registrazione | An-Other')
@section('content')
    <article class="content-page">
        <a href="{{ route('workshop-office.index') }}">Torna alle registrazioni</a>
        <h1>{{ $record->first_name }} {{ $record->last_name }}</h1>
        <dl style="overflow-wrap:anywhere">
            @foreach (array_combine($record::OFFICE_COLUMNS, $record->officeValues()) as $label => $value)
                <dt style="margin-top:1rem;font-weight:bold">{{ $label }}</dt>
                <dd style="margin:.25rem 0;white-space:pre-wrap">{{ $value === '' ? '—' : $value }}</dd>
            @endforeach
        </dl>
        <div class="page-actions">
            <a class="project-button" href="{{ route('workshop-office.record-pdf', $record) }}">Scarica PDF</a>
        </div>
    </article>
@endsection
