<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CountryPricing;
use Illuminate\Http\Request;

class CountryPricingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = CountryPricing::latest()->paginate(15);
        return view('admin.countries.index', compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.countries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'country_name' => 'required|string|max:255',
            'country_code' => 'required|string|max:10|unique:country_pricings',
            'price' => 'required|numeric|min:0'
        ]);

        CountryPricing::create($request->all());

        return redirect()->route('admin.countries.index')
            ->with('success', 'Country pricing created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CountryPricing $country)
    {
        return view('admin.countries.edit', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CountryPricing $country)
    {
        $request->validate([
            'country_name' => 'required|string|max:255',
            'country_code' => 'required|string|max:10|unique:country_pricings,country_code,' . $country->id,
            'price' => 'required|numeric|min:0'
        ]);

        $country->update($request->all());

        return redirect()->route('admin.countries.index')
            ->with('success', 'Country pricing updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CountryPricing $country)
    {
        if ($country->orders()->count() > 0) {
            return redirect()->route('admin.countries.index')
                ->with('error', 'Cannot delete country with existing orders.');
        }

        $country->delete();

        return redirect()->route('admin.countries.index')
            ->with('success', 'Country pricing deleted successfully.');
    }
}
