<?php

namespace App\Http\Controllers;

use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SportController extends Controller
{
    public function index(): View
    {
        $sports = Sport::orderBy('name')->get();

        return view('panitia.sports.index', compact('sports'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('sports', 'name')],
        ]);

        Sport::create($data);

        return back()->with('success', 'Cabang olahraga berhasil ditambahkan.');
    }

    public function update(Request $request, Sport $sport): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('sports', 'name')->ignore($sport->id)],
        ]);

        $sport->update($data);

        return back()->with('success', 'Cabang olahraga berhasil diubah.');
    }

    public function destroy(Sport $sport): RedirectResponse
    {
        $sport->delete();

        return back()->with('success', 'Cabang olahraga berhasil dihapus.');
    }

}
