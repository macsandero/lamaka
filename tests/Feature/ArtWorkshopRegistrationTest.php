<?php

namespace Tests\Feature;

use App\Filament\Resources\ArtWorkshopRegistrations\ArtWorkshopRegistrationResource;
use App\Filament\Resources\ArtWorkshopRegistrations\Pages\ListArtWorkshopRegistrations;
use App\Models\ArtWorkshopRegistration;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ArtWorkshopRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_workshop_pages_and_contacts_are_public(): void
    {
        $this->get(route('an-other'))
            ->assertOk()
            ->assertSee('REGISTRATI')
            ->assertSee('Registrati se sei interessato a partecipare o ad essere coinvolto nel prossimo laboratorio o scopri di più sul progetto')
            ->assertSee(route('an-other.information'))
            ->assertSee('nicolbatt@gmail.com')
            ->assertSee('segallapaolo@yahoo.com')
            ->assertSee('tel:+393804533559', false)
            ->assertSee('tel:+393334546844', false)
            ->assertSee('https://fondazionemarchesani.org/');

        $this->get(route('an-other.information'))
            ->assertOk()
            ->assertSee('12-21 anni')
            ->assertSee('campodigranoconcorvi')
            ->assertSee('5-20 dicembre 2026')
            ->assertSee('autunno 2027')
            ->assertSee('Dorsoduro 2527');

        $this->get(route('an-other.register'))
            ->assertOk()
            ->assertSee('facoltativo')
            ->assertSee('Sono interessato a partecipare')
            ->assertSee('Sono disponibile a collaborare')
            ->assertSee('name="first_name"', false)
            ->assertSee('name="last_name"', false);
    }

    public static function validRegistrations(): array
    {
        return [
            'telefono senza email e messaggio' => [['phone' => '+39 333 1234567']],
            'email senza telefono' => [['email' => 'mario@example.com']],
            'solo partecipazione' => [[
                'email' => 'mario@example.com',
                'interested_in_participating' => '1',
            ]],
            'solo collaborazione' => [[
                'phone' => '3331234567',
                'available_to_collaborate' => '1',
            ]],
            'partecipazione e collaborazione' => [[
                'email' => 'mario@example.com',
                'interested_in_participating' => '1',
                'available_to_collaborate' => '1',
            ]],
            'entrambi i recapiti e messaggio' => [[
                'phone' => '3331234567',
                'email' => 'mario@example.com',
                'message' => "Sono interessato al laboratorio.\nVorrei conoscere gli orari.",
            ]],
        ];
    }

    #[DataProvider('validRegistrations')]
    public function test_registration_is_saved_with_at_least_one_contact(array $contact): void
    {
        $data = ['first_name' => 'Mario', 'last_name' => 'Rossi', ...$contact];

        $this->postJson(route('an-other.store'), $data)
            ->assertCreated()
            ->assertJsonPath('message', 'Grazie! La tua registrazione è stata inviata correttamente.');

        $this->assertDatabaseCount(ArtWorkshopRegistration::class, 1);
        $this->assertDatabaseHas('art_workshop_registrations', [
            ...$data,
            'phone' => $contact['phone'] ?? null,
            'email' => $contact['email'] ?? null,
            'message' => $contact['message'] ?? null,
            'interested_in_participating' => (bool) ($contact['interested_in_participating'] ?? false),
            'available_to_collaborate' => (bool) ($contact['available_to_collaborate'] ?? false),
        ]);
        $this->assertDatabaseCount('booking_submissions', 0);
    }

    public static function invalidRegistrations(): array
    {
        return [
            'nome mancante' => [['first_name' => ''], ['first_name']],
            'cognome mancante' => [['last_name' => ''], ['last_name']],
            'nome e cognome solo spazi' => [['first_name' => '  ', 'last_name' => '  '], ['first_name', 'last_name']],
            'nessun recapito' => [['phone' => '', 'email' => ''], ['phone', 'email']],
            'recapiti solo spazi' => [['phone' => '  ', 'email' => '  '], ['phone', 'email']],
            'email non valida anche con telefono' => [['phone' => '3331234567', 'email' => 'non-valida'], ['email']],
            'nome troppo lungo' => [['first_name' => str_repeat('a', 101)], ['first_name']],
            'messaggio troppo lungo' => [['message' => str_repeat('a', 5001)], ['message']],
            'nome non testuale' => [['first_name' => ['Mario']], ['first_name']],
            'preferenza non valida' => [['interested_in_participating' => 'altro'], ['interested_in_participating']],
        ];
    }

    #[DataProvider('invalidRegistrations')]
    public function test_invalid_registration_is_not_saved(array $changes, array $errors): void
    {
        $this->postJson(route('an-other.store'), array_replace([
            'first_name' => 'Mario',
            'last_name' => 'Rossi',
            'email' => 'mario@example.com',
        ], $changes))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($errors);

        $this->assertDatabaseCount(ArtWorkshopRegistration::class, 0);
    }

    public function test_form_works_without_javascript_and_preserves_input_on_error(): void
    {
        $this->from(route('an-other.register'))
            ->post(route('an-other.store'), ['first_name' => 'Mario', 'last_name' => 'Rossi'])
            ->assertRedirect(route('an-other.register'))
            ->assertSessionHasErrors(['phone', 'email'])
            ->assertSessionHasInput('first_name', 'Mario');

        $this->post(route('an-other.store'), [
            'first_name' => 'Mario',
            'last_name' => 'Rossi',
            'email' => 'mario@example.com',
        ])->assertRedirect(route('an-other.register'))
            ->assertSessionHas('workshop_success');

        $this->get(route('an-other.register'))
            ->assertOk()
            ->assertSee('La tua registrazione è stata inviata correttamente.');
    }

    public function test_honeypot_submission_is_not_saved(): void
    {
        $this->postJson(route('an-other.store'), [
            'first_name' => 'Spam',
            'last_name' => 'Bot',
            'email' => 'spam@example.com',
            'workshop_website' => 'https://spam.example',
        ])->assertCreated();

        $this->assertDatabaseCount(ArtWorkshopRegistration::class, 0);
    }

    public function test_registration_endpoint_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->postJson(route('an-other.store'), [])->assertUnprocessable();
        }

        $this->postJson(route('an-other.store'), [])->assertTooManyRequests();
    }

    public function test_registration_data_is_only_available_to_admins(): void
    {
        $record = ArtWorkshopRegistration::query()->create([
            'first_name' => 'Mario',
            'last_name' => 'Rossi',
            'email' => 'mario@example.com',
            'phone' => '3331234567',
            'message' => 'Vorrei partecipare al laboratorio.',
        ]);

        $this->get('/admin/laboratorio-arte')->assertRedirect('/admin/login');
        $this->get('/admin/laboratorio-arte/'.$record->id)->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create(['is_admin' => false, 'is_super_admin' => false]));
        $this->get('/admin/laboratorio-arte')->assertForbidden();
        $this->get('/admin/laboratorio-arte/'.$record->id)->assertForbidden();

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->get('/admin/laboratorio-arte')->assertOk()->assertSee('Modulo laboratorio d’arte');
        Livewire::test(ListArtWorkshopRegistrations::class)
            ->assertCanSeeTableRecords([$record])
            ->assertSee('mario@example.com');
        $this->get('/admin/laboratorio-arte/'.$record->id)
            ->assertOk()
            ->assertSee('Mario')
            ->assertSee('Rossi')
            ->assertSee('3331234567')
            ->assertSee('mario@example.com')
            ->assertSee('Interessato a partecipare')
            ->assertSee('Disponibile a collaborare')
            ->assertSee('Vorrei partecipare al laboratorio.');

        $this->assertFalse(ArtWorkshopRegistrationResource::canCreate());
        $this->assertFalse(ArtWorkshopRegistrationResource::canEdit($record));
        $this->assertFalse(ArtWorkshopRegistrationResource::canDelete($record));
    }
}
