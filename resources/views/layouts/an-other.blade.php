<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="An-Other (green world), Bottega d’artista. Laboratorio di arte sociale presso la Fondazione Marchesani di Venezia.">
    <title>@yield('title', 'An-Other (green world) — Bottega d’artista')</title>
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
        a { color: #3c512b; text-underline-offset: 3px; }
        button, input, textarea { font: inherit; }
        a, button, input, textarea, summary { -webkit-tap-highlight-color: transparent; }
        :focus-visible { outline: 3px solid #6b864f; outline-offset: 3px; }
        [hidden] { display: none !important; }
        .project-actions, .project-contacts { width: 71%; max-width: 1120px; margin: 28px auto 0; }
        .project-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
        .actions-intro { grid-column: 1 / -1; margin: 0; font-size: 16px; line-height: 1.5; }
        .project-button {
            display: flex; align-items: center; justify-content: center;
            width: 100%; min-height: 50px; margin-top: auto; padding: 12px 16px;
            border: 1px solid #3c512b; border-radius: 4px; background: #3c512b;
            color: #fff; font-size: 16px; font-weight: 700; line-height: 1.25;
            text-align: center; text-decoration: none; cursor: pointer;
        }
        .project-button:hover { background: #2d3e20; border-color: #2d3e20; }
        .project-button.secondary { color: #3c512b; background: #fff; }
        .project-button.secondary:hover { background: #f1f5ee; }
        .project-button:disabled { opacity: .65; cursor: wait; }
        .project-contacts { margin-top: 20px; font-size: 16px; line-height: 1.6; }
        .project-contacts summary { width: fit-content; min-height: 44px; padding: 8px 0; color: #3c512b; text-decoration: underline; cursor: pointer; }
        .contact-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 24px; margin-top: 8px; overflow-wrap: anywhere; }
        .contact-list p { margin: 0; }
        .contact-list .foundation-contact { grid-column: 1 / -1; }
        .content-page { width: calc(100% - 40px); max-width: 760px; margin: 0 auto; }
        .content-page .foundation-logo { margin-bottom: 32px; }
        .content-page h1 { margin-top: 24px; font-size: 30px; text-wrap: balance; }
        .content-page .page-subtitle { margin: 8px 0 28px; font-size: 20px; font-weight: 700; }
        .project-copy { font-size: 18px; line-height: 1.65; }
        .project-copy p { margin: 0 0 20px; }
        .project-copy .venue { margin-top: 28px; }
        .content-page .page-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 20px; margin-top: 28px; }
        .content-page .page-actions .project-button { width: auto; min-width: 180px; }
        .registration-page { max-width: 560px; }
        .registration-dialog {
            width: calc(100% - 32px); max-width: 560px; max-height: calc(100dvh - 32px);
            padding: 24px; border: 1px solid #d5dccf; border-radius: 8px;
            color: #242121; background: #fff; overflow-y: auto;
        }
        .registration-dialog::backdrop { background: rgb(0 0 0 / 45%); }
        .dialog-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .dialog-header h2 { margin: 0; font-size: 26px; }
        .dialog-close { min-height: 44px; padding: 8px; border: 0; background: transparent; color: #3c512b; text-decoration: underline; cursor: pointer; }
        .form-intro { margin: 16px 0 20px; font-size: 16px; line-height: 1.5; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-field label { display: block; margin-bottom: 6px; font-size: 16px; font-weight: 700; }
        .form-field label span { font-size: 14px; font-weight: 400; }
        .form-field input, .form-field textarea { display: block; width: 100%; padding: 10px 12px; border: 1px solid #8a9383; border-radius: 4px; background: #fff; color: #242121; font-size: 16px; line-height: 1.4; }
        .form-field textarea { min-height: 100px; resize: vertical; }
        .form-field input[aria-invalid="true"], .form-field textarea[aria-invalid="true"] { border-color: #a32626; }
        .form-field.full-width, .form-help { grid-column: 1 / -1; }
        .form-help { margin: -4px 0 0; font-size: 14px; line-height: 1.5; }
        .workshop-preferences { grid-column: 1 / -1; display: grid; gap: 4px; }
        .workshop-preferences label { display: flex; align-items: center; gap: 10px; min-height: 44px; font-size: 16px; line-height: 1.4; cursor: pointer; }
        .workshop-preferences input { width: 20px; height: 20px; margin: 0; flex-shrink: 0; accent-color: #3c512b; }
        .form-submit { margin-top: 20px; }
        .form-errors { padding: 12px 16px; margin: 0 0 16px; background: #fff2f2; color: #8c2020; font-size: 16px; line-height: 1.5; }
        .form-errors ul { margin: 0; padding-left: 20px; }
        .form-status { font-size: 16px; line-height: 1.5; }
        .form-status.success { padding: 16px; background: #edf4e8; color: #2d4721; }
        .workshop-honeypot { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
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
            .project-actions, .project-contacts { width: calc(100% - 40px); }
            .project-actions { gap: 12px; margin-top: 24px; }
            .project-actions .project-button { padding: 12px 8px; min-height: 60px; font-size: 14px; }
            .contact-list { grid-template-columns: minmax(0, 1fr); }
            .content-page h1 { font-size: 26px; }
            .content-page .page-subtitle { font-size: 18px; }
            .registration-dialog { padding: 20px; }
        }
        @media (max-width: 480px) {
            .form-grid { grid-template-columns: minmax(0, 1fr); gap: 12px; }
        }
    </style>
</head>
<body>
    <main class="project">
        @yield('content')
    </main>
    <script src="{{ asset('js/an-other.js') }}" defer></script>
</body>
</html>
