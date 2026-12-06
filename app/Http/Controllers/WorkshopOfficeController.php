<?php

namespace App\Http\Controllers;

use App\Models\ArtWorkshopRegistration;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use OpenSpout\Common\Entity\Cell\StringCell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WorkshopOfficeController extends Controller
{
    public function index(): Response
    {
        $records = Auth::guard('workshop')->check()
            ? ArtWorkshopRegistration::orderByDesc('id')->paginate(25)
            : null;

        return response()->view('admin.workshop-office', ['records' => $records])
            ->header('Cache-Control', 'private, no-store');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = strtolower(trim($credentials['email']));
        if (! Auth::guard('workshop')->attempt($credentials)) {
            return back()->withInput(['email' => $credentials['email']])
                ->withErrors(['email' => 'Email o password non corretti.']);
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }
        $request->session()->regenerate();

        return redirect()->route('workshop-office.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('workshop')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('workshop-office.index');
    }

    public function download(): StreamedResponse
    {
        abort_unless(Auth::guard('workshop')->check() || Auth::guard('web')->user()?->canAccessPanel(Filament::getPanel('admin')), 403);

        return response()->streamDownload(function () {
            $options = new Options();
            $options->setColumnWidth(20, 1, 2, 3, 4, 6, 7);
            $options->setColumnWidth(38, 5);
            $options->setColumnWidth(65, 8);
            $writer = new Writer($options);
            $writer->openToFile('php://output');
            try {
                $writer->getCurrentSheet()->setName('Registrazioni');
                $writer->addRow(Row::fromValues(ArtWorkshopRegistration::OFFICE_COLUMNS, (new Style())->setFontBold()));
                foreach (ArtWorkshopRegistration::query()->lazyByIdDesc() as $record) {
                    $cells = array_map(fn (string $value) => new StringCell($value, null), $record->officeValues());
                    $writer->addRow(new Row($cells));
                }
            } finally {
                $writer->close();
            }
        }, 'registrazioni-laboratorio.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
