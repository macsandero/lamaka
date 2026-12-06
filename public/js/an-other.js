(() => {
    const dialog = document.querySelector('#registrazione');

    if (dialog && typeof dialog.showModal === 'function') {
        document.querySelectorAll('[data-open-registration]').forEach((link) => {
            link.addEventListener('click', (event) => {
                if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                event.preventDefault();
                dialog.showModal();
            });
        });
        dialog.querySelector('[data-close-registration]').addEventListener('click', () => dialog.close());
    }

    const contacts = document.querySelector('#contatti');
    const showContacts = () => {
        if (contacts && window.location.hash === '#contatti') contacts.open = true;
    };
    showContacts();
    window.addEventListener('hashchange', showContacts);

    document.querySelectorAll('[data-workshop-form]').forEach((form) => {
        const phone = form.elements.namedItem('phone');
        const email = form.elements.namedItem('email');
        const validateContact = () => {
            phone.setCustomValidity(phone.value.trim() || email.value.trim()
                ? '' : 'Inserisci almeno un recapito: telefono o email.');
        };
        phone.addEventListener('input', validateContact);
        email.addEventListener('input', validateContact);
        phone.addEventListener('change', validateContact);
        email.addEventListener('change', validateContact);
        window.addEventListener('pageshow', validateContact);
        validateContact();

        if (!form.closest('dialog') || typeof window.fetch !== 'function') return;

        const submit = form.querySelector('[type="submit"]');
        const errors = form.querySelector('[data-form-errors]');
        const status = form.querySelector('[data-form-status]');
        let sending = false;

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (sending) return;
            validateContact();
            if (!form.reportValidity()) return;
            sending = true;
            submit.disabled = true;
            errors.hidden = true;
            form.querySelectorAll('[aria-invalid]').forEach((field) => field.removeAttribute('aria-invalid'));
            status.classList.remove('success');
            status.textContent = 'Invio in corso…';
            status.hidden = false;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { Accept: 'application/json' },
                });
                const result = await response.json();
                if (response.status === 422) {
                    const list = errors.querySelector('ul');
                    list.replaceChildren();
                    Object.entries(result.errors).forEach(([name, messages]) => {
                        const field = form.elements.namedItem(name);
                        if (field) field.setAttribute('aria-invalid', 'true');
                        messages.forEach((message) => {
                            const item = document.createElement('li');
                            item.textContent = message;
                            list.append(item);
                        });
                    });
                    status.hidden = true;
                    errors.hidden = false;
                    errors.focus();
                    return;
                }
                if (!response.ok) {
                    throw new Error(response.status === 429
                        ? 'Hai effettuato diversi tentativi. Attendi un minuto e riprova.'
                        : response.status === 419
                            ? 'La sessione è scaduta. Ricarica la pagina prima di riprovare.'
                            : 'Invio non riuscito. Riprova tra poco.');
                }

                form.querySelector('[data-form-fields]').hidden = true;
                submit.hidden = true;
                status.classList.add('success');
                status.textContent = result.message;
            } catch (error) {
                status.textContent = error instanceof TypeError
                    ? 'Connessione non disponibile. Controlla la rete e riprova.'
                    : error.message;
            } finally {
                sending = false;
                submit.disabled = false;
            }
        });
    });
})();
