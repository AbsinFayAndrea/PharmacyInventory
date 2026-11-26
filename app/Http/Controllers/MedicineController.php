<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService
    ) {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Medicine::class);

        $categories = Medicine::query()->select('category')->distinct()->orderBy('category')->pluck('category');

        $medicines = Medicine::with('batches')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = trim((string) $request->input('search'));
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('generic_name', 'like', "%{$term}%")
                        ->orWhere('category', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->input('category')))
            ->when($request->filled('rx'), fn ($q) => $q->where('requires_prescription', $request->input('rx') === 'yes'))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->input('status') === 'active'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('medicines.index', compact('medicines', 'categories'));
    }

    public function create(): View
    {
        Gate::authorize('create', Medicine::class);

        return view('medicines.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Medicine::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'generic_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'unit_price' => ['required', 'numeric', 'min:0.01'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'requires_prescription' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $medicine = Medicine::create([
            'name' => $validated['name'],
            'generic_name' => $validated['generic_name'],
            'category' => $validated['category'],
            'unit_price' => $validated['unit_price'],
            'reorder_level' => $validated['reorder_level'],
            'requires_prescription' => $request->boolean('requires_prescription', false),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->auditService->log($request->user(), 'medicine.created', 'Medicine', $medicine->id, [
            'name' => $medicine->name,
            'unit_price' => $medicine->unit_price,
            'requires_prescription' => $medicine->requires_prescription,
        ]);

        return redirect()->route('medicines.index')->with('success', 'Medicine created successfully.');
    }

    public function edit(Medicine $medicine): View
    {
        Gate::authorize('update', $medicine);

        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        Gate::authorize('update', $medicine);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'generic_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'unit_price' => ['required', 'numeric', 'min:0.01'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'requires_prescription' => ['nullable', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ]);

        $oldPrice = $medicine->unit_price;

        $medicine->update([
            'name' => $validated['name'],
            'generic_name' => $validated['generic_name'],
            'category' => $validated['category'],
            'unit_price' => $validated['unit_price'],
            'reorder_level' => $validated['reorder_level'],
            'requires_prescription' => $request->boolean('requires_prescription', false),
            'is_active' => (bool) $validated['is_active'],
        ]);

        $this->auditService->log($request->user(), 'medicine.updated', 'Medicine', $medicine->id, [
            'name' => $medicine->name,
            'old_price' => $oldPrice,
            'new_price' => $medicine->unit_price,
            'is_active' => $medicine->is_active,
        ]);

        return redirect()->route('medicines.index')->with('success', 'Medicine updated successfully.');
    }

    public function destroy(Request $request, Medicine $medicine): RedirectResponse
    {
        Gate::authorize('delete', $medicine);

        if ($medicine->batches()->exists()) {
            $medicine->update(['is_active' => false]);
            $this->auditService->log($request->user(), 'medicine.deactivated', 'Medicine', $medicine->id, [
                'reason' => 'Has batch records',
            ]);

            return redirect()->route('medicines.index')->with('success', 'Medicine has batch records and was marked inactive instead of deleted.');
        }

        $id = $medicine->id;
        $name = $medicine->name;
        $medicine->delete();

        $this->auditService->log($request->user(), 'medicine.deleted', 'Medicine', $id, ['name' => $name]);

        return redirect()->route('medicines.index')->with('success', 'Medicine deleted successfully.');
    }
}
