@extends('layouts.master')

@section('title') Pharmacy Inventory | POS New Sale @endsection

@section('contents')
<div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
    <div>
        <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Point of Sale (Dispensing)</h5>
        <p class="text-xs text-textmuted mb-0">Stock is automatically allocated in FEFO order (earliest valid expiry first).</p>
    </div>
    <a href="{{ route('sales.index') }}" class="ti-btn ti-btn-light !mb-0 mt-3 md:mt-0">Sales History</a>
</div>

<div x-data="posTerminal({{ Js::from($medicines) }})" class="grid grid-cols-12 gap-6">
    <form method="POST" action="{{ route('sales.store') }}" class="col-span-12 grid grid-cols-12 gap-6">
        @csrf

        <!-- Items Selection -->
        <div class="col-span-12 lg:col-span-8">
            <div class="box">
                <div class="box-header flex justify-between items-center">
                    <div class="box-title">Order Line Items</div>
                    <button type="button" @click="addRow()" class="ti-btn ti-btn-sm ti-btn-primary">
                        <i class="ri-add-line me-1"></i> Add Medicine
                    </button>
                </div>
                <div class="box-body space-y-4">
                    <template x-for="(row, index) in rows" :key="row.key">
                        <div class="grid grid-cols-12 gap-3 items-end p-3 rounded-md border border-defaultborder bg-light/40">
                            <div class="col-span-12 md:col-span-6">
                                <label class="form-label text-xs">Medicine</label>
                                <select :name="`items[${index}][medicine_id]`" x-model="row.medicine_id" class="form-control" required>
                                    <option value="">Select medicine...</option>
                                    <template x-for="med in medicines" :key="med.id">
                                        <option :value="med.id" :disabled="med.sellable_stock <= 0"
                                            x-text="`${med.name} (${med.generic_name}) — ₱${med.unit_price.toFixed(2)} | Stock: ${med.sellable_stock}${med.requires_prescription ? ' [Rx]' : ''}`">
                                        </option>
                                    </template>
                                </select>
                                <template x-if="selectedMedicine(row)">
                                    <div class="text-[11px] text-textmuted mt-1">
                                        Next FEFO expiry: <span class="font-medium" x-text="selectedMedicine(row).next_expiry ?? 'None'"></span>
                                        <span x-show="selectedMedicine(row).requires_prescription" class="badge bg-warning/10 text-warning ms-1">Rx Required</span>
                                    </div>
                                </template>
                            </div>

                            <div class="col-span-6 md:col-span-2">
                                <label class="form-label text-xs">Qty</label>
                                <input type="number" min="1" :max="selectedMedicine(row)?.sellable_stock ?? 9999"
                                    :name="`items[${index}][quantity]`" x-model.number="row.quantity" class="form-control" required>
                            </div>

                            <div class="col-span-4 md:col-span-3">
                                <label class="form-label text-xs">Line Subtotal</label>
                                <div class="form-control bg-white font-semibold" x-text="`₱${lineTotal(row).toFixed(2)}`"></div>
                            </div>

                            <div class="col-span-2 md:col-span-1 text-end">
                                <button type="button" @click="removeRow(index)" x-show="rows.length > 1"
                                    class="ti-btn ti-btn-sm ti-btn-danger" title="Remove">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Checkout Panel -->
        <div class="col-span-12 lg:col-span-4">
            <div class="box">
                <div class="box-header">
                    <div class="box-title">Checkout &amp; Payment</div>
                </div>
                <div class="box-body space-y-4">
                    <div :class="requiresRx ? 'p-3 rounded-md bg-warning/10 border border-warning/30' : ''">
                        <label for="prescription_number" class="form-label text-xs"
                            :class="requiresRx ? 'font-semibold text-warning' : ''">
                            <span x-text="requiresRx ? 'Prescription Number (Required for Rx Medicine)' : 'Prescription Number (Optional)'"></span>
                        </label>
                        <input type="text" id="prescription_number" name="prescription_number" value="{{ old('prescription_number') }}"
                            class="form-control" :required="requiresRx"
                            :placeholder="requiresRx ? 'e.g. RX-2026-00415' : 'Optional for OTC'">
                    </div>

                    <div class="grid grid-cols-12 gap-3">
                        <div class="col-span-6">
                            <label for="discount_type" class="form-label text-xs">Discount Type</label>
                            <select id="discount_type" name="discount_type" x-model="discountType" class="form-control">
                                <option value="none">None</option>
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed (&#8369;)</option>
                            </select>
                        </div>
                        <div class="col-span-6">
                            <label for="discount_value" class="form-label text-xs">Discount Value</label>
                            <input type="number" step="0.01" min="0" id="discount_value" name="discount_value"
                                x-model.number="discountValue" :disabled="discountType === 'none'" class="form-control">
                        </div>
                    </div>

                    <div class="border-t border-b border-defaultborder py-3 space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span class="text-textmuted">Subtotal:</span>
                            <span class="font-medium" x-text="`₱${subtotal().toFixed(2)}`"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-textmuted">Discount:</span>
                            <span class="text-danger" x-text="`-₱${discountAmount().toFixed(2)}`"></span>
                        </div>
                        <div class="flex justify-between text-base font-bold pt-1">
                            <span>Total Payable:</span>
                            <span class="text-primary" x-text="`₱${finalTotal().toFixed(2)}`"></span>
                        </div>
                    </div>

                    <div>
                        <label for="payment_method" class="form-label text-xs">Payment Method</label>
                        <select id="payment_method" name="payment_method" x-model="paymentMethod" class="form-control" required>
                            <option value="cash">Cash</option>
                            <option value="ewallet">E-Wallet (GCash / Maya)</option>
                        </select>
                    </div>

                    <div x-show="paymentMethod === 'ewallet'">
                        <label for="payment_reference" class="form-label text-xs">E-Wallet Reference #</label>
                        <input type="text" id="payment_reference" name="payment_reference" value="{{ old('payment_reference') }}"
                            class="form-control" :required="paymentMethod === 'ewallet'" placeholder="e.g. GCASH-902184">
                    </div>

                    <div>
                        <label for="amount_tendered" class="form-label text-xs">Amount Tendered (&#8369;)</label>
                        <input type="number" step="0.01" min="0.01" id="amount_tendered" name="amount_tendered"
                            x-model.number="amountTendered" class="form-control" required>
                        <div class="flex justify-between text-xs mt-1">
                            <span class="text-textmuted">Change:</span>
                            <span class="font-semibold text-success" x-text="`₱${changeAmount().toFixed(2)}`"></span>
                        </div>
                    </div>

                    <button type="submit" class="ti-btn ti-btn-primary-full text-white w-full !mb-0 py-2">
                        <i class="ri-check-double-line me-1"></i> Complete Sale
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function posTerminal(medicines) {
        return {
            medicines,
            rows: [{ key: Date.now(), medicine_id: '', quantity: 1 }],
            discountType: '{{ old('discount_type', 'none') }}',
            discountValue: {{ (float) old('discount_value', 0) }},
            paymentMethod: '{{ old('payment_method', 'cash') }}',
            amountTendered: {{ (float) old('amount_tendered', 0) }},

            addRow() {
                this.rows.push({ key: Date.now() + Math.random(), medicine_id: '', quantity: 1 });
            },
            removeRow(index) {
                this.rows.splice(index, 1);
            },
            selectedMedicine(row) {
                return this.medicines.find(m => String(m.id) === String(row.medicine_id)) || null;
            },
            lineTotal(row) {
                const med = this.selectedMedicine(row);
                if (!med || !row.quantity) return 0;
                return med.unit_price * Number(row.quantity);
            },
            get requiresRx() {
                return this.rows.some(r => this.selectedMedicine(r)?.requires_prescription);
            },
            subtotal() {
                return this.rows.reduce((sum, r) => sum + this.lineTotal(r), 0);
            },
            discountAmount() {
                const sub = this.subtotal();
                const val = Math.max(0, Number(this.discountValue) || 0);
                if (this.discountType === 'percentage') {
                    return Math.min(sub, sub * (Math.min(100, val) / 100));
                }
                if (this.discountType === 'fixed') {
                    return Math.min(sub, val);
                }
                return 0;
            },
            finalTotal() {
                return Math.max(0, this.subtotal() - this.discountAmount());
            },
            changeAmount() {
                return Math.max(0, (Number(this.amountTendered) || 0) - this.finalTotal());
            }
        };
    }
</script>
@endpush
