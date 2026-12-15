<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.plans.index', ['plans' => Plan::withTrashed()->latest()->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.plans.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required','string','max:100','unique:plans,name'],
            'description' => ['nullable','string','max:1000'],
            'billing_cycle' => ['required','in:free,monthly,yearly'],
            'price' => ['required','numeric','min:0'],
            'duration_days' => ['required','integer','min:0','max:3650'],
            'is_active' => ['nullable','boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        Plan::create($data);
        return redirect()->route('admin.plans.index')->with('success','Paket premium berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Plan $plan): RedirectResponse
    {
        return redirect()->route('admin.plans.edit', $plan);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plan $plan): View
    {
        return view('admin.plans.form', compact('plan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required','string','max:100','unique:plans,name,' . $plan->id],
            'description' => ['nullable','string','max:1000'],
            'billing_cycle' => ['required','in:free,monthly,yearly'],
            'price' => ['required','numeric','min:0'],
            'duration_days' => ['required','integer','min:0','max:3650'],
            'is_active' => ['nullable','boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $plan->update($data);
        return redirect()->route('admin.plans.index')->with('success','Paket premium berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plan $plan): RedirectResponse
    {
        $plan->delete();
        return back()->with('success','Paket premium berhasil dinonaktifkan.');
    }
}
