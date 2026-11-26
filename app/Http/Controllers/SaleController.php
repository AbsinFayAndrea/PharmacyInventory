<?php

namespace App\Http\Controllers;

use App\Domain\Discounts\Discount;
use App\Domain\Discounts\FixedDiscount;
use App\Domain\Discounts\PercentageDiscount;
use App\Domain\Payments\CashPayment;
use App\Domain\Payments\EWalletPayment;
use App\Domain\Payments\PaymentMethodInterface;
use App\Models\Medicine;
use App\Models\Payment;
use App\Models\Sale;
use App\Services\SaleService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use InvalidArgumentException;

class SaleController extends Controller
{
    public function __construct(
        private readonly SaleService $saleService
    ) {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Sale::class);

        $sales = Sale::with(['user', 'payment', 'items'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = trim((string) $request->input('search'));
                $q->where(function ($sub) use ($term) {
                    $sub->where('sale_number', 'like', "%{$term}%")
                        ->orWhere('prescription_number', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('to')))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        Gate::authorize('create', Sale::class);

        $medicines = Medicine::with(['batches' => function ($q) {
            $q->where('quantity', '>', 0)
                ->whereDate('expiry_date', '>=', now()->toDateString())
                ->orderBy('expiry_date');
        }])
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (Medicine $med) {
                return [
                    'id' => $med->id,
                    'name' => $med->name,
                    'generic_name' => $med->generic_name,
                    'category' => $med->category,
                    'unit_price' => (float) $med->unit_price,
                    'requires_prescription' => $med->isPrescriptionRequired(),
                    'sellable_stock' => (int) $med->batches->sum('quantity'),
                    'next_expiry' => $med->batches->first()?->expiry_date?->format('M d, Y'),
                ];
            });

        return view('sales.create', compact('medicines'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Sale::class);

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'exists:medicines,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'discount_type' => ['required', 'in:none,percentage,fixed'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,ewallet'],
            'amount_tendered' => ['required', 'numeric', 'min:0.01'],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'prescription_number' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $discount = $this->resolveDiscount(
                $validated['discount_type'],
                (float) ($validated['discount_value'] ?? 0)
            );

            $paymentMethod = $this->resolvePaymentMethod(
                $validated['payment_method'],
                (float) $validated['amount_tendered'],
                $validated['payment_reference'] ?? null
            );

            $sale = $this->saleService->createSale(
                cashier: $request->user(),
                items: $validated['items'],
                discount: $discount,
                paymentMethod: $paymentMethod,
                prescriptionNumber: $validated['prescription_number'] ?? null
            );
        } catch (DomainException | InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['sale' => $e->getMessage()]);
        }

        return redirect()->route('sales.show', $sale)->with('success', "Sale {$sale->sale_number} completed successfully.");
    }

    public function show(Sale $sale): View
    {
        Gate::authorize('view', $sale);

        $sale->load(['user', 'payment', 'items.batch.medicine']);

        return view('sales.show', compact('sale'));
    }

    public function cancel(Request $request, Sale $sale): RedirectResponse
    {
        Gate::authorize('cancel', $sale);

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->saleService->cancelSale($sale, $request->user(), $validated['reason'] ?? null);
        } catch (DomainException | InvalidArgumentException $e) {
            return back()->withErrors(['cancel' => $e->getMessage()]);
        }

        return redirect()->route('sales.show', $sale)->with('success', "Sale {$sale->sale_number} has been cancelled and stock restored.");
    }

    private function resolveDiscount(string $type, float $value): ?Discount
    {
        return match ($type) {
            'percentage' => new PercentageDiscount($value),
            'fixed' => new FixedDiscount($value),
            default => null,
        };
    }

    private function resolvePaymentMethod(string $method, float $amountTendered, ?string $reference): PaymentMethodInterface
    {
        return match ($method) {
            Payment::METHOD_EWALLET => new EWalletPayment($amountTendered, (string) $reference),
            default => new CashPayment($amountTendered),
        };
    }
}
