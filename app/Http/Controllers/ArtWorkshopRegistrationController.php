<?php

namespace App\Http\Controllers;

use App\Models\ArtWorkshopRegistration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArtWorkshopRegistrationController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        if (! filled($request->input('workshop_website'))) {
            $validated = $request->validate([
                'first_name' => ['required', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
                'phone' => ['nullable', 'required_without:email', 'string', 'max:50'],
                'email' => ['nullable', 'required_without:phone', 'email', 'max:254'],
                'message' => ['nullable', 'string', 'max:5000'],
            ], [
                'first_name.required' => 'Inserisci il nome.',
                'last_name.required' => 'Inserisci il cognome.',
                'phone.required_without' => 'Inserisci almeno un recapito: telefono o email.',
                'email.required_without' => 'Inserisci almeno un recapito: telefono o email.',
                'email.email' => 'Inserisci un indirizzo email valido.',
                'max' => 'Il campo :attribute non può superare :max caratteri.',
                'string' => 'Il campo :attribute deve contenere del testo.',
            ], [
                'first_name' => 'nome',
                'last_name' => 'cognome',
                'phone' => 'telefono',
                'email' => 'email',
                'message' => 'messaggio',
            ]);

            ArtWorkshopRegistration::query()->create($validated);
        }

        $message = 'Grazie! La tua registrazione è stata inviata correttamente.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return redirect()->route('an-other.register')
            ->with('workshop_success', $message);
    }
}
