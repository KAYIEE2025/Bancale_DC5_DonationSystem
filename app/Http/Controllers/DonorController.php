<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Http\Requests\StoreDonorRequest;
use App\Http\Requests\UpdateDonorRequest;
use Inertia\Inertia;

class DonorController extends Controller
{
    public function index()
    {
        $donors = Donor::withCount('donations')
            ->withSum('donations', 'amount')
            ->latest()
            ->paginate(10);

        return Inertia::render('Donors/Index', [
            'donors' => $donors,
        ]);
    }

    public function create()
    {
        return Inertia::render('Donors/Create');
    }

    public function store(StoreDonorRequest $request)
    {
        Donor::create($request->validated());

        return redirect()->route('donors.index')
            ->with('success', 'Donor added successfully!');
    }

    public function show(Donor $donor)
    {
        $donor->load(['donations.campaign']);

        return Inertia::render('Donors/Show', [
            'donor' => $donor,
        ]);
    }

    public function edit(Donor $donor)
    {
        return Inertia::render('Donors/Edit', [
            'donor' => $donor,
        ]);
    }

    public function update(UpdateDonorRequest $request, Donor $donor)
    {
        $donor->update($request->validated());

        return redirect()->route('donors.index')
            ->with('success', 'Donor updated successfully!');
    }

    public function destroy(Donor $donor)
    {
        $donor->delete();

        return redirect()->route('donors.index')
            ->with('success', 'Donor deleted successfully!');
    }
}
