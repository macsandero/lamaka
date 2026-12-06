<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>{{ $single ? 'Scheda registrazione' : 'Registrazioni al laboratorio' }}</title>
<style>
    @page { margin: 32pt }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color: #242621 }
    h1 { font-size: 20pt; margin: 4pt 0 16pt }
    h2 { font-size: 13pt; margin-top: 20pt; page-break-after: avoid }
    .project { font-size: 10pt; color: #415532 }
    table { width: 100%; table-layout: fixed; border-collapse: collapse; font-size: 9pt }
    th, td { padding: 5pt; text-align: left; vertical-align: top; overflow-wrap: break-word; border-bottom: 1pt solid #d5dccf }
    th { background: #eaf0e5 }
    .label { font-weight: bold; margin: 9pt 0 2pt; page-break-after: avoid }
    .value { margin: 0; white-space: pre-wrap; overflow-wrap: break-word }
</style>
</head>
<body>
<div class="project">An-Other (green world) · Bottega d’artista</div>
@if ($single)
    @php($record = $records->first())
    <h1>Scheda registrazione n. {{ $record->id }}</h1>
    @foreach (array_combine($record::OFFICE_COLUMNS, $record->officeValues()) as $label => $value)
        <p class="label">{{ $label }}</p>
        <p class="value">{{ $value === '' ? '—' : $value }}</p>
    @endforeach
@else
    <h1>Registrazioni al laboratorio</h1>
    @if ($records->isEmpty())
        <p>Nessuna registrazione presente.</p>
    @else
        <table>
            <thead><tr><th style="width:5%">N.</th><th style="width:12%">Ricevuta</th><th style="width:20%">Nome e cognome</th><th style="width:13%">Telefono</th><th style="width:24%">Email</th><th>Partecipazione</th><th>Collaborazione</th></tr></thead>
            <tbody>
            @foreach ($records as $record)
                <tr>
                    <td>{{ $record->id }}</td><td>{{ $record->officeValues()[0] }}</td>
                    <td>{{ $record->first_name }} {{ $record->last_name }}</td>
                    <td>{{ $record->phone }}</td><td>{{ $record->email }}</td>
                    <td>{{ $record->interested_in_participating ? 'Sì' : 'No' }}</td>
                    <td>{{ $record->available_to_collaborate ? 'Sì' : 'No' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @foreach ($records->filter(fn ($row) => filled($row->message)) as $record)
            @if ($loop->first)<h2>Messaggi</h2>@endif
            <p class="label">N. {{ $record->id }} · {{ $record->first_name }} {{ $record->last_name }}</p>
            <p class="value">{{ $record->message }}</p>
        @endforeach
    @endif
@endif
</body>
</html>
