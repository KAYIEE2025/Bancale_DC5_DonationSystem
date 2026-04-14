<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Donor;
use App\Models\Campaign;
use App\Http\Requests\StoreDonationRequest;
use App\Http\Requests\UpdateDonationRequest;
use Inertia\Inertia;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with(['donor', 'campaign'])
            ->latest()
            ->paginate(10);

        return Inertia::render('Donations/Index', [
            'donations' => $donations,
        ]);
    }

    public function create()
    {
        $donors = Donor::orderBy('name')->get(['id', 'name']);
        $campaigns = Campaign::where('status', 'active')->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Donations/Create', [
            'donors' => $donors,
            'campaigns' => $campaigns,
        ]);
    }

    public function store(StoreDonationRequest $request)
    {
        Donation::create($request->validated());

        return redirect()->route('donations.index')
            ->with('success', 'Donation recorded successfully!');
    }

    public function show(Donation $donation)
    {
        $donation->load(['donor', 'campaign']);

        return Inertia::render('Donations/Show', [
            'donation' => $donation,
        ]);
    }

    public function edit(Donation $donation)
    {
        $donors = Donor::orderBy('name')->get(['id', 'name']);
        $campaigns = Campaign::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Donations/Edit', [
            'donation' => $donation,
            'donors' => $donors,
            'campaigns' => $campaigns,
        ]);
    }

    public function update(UpdateDonationRequest $request, Donation $donation)
    {
        $donation->update($request->validated());

        return redirect()->route('donations.index')
            ->with('success', 'Donation updated successfully!');
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('donations.index')
            ->with('success', 'Donation deleted successfully!');
    }
}
