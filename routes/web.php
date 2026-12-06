<?php

use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminPasswordSetupController;
use App\Http\Controllers\ArtWorkshopRegistrationController;
use App\Http\Controllers\BookingCalendarController;
use App\Http\Controllers\BookingSubmissionController;
use App\Http\Controllers\EggSalesController;
use App\Http\Controllers\WorkshopOfficeController;
use App\Models\Animal;
use App\Models\BookingFormField;
use App\Models\BookingFormSetting;
use App\Models\BookingSubmission;
use App\Models\ContactSetting;
use App\Models\Experience;
use App\Models\HomepageContent;
use App\Models\LegalPage;
use Illuminate\Support\Facades\Route;

// Keep old WordPress login bookmarks pointing to the current admin entry.
Route::redirect('/wp-admin', '/admin');
Route::redirect('/wp-login.php', '/admin/login');

Route::view('/an-other', 'an-other')->name('an-other');
Route::view('/an-other/informazioni', 'an-other-information')->name('an-other.information');
Route::view('/an-other/registrati', 'an-other-register')->name('an-other.register');
Route::post('/an-other/registrati', [ArtWorkshopRegistrationController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('an-other.store');

Route::prefix('an-other/gestione')->name('workshop-office.')->controller(WorkshopOfficeController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/accesso', 'login')->middleware('throttle:5,1')->name('login');
    Route::post('/esci', 'logout')->name('logout');
    Route::get('/registrazioni.pdf', 'pdf')->name('pdf');
    Route::get('/schede/{id}', 'show')->whereNumber('id')->name('show');
    Route::get('/schede/{id}/pdf', 'pdf')->whereNumber('id')->name('record-pdf');
    Route::get('/registrazioni.xlsx', 'download')->name('download');
});

Route::get('/lingua/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['it', 'en'], true), 404);
    session(['locale' => $locale]);

    return back();
})->name('language.switch');

Route::get('/', function () {
    return view('welcome', [
        'homepage' => HomepageContent::query()->first(),
        'experiences' => Experience::query()->published()->ordered()->get(),
        'animals' => Animal::query()->published()->ordered()->get(),
        'contact' => ContactSetting::query()->where('is_active', true)->first(),
        'bookingSettings' => BookingFormSetting::query()->where('is_active', true)->first(),
        'bookingSuspension' => BookingFormSetting::currentSuspension(),
        'bookingFields' => BookingFormField::query()->published()->ordered()->get(),
        'unavailableBookingDates' => BookingSubmission::unavailableDates(),
        'experienceAvailability' => Experience::query()->published()->get()
            ->mapWithKeys(fn (Experience $experience) => [
                $experience->title => $experience->available_weekdays ?? [1, 2, 3, 4, 5, 6, 7],
            ]),
    ]);
});

Route::get('/esperienze/{experience}', function (Experience $experience) {
    abort_unless($experience->is_active, 404);

    return view('experience-show', [
        'experience' => $experience,
        'bookingSuspension' => BookingFormSetting::currentSuspension(),
        'contact' => ContactSetting::query()->where('is_active', true)->first(),
    ]);
})->name('experiences.show');

Route::get('/privacy-policy', function () {
    $page = LegalPage::query()
        ->where('slug', 'privacy-policy')
        ->where('is_active', true)
        ->firstOrFail();

    return view('legal-page', [
        'page' => $page,
        'contact' => ContactSetting::query()->where('is_active', true)->first(),
    ]);
})->name('legal.privacy');

Route::get('/cookie-policy', function () {
    $page = LegalPage::query()
        ->where('slug', 'cookie-policy')
        ->where('is_active', true)
        ->firstOrFail();

    return view('legal-page', [
        'page' => $page,
        'contact' => ContactSetting::query()->where('is_active', true)->first(),
    ]);
})->name('legal.cookie');

Route::post('/prenota', [BookingSubmissionController::class, 'store'])
    ->name('booking.store');

Route::middleware('auth')->prefix('agenda')->name('agenda.')->group(function () {
    Route::get('/', [BookingCalendarController::class, 'index'])->name('index');
    Route::post('/prenotazioni', [BookingCalendarController::class, 'store'])->name('store');
    Route::put('/prenotazioni/{bookingSubmission}', [BookingCalendarController::class, 'update'])->name('update');
    Route::post('/prenotazioni/{bookingSubmission}/conferma', [BookingCalendarController::class, 'confirm'])->name('confirm');
    Route::post('/prenotazioni/{bookingSubmission}/annulla', [BookingCalendarController::class, 'cancel'])->name('cancel');
});

Route::middleware('auth')->prefix('uova')->name('uova.')->group(function () {
    Route::get('/', [EggSalesController::class, 'index'])->name('index');
    Route::post('/rubrica', [EggSalesController::class, 'storeContact'])->name('contacts.store');
    Route::delete('/rubrica/{eggContact}', [EggSalesController::class, 'destroyContact'])->name('contacts.destroy');
    Route::post('/ordini', [EggSalesController::class, 'storeOrder'])->name('orders.store');
    Route::patch('/ordini/{eggOrder}/ritiro', [EggSalesController::class, 'toggleCollected'])->name('orders.toggle-collected');
    Route::patch('/ordini/{eggOrder}/annulla', [EggSalesController::class, 'toggleCancelled'])->name('orders.toggle-cancelled');
    Route::delete('/ordini/{eggOrder}', [EggSalesController::class, 'destroyOrder'])->name('orders.destroy');
    Route::post('/produzione', [EggSalesController::class, 'saveProduction'])->name('production.save');
    Route::put('/impostazioni', [EggSalesController::class, 'saveSettings'])->name('settings.save');
});

Route::get('/agenda.webmanifest', fn () => response(json_encode([
    'name' => 'LAMAKA Agenda', 'short_name' => 'Agenda', 'start_url' => '/agenda',
    'display' => 'standalone', 'background_color' => '#f4efe7', 'theme_color' => '#6f6a45',
    'icons' => [['src' => '/logo.png', 'sizes' => '512x512', 'type' => 'image/png']],
], JSON_UNESCAPED_SLASHES), 200, ['Content-Type' => 'application/manifest+json']))->name('agenda.manifest');

Route::post('/admin/manual-login', [AdminLoginController::class, 'store'])
    ->middleware('web')
    ->name('admin.manual-login');

Route::get('/admin-password/setup/{token}', [AdminPasswordSetupController::class, 'edit'])
    ->name('admin.password-setup.edit');
Route::post('/admin-password/setup/{token}', [AdminPasswordSetupController::class, 'update'])
    ->name('admin.password-setup.update');
