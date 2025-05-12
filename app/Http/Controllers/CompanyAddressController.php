<?php

namespace App\Http\Controllers;

use App\Models\CompanyAddress;
use Illuminate\Http\Request;
class CompanyAddressController extends Controller
{
    public function index()
    {
        $addresses = CompanyAddress::orderByDesc('is_default')->get();
        return view('company_addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('company_addresses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address_name' => 'nullable|string|max:100',
            'building_no' => 'nullable|string|max:50',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'region' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'required|string|max:100',
            'is_default' => 'nullable|boolean',
        ]);

        if ($request->has('is_default') && $request->is_default) {
            CompanyAddress::where('is_default', true)->update(['is_default' => false]);
        }

        CompanyAddress::create($validated);
        return redirect()->route('company-addresses.index')->with('success', 'Address added.');
    }

    public function edit(CompanyAddress $companyAddress)
    {
        return view('company_addresses.edit', compact('companyAddress'));
    }

    public function update(Request $request, CompanyAddress $companyAddress)
    {
        $validated = $request->validate([
            'address_name' => 'nullable|string|max:100',
            'building_no' => 'nullable|string|max:50',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'region' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'required|string|max:100',
            'is_default' => 'nullable|boolean',
        ]);

        if ($request->has('is_default') && $request->is_default) {
            CompanyAddress::where('is_default', true)->update(['is_default' => false]);
        }

        $companyAddress->update($validated);
        return redirect()->route('company-addresses.index')->with('success', 'Address updated.');
    }

    public function destroy(CompanyAddress $companyAddress)
    {
        $companyAddress->delete();
        return redirect()->route('company-addresses.index')->with('success', 'Address deleted.');
    }
}