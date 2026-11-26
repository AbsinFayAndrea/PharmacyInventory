<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService
    ) {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Supplier::class);

        $suppliers = Supplier::withCount('batches')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = trim((string) $request->input('search'));
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('contact_number', 'like', "%{$term}%")
                        ->orWhere('address', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->input('status') === 'active'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        Gate::authorize('create', Supplier::class);

        return view('suppliers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Supplier::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $supplier = Supplier::create([
            'name' => $validated['name'],
            'contact_number' => $validated['contact_number'],
            'address' => $validated['address'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->auditService->log($request->user(), 'supplier.created', 'Supplier', $supplier->id, [
            'name' => $supplier->name,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier): View
    {
        Gate::authorize('update', $supplier);

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        Gate::authorize('update', $supplier);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $supplier->update($validated);

        $this->auditService->log($request->user(), 'supplier.updated', 'Supplier', $supplier->id, [
            'name' => $supplier->name,
            'is_active' => $supplier->is_active,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Request $request, Supplier $supplier): RedirectResponse
    {
        Gate::authorize('delete', $supplier);

        if ($supplier->batches()->exists()) {
            $supplier->deactivate();
            $this->auditService->log($request->user(), 'supplier.deactivated', 'Supplier', $supplier->id, [
                'reason' => 'Has existing batches',
            ]);

            return redirect()->route('suppliers.index')->with('success', 'Supplier has batch history and was deactivated instead of deleted.');
        }

        $id = $supplier->id;
        $name = $supplier->name;
        $supplier->delete();

        $this->auditService->log($request->user(), 'supplier.deleted', 'Supplier', $id, ['name' => $name]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
