<?php

namespace App\Http\Controllers;

use App\Models\CarAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CarAlertController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $currentYear = (int) date('Y') + 1;
        $data = $request->validate([
            'make' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year_from' => ['nullable', 'integer', 'min:1900', 'max:'.$currentYear],
            'year_to' => ['nullable', 'integer', 'min:1900', 'max:'.$currentYear, 'gte:year_from'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'price_to' => ['nullable', 'numeric', 'min:0', 'gte:price_from'],
        ]);

        $request->user()->carAlerts()->create($data);

        return back()->with('alert_status', 'Paziņojums saglabāts. Kad parādīsies atbilstošs sludinājums, redzēsi to iesūtnē.');
    }

    public function destroy(CarAlert $alert): RedirectResponse
    {
        abort_unless($alert->user_id === auth()->id(), 403);

        $alert->delete();

        return back();
    }
}
