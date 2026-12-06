<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="An-Other (green world), Bottega d’artista. Laboratorio di arte sociale presso la Fondazione Marchesani di Venezia.">
    <title>An-Other (green world) — Bottega d’artista</title>
    <style>
        * { box-sizing: border-box; }
        html { background: #fff; color: #242121; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; }
        .project { padding: 64px 0 84px; }
        .project-header { padding: 0 24px; text-align: center; }
        .foundation-logo {
            display: block;
            width: 120px;
            height: auto;
            margin: 0 auto 56px;
            filter: invert(1);
        }
        h1 { margin: 0; font-size: 36px; font-weight: 700; line-height: 1.15; }
        .project-subtitle { margin: 2px 0 0; font-size: 26px; font-weight: 700; line-height: 1.2; }
        .project-description { margin: 2px auto 0; font-size: 24px; line-height: 1.3; }
        .project-image { width: 71%; max-width: 1120px; margin: 82px auto 0; }
        .project-image img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 1549 / 840;
            object-fit: fill;
        }
        .project-details {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 2fr);
            gap: 8px 24px;
            width: 71%;
            max-width: 1120px;
            margin: 24px auto 0;
            font-size: 16px;
            line-height: 1.5;
        }
        .project-details dt { display: inline; font-weight: 700; }
        .project-details dd { display: inline; margin: 0; }
        .project-details .schedule { grid-column: 1 / -1; }
        @media (max-width: 1023px) {
            .project-details { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 767px) {
            .project { padding: 36px 0 40px; }
            .project-header { padding: 0 20px; }
            .foundation-logo { width: 84px; margin-bottom: 36px; }
            h1 { max-width: 560px; margin-inline: auto; font-size: clamp(24px, 6.2vw, 30px); line-height: 1.15; text-wrap: balance; }
            .project-subtitle { margin-top: 8px; font-size: 21px; }
            .project-description { max-width: 540px; margin-top: 12px; font-size: 18px; line-height: 1.4; text-wrap: balance; }
            .project-image { width: calc(100% - 40px); margin-top: 36px; }
            .project-details { width: calc(100% - 40px); margin-top: 20px; }
        }
    </style>
</head>
<body>
    <main class="project">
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
    </main>
</body>
</html>
