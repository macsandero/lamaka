<?php

namespace Tests\Feature;

use App\Models\ArtWorkshopRegistration;
use App\Models\User;
use App\Models\WorkshopOperator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use ZipArchive;

class WorkshopOfficeTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_can_read_and_export_only_the_workshop(): void
    {
        $email = 'operator@example.test';
        WorkshopOperator::forceCreate(['email' => $email, 'password' => Hash::make('test-only')]);
        $record = ArtWorkshopRegistration::create([
            'first_name' => 'Mario', 'last_name' => 'Verifica', 'phone' => '001234',
            'interested_in_participating' => true, 'message' => '=test',
        ]);
        $this->get(route('workshop-office.index'))->assertOk()->assertDontSee('001234');
        $this->get(route('workshop-office.download'))->assertForbidden();
        foreach (['workshop-office.show', 'workshop-office.record-pdf'] as $name) {
            $this->get(route($name, $record))->assertForbidden();
        }
        $this->get(route('workshop-office.pdf'))->assertForbidden();
        $this->post(route('workshop-office.login'), ['email' => $email, 'password' => 'test-only'])
            ->assertRedirect(route('workshop-office.index'));
        $this->assertGuest('web');
        $this->get(route('workshop-office.index'))->assertOk()->assertSee('001234')->assertSee('Scarica Excel');
        $this->get(route('workshop-office.show', $record))->assertOk()->assertSee('=test')
            ->assertSee(route('workshop-office.record-pdf', $record));
        foreach ([route('workshop-office.pdf'), route('workshop-office.record-pdf', $record)] as $url) {
            $response = $this->get($url)->assertOk()->assertDownload()->assertHeader('Content-Type', 'application/pdf');
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
        foreach (['/admin', '/admin/users', '/admin/laboratorio-arte', '/agenda', '/uova'] as $path) {
            $this->get($path)->assertRedirect('/admin/login');
        }
        $export = $this->get(route('workshop-office.download'))->assertDownload('registrazioni-laboratorio.xlsx');
        $file = tempnam(sys_get_temp_dir(), 'xlsx');
        try {
            file_put_contents($file, $export->streamedContent());
            $zip = new ZipArchive();
            $this->assertTrue($zip->open($file));
            $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
            $zip->close();
            $this->assertStringContainsString('001234', $sheet);
            $this->assertStringContainsString('=test', $sheet);
            $this->assertStringNotContainsString('<f>', $sheet);
        } finally {
            unlink($file);
        }
        $this->post(route('workshop-office.logout'))->assertRedirect();
        $this->get(route('workshop-office.download'))->assertForbidden();
    }

    public function test_export_for_main_admin_only(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false, 'is_super_admin' => false]))
            ->get(route('workshop-office.download'))->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('workshop-office.download'))->assertDownload('registrazioni-laboratorio.xlsx');
    }
}
