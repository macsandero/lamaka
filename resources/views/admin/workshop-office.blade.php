<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Modulo laboratorio d’arte | An-Other</title>
    <style>
        * { box-sizing: border-box }
        body { margin: 0; color: #242121; font: 1rem/1.5 Arial, sans-serif }
        main { max-width: 90rem; margin: 3rem auto; padding: 0 1.25rem }
        h1 { font-size: clamp(1.5rem,4vw,2.25rem); margin: 0 0 1rem }
        .login { max-width: 27rem }
        .login label { display: block; font-weight: bold; margin-bottom: 1rem }
        input { display: block; width: 100%; padding: .65rem; font: inherit }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; margin: 1rem 0 }
        button, .download { padding: .65rem 1rem; border: 0; border-radius: .25rem; font: inherit; background: #3c512b; color: #fff; cursor: pointer; text-decoration: none }
        .logout { color: #374c29; background: white; text-decoration: underline }
        .scroll { overflow-x: auto }
        table { border-collapse: collapse; width: 100%; font-size: .95rem }
        th, td { padding: .65rem; text-align: left; vertical-align: top; border-bottom: 1px solid #d5dccf }
        th { background: #f1f5ee }
        td:last-child { min-width: 14rem; max-width: 32rem; white-space: pre-wrap; overflow-wrap: anywhere }
        .view-record { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; color: #374c29 }
        @media (min-width: 768px) { .mobile-scheda { display: none } }
        nav a { color: #374c29 }
    </style>
</head>
<body>
<main @class(['login' => $records === null])>
    <h1>Modulo laboratorio d’arte</h1>
    @if ($records === null)
        @if ($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
        <form method="post" action="{{ route('workshop-office.login') }}">
            @csrf
            <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <button type="submit">Accedi</button>
        </form>
    @else
        <div class="actions">
            <a class="download" href="{{ route('workshop-office.pdf') }}">Scarica PDF</a>
            <a class="download" href="{{ route('workshop-office.download') }}">Scarica Excel</a>
            <form method="post" action="{{ route('workshop-office.logout') }}">@csrf<button class="logout">Esci</button></form>
        </div>
        @if ($records->isEmpty())
            <p>Nessuna registrazione presente.</p>
        @else
            <div class="scroll" tabindex="0" role="region" aria-label="Registrazioni al laboratorio">
                <table>
                    <thead><tr><th class="mobile-scheda" scope="col">Scheda</th>@foreach (\App\Models\ArtWorkshopRegistration::OFFICE_COLUMNS as $label)<th scope="col">{{ $label }}</th>@endforeach</tr></thead>
                    <tbody>
                    @foreach ($records as $record)
                        <tr><td class="mobile-scheda"><a class="view-record" href="{{ route('workshop-office.show', $record) }}" aria-label="Apri la registrazione di {{ $record->first_name }} {{ $record->last_name }}">
                            <x-heroicon-o-eye width="22" height="22" aria-hidden="true" />
                        </a></td>@foreach ($record->officeValues() as $index => $value)
                            <td>@if ($index === 1)<a href="{{ route('workshop-office.show', $record) }}">{{ $value }}</a>@else{{ $value }}@endif</td>
                        @endforeach</tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if ($records->hasPages())
                <nav class="actions" aria-label="Pagine delle registrazioni">
                    @if ($records->previousPageUrl()) <a href="{{ $records->previousPageUrl() }}">Precedente</a> @endif
                    <span>Pagina {{ $records->currentPage() }} di {{ $records->lastPage() }}</span>
                    @if ($records->nextPageUrl()) <a href="{{ $records->nextPageUrl() }}">Successiva</a> @endif
                </nav>
            @endif
        @endif
    @endif
</main>
</body>
</html>
