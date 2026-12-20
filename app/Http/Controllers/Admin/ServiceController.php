<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::withCount('bookings')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service(['is_active' => true, 'duration_minutes' => 30])]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = Service::create($request->serviceData());

        return redirect()->route('admin.services.index')->with('status', "Service \"{$service->name}\" created.");
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', ['service' => $service]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($request->serviceData());

        return redirect()->route('admin.services.index')->with('status', "Service \"{$service->name}\" updated.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        // Keep booking history intact: services with bookings are deactivated instead of deleted.
        if ($service->bookings()->exists()) {
            $service->update(['is_active' => false]);

            return redirect()->route('admin.services.index')
                ->with('status', "\"{$service->name}\" has bookings, so it was hidden from customers instead of deleted.");
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('status', "Service \"{$service->name}\" deleted.");
    }
}
