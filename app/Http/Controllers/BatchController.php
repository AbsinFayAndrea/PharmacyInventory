<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Medicine;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\InventoryService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use InvalidArgumentException;

class BatchController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService
    ) {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Batch::class);

        $today = now()->toDateString();
        $soon = now()->addDays(30)->toDateString();

        $batches = Batch::with(['medicine', 'supplier'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = trim((string) $request->input('search'));
                $q->where(function ($sub) use ($term) {
                    $sub->where('batch_number', 'like', "%{$term}%")
                        ->orWhereHas('medicine', fn ($m) => $m->where('name', 'like', "%{$term}%")->orWhere('generic_name', 'like', "%{$term}%"));
                });
            })
            ->when($request->filled('status'), function ($q) use ($request, $today, $soon) {
                match ($request->input('status')) {
                    'sellable' => $q->where('quantity', '>', 0)->whereDate('expiry_date', '>=', $today),
                    'expiring' => $q->where('quantity', '>', 0)->whereBetween('expiry_date', [$today, $soon]),
                    'expired' => $q->whereDate('expiry_date', '<', $today),
                    'empty' => $q->where('quantity', '<=', 0),
                    default => null,
                };
            })
            ->orderBy('expiry_date')
            ->paginate(10)
            ->withQueryString();

        return view('batches.index', compact('batches'));
    }

    public function create(): View
    {
        Gate::authorize('receive', Batch::class);

        $medicines = Medicine::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        return view('batches.create', compact('medicines', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('receive', Batch::class);

        $validated = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'batch_number' => ['required', 'string', 'max:100'],
            'expiry_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'received_date' => ['required', 'date'],
        ]);

        $medicine = Medicine::findOrFail($validated['medicine_id']);
        $supplier = Supplier::findOrFail($validated['supplier_id']);

        try {
            $batch = $this->inventoryService->receiveStock($medicine, $supplier, $validated, $request->user());
        } catch (DomainException | InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('batches.index')->with('success', "Stock received for {$medicine->name} (Batch {$batch->batch_number}).");
    }

    public function adjustForm(Batch $batch): View
    {
        Gate::authorize('adjust', $batch);

        $batch->load(['medicine', 'supplier']);

        return view('batches.adjust', compact('batch'));
    }

    public function adjust(Request $request, Batch $batch): RedirectResponse
    {
        Gate::authorize('adjust', $batch);

        $validated = $request->validate([
            'direction' => ['required', 'in:increase,decrease'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $delta = $validated['direction'] === 'increase'
            ? (int) $validated['quantity']
            : -(int) $validated['quantity'];

        try {
            $this->inventoryService->adjustStock($batch, $delta, $validated['reason'], $request->user(), true);
        } catch (DomainException | InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('batches.index')->with('success', "Batch {$batch->batch_number} stock adjusted successfully.");
    }

    public function movements(Request $request): View
    {
        Gate::authorize('viewAny', Batch::class);

        $movements = StockMovement::with(['batch.medicine', 'user'])
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = trim((string) $request->input('search'));
                $q->where(function ($sub) use ($term) {
                    $sub->where('reference', 'like', "%{$term}%")
                        ->orWhereHas('batch', fn ($b) => $b->where('batch_number', 'like', "%{$term}%"));
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('batches.movements', compact('movements'));
    }
}
