<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegionController extends Controller
{
    public function index(): View
    {
        $regions = Region::orderBy('name')->get();

        return view('panitia.regions.index', compact('regions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('regions', 'code')],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $data['code'] = strtoupper($data['code']);
        Region::create($data);

        return back()->with('success', 'Kontingen berhasil ditambahkan.');
    }

    public function update(Request $request, Region $region): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('regions', 'code')->ignore($region->id)],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $data['code'] = strtoupper($data['code']);
        $region->update($data);

        return back()->with('success', 'Kontingen berhasil diubah.');
    }

    public function destroy(Region $region): RedirectResponse
    {
        $region->delete();

        return back()->with('success', 'Kontingen berhasil dihapus.');
    }
}
