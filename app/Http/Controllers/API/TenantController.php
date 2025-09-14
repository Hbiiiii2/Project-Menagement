<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Tenant::class);

        $tenants = auth()->user()->tenants()->withPivot('role')->get();

        return response()->json($tenants);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Tenant::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tenants,slug',
            'plan' => 'in:free,pro,enterprise',
            'settings' => 'nullable|array',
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

        $tenant->load('users');

        return response()->json($tenant, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tenant $tenant): JsonResponse
    {
        $this->authorize('view', $tenant);

        $tenant->load(['users' => function ($query) {
            $query->withPivot('role');
        }]);

        return response()->json($tenant);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tenant $tenant): JsonResponse
    {
        $this->authorize('update', $tenant);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|max:255|unique:tenants,slug,' . $tenant->id,
            'plan' => 'sometimes|in:free,pro,enterprise',
            'settings' => 'nullable|array',
        ]);

        $tenant->update($validated);

        return response()->json($tenant);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tenant $tenant): JsonResponse
    {
        $this->authorize('delete', $tenant);

        $tenant->delete();

        return response()->json(null, 204);
    }

    /**
     * Switch to a different tenant
     */
    public function switch(Request $request, Tenant $tenant): JsonResponse
    {
        $this->authorize('switch', $tenant);

        auth()->user()->switchTenant($tenant);

        return response()->json([
            'message' => 'Switched to tenant successfully',
            'tenant' => $tenant
        ]);
    }

    /**
     * Get tenant members
     */
    public function members(Tenant $tenant): JsonResponse
    {
        $this->authorize('view', $tenant);

        $members = $tenant->users()->withPivot('role')->get();

        return response()->json($members);
    }

    /**
     * Add member to tenant
     */
    public function addMember(Request $request, Tenant $tenant): JsonResponse
    {
        $this->authorize('manageMembers', $tenant);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:admin,manager,member,viewer',
        ]);

        $user = User::find($validated['user_id']);

        // Check if user is already a member
        if ($tenant->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'User is already a member'], 422);
        }

        $tenant->users()->attach($user->id, ['role' => $validated['role']]);

        $member = $tenant->users()->where('user_id', $user->id)->first();

        return response()->json($member, 201);
    }

    /**
     * Remove member from tenant
     */
    public function removeMember(Tenant $tenant, User $user): JsonResponse
    {
        $this->authorize('manageMembers', $tenant);

        // Don't allow removing the owner
        if ($tenant->users()->where('user_id', $user->id)->first()?->pivot?->role === 'owner') {
            return response()->json(['message' => 'Cannot remove tenant owner'], 422);
        }

        $tenant->users()->detach($user->id);

        return response()->json(null, 204);
    }

    /**
     * Update member role
     */
    public function updateMemberRole(Request $request, Tenant $tenant, User $user): JsonResponse
    {
        $this->authorize('manageMembers', $tenant);

        $validated = $request->validate([
            'role' => 'required|in:admin,manager,member,viewer',
        ]);

        // Don't allow changing owner role
        if ($tenant->users()->where('user_id', $user->id)->first()?->pivot?->role === 'owner') {
            return response()->json(['message' => 'Cannot change owner role'], 422);
        }

        $tenant->users()->updateExistingPivot($user->id, [
            'role' => $validated['role']
        ]);

        $member = $tenant->users()->where('user_id', $user->id)->first();

        return response()->json($member);
    }
}
