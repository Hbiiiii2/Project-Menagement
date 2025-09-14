<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = auth()->user()->tenants()->withPivot('role')->get();

        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        $this->authorize('create', Tenant::class);

        return view('tenants.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Tenant::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tenants,slug',
            'plan' => 'in:free,pro,enterprise',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
            
            // Ensure uniqueness
            $counter = 1;
            $originalSlug = $validated['slug'];
            while (Tenant::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $tenant = Tenant::create($validated);

        // Add creator as owner
        $tenant->users()->attach(auth()->id(), ['role' => 'owner']);

        // Switch user to new tenant
        auth()->user()->switchTenant($tenant);

        return redirect()->route('dashboard')
            ->with('success', 'Organization created successfully.');
    }

    public function show(Tenant $tenant)
    {
        $this->authorize('view', $tenant);

        $tenant->load(['users' => function ($query) {
            $query->withPivot('role');
        }]);

        return view('tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        $this->authorize('update', $tenant);

        return view('tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $this->authorize('update', $tenant);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tenants,slug,' . $tenant->id,
            'plan' => 'required|in:free,pro,enterprise',
        ]);

        $tenant->update($validated);

        return redirect()->route('tenants.show', $tenant)
            ->with('success', 'Organization updated successfully.');
    }

    public function switch(Tenant $tenant)
    {
        $this->authorize('switch', $tenant);

        auth()->user()->switchTenant($tenant);

        return redirect()->route('dashboard')
            ->with('success', 'Switched organization successfully.');
    }
}
