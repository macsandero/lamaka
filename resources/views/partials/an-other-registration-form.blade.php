<form action="{{ route('an-other.store') }}" method="post" data-workshop-form>
    @csrf
    <div class="form-errors" role="alert" tabindex="-1" data-form-errors @if (! $errors->any()) hidden @endif>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <p class="form-status" role="status" data-form-status hidden></p>
    <div class="form-grid" data-form-fields>
        <div class="form-field">
            <label for="workshop-first-name">Nome</label>
            <input id="workshop-first-name" name="first_name" type="text" autocomplete="given-name" maxlength="100" value="{{ old('first_name') }}" required autofocus>
        </div>
        <div class="form-field">
            <label for="workshop-last-name">Cognome</label>
            <input id="workshop-last-name" name="last_name" type="text" autocomplete="family-name" maxlength="100" value="{{ old('last_name') }}" required>
        </div>
        <div class="form-field">
            <label for="workshop-phone">Telefono</label>
            <input id="workshop-phone" name="phone" type="tel" autocomplete="tel" maxlength="50" value="{{ old('phone') }}" aria-describedby="workshop-contact-help">
        </div>
        <div class="form-field">
            <label for="workshop-email">Email</label>
            <input id="workshop-email" name="email" type="email" autocomplete="email" maxlength="254" value="{{ old('email') }}" aria-describedby="workshop-contact-help">
        </div>
        <p class="form-help" id="workshop-contact-help">Nome e cognome sono obbligatori. Inserisci almeno un recapito tra telefono ed email.</p>
        <div class="workshop-preferences">
            <label for="workshop-participation">
                <input id="workshop-participation" name="interested_in_participating" type="checkbox" value="1" @checked(old('interested_in_participating'))>
                <span>Sono interessato a partecipare</span>
            </label>
            <label for="workshop-collaboration">
                <input id="workshop-collaboration" name="available_to_collaborate" type="checkbox" value="1" @checked(old('available_to_collaborate'))>
                <span>Sono disponibile a collaborare</span>
            </label>
        </div>
        <div class="form-field full-width">
            <label for="workshop-message">Messaggio <span>(facoltativo)</span></label>
            <textarea id="workshop-message" name="message" rows="3" maxlength="5000">{{ old('message') }}</textarea>
        </div>
    </div>
    <div class="workshop-honeypot" aria-hidden="true" inert>
        <label for="workshop-website">Lascia vuoto questo campo</label>
        <input id="workshop-website" name="workshop_website" type="text" tabindex="-1" autocomplete="off">
    </div>
    <button class="project-button form-submit" type="submit">Invia registrazione</button>
</form>
