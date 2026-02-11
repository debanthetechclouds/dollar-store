<x-admin::layouts>
    <x-slot:title>
        @lang('purchase::app.orders.edit-title')
    </x-slot>

    <x-admin::form
        :action="route('admin.purchase.orders.update', $purchaseOrder->id)"
        method="PUT"
        enctype="multipart/form-data"
    >
        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('Edit Purchase Order') - {{ $purchaseOrder->increment_id }}
            </p>

            <div class="flex items-center gap-x-2.5">
                <a
                    href="{{ route('admin.purchase.orders.view', $purchaseOrder->id) }}"
                    class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                >
                    @lang('Back')
                </a>

                <button
                    type="submit"
                    class="primary-button"
                >
                    @lang('Update Purchase Order')
                </button>
            </div>
        </div>

        <div class="mt-3.5 flex gap-2.5 max-xl:flex-wrap">
            <!-- Left Section -->
            <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                
                <!-- Order Information -->
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('Order Information')
                    </p>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('Order Name')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="text"
                            name="name"
                            rules="required"
                            value="{{ old('name', $purchaseOrder->name) }}"
                            placeholder="Enter order name"
                        />

                        <x-admin::form.control-group.error control-name="name" />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('Supplier')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="select"
                            name="supplier_id"
                            rules="required"
                            value="{{ old('supplier_id', $purchaseOrder->supplier_id) }}"
                        >
                            <option value="">@lang('Select Supplier')</option>
                            @foreach ($suppliers as $supplier)
                                <option 
                                    value="{{ $supplier->id }}"
                                    {{ old('supplier_id', $purchaseOrder->supplier_id) == $supplier->id ? 'selected' : '' }}
                                >
                                    {{ $supplier->name }} ({{ $supplier->code }})
                                </option>
                            @endforeach
                        </x-admin::form.control-group.control>

                        <x-admin::form.control-group.error control-name="supplier_id" />
                    </x-admin::form.control-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('Currency')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="currency_id"
                                rules="required"
                                value="{{ old('currency_id', $purchaseOrder->currency_id) }}"
                            >
                                @foreach ($currencies as $currency)
                                    <option 
                                        value="{{ $currency->id }}"
                                        {{ old('currency_id', $purchaseOrder->currency_id) == $currency->id ? 'selected' : '' }}
                                    >
                                        {{ $currency->code }} - {{ $currency->name }}
                                    </option>
                                @endforeach
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="currency_id" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('Priority')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="priority"
                                value="{{ old('priority', $purchaseOrder->priority) }}"
                            >
                                <option value="low" {{ old('priority', $purchaseOrder->priority) == 'low' ? 'selected' : '' }}>@lang('Low')</option>
                                <option value="normal" {{ old('priority', $purchaseOrder->priority) == 'normal' ? 'selected' : '' }}>@lang('Normal')</option>
                                <option value="high" {{ old('priority', $purchaseOrder->priority) == 'high' ? 'selected' : '' }}>@lang('High')</option>
                                <option value="urgent" {{ old('priority', $purchaseOrder->priority) == 'urgent' ? 'selected' : '' }}>@lang('Urgent')</option>
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="priority" />
                        </x-admin::form.control-group>
                    </div>

                    {{--<div class="grid grid-cols-2 gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('Order Date')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="datetime-local"
                                name="ordered_at"
                                rules="required"
                                value="{{ old('ordered_at', $purchaseOrder->ordered_at->format('Y-m-d\TH:i')) }}"
                            />

                            <x-admin::form.control-group.error control-name="ordered_at" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('Expected Delivery Date')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="datetime-local"
                                name="expected_delivery_date"
                                value="{{ old('expected_delivery_date', $purchaseOrder->expected_delivery_date ? $purchaseOrder->expected_delivery_date->format('Y-m-d\TH:i') : '') }}"
                            />

                            <x-admin::form.control-group.error control-name="expected_delivery_date" />
                        </x-admin::form.control-group>
                    </div>--}}
                    <div class="grid grid-cols-2 gap-4">
    <x-admin::form.control-group>
        <x-admin::form.control-group.label class="required">
            @lang('Order Date')
        </x-admin::form.control-group.label>

            <x-admin::form.control-group.control
            type="date"
            name="ordered_at"
            rules="required"
            value="{{ old('ordered_at', $purchaseOrder->ordered_at->format('Y-m-d')) }}"
            label="{{ trans('Order Date') }}"
            placeholder="{{ trans('Order Date') }}"
        />

        <x-admin::form.control-group.error control-name="ordered_at" />
    </x-admin::form.control-group>

    <x-admin::form.control-group>
        <x-admin::form.control-group.label>
            @lang('Expected Delivery Date')
        </x-admin::form.control-group.label>

        <x-admin::form.control-group.control
            type="date"
            name="expected_delivery_date"
            value="{{ old('expected_delivery_date', optional($purchaseOrder->expected_delivery_date)->format('Y-m-d')) }}"
            label="{{ trans('Expected Delivery Date') }}"
            placeholder="{{ trans('Expected Delivery Date') }}"
        />


        <x-admin::form.control-group.error control-name="expected_delivery_date" />
    </x-admin::form.control-group>
</div>

                    <x-admin::form.control-group class="!mb-0">
                        <x-admin::form.control-group.label>
                            @lang('Description')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="textarea"
                            name="description"
                            value="{{ old('description', $purchaseOrder->description) }}"
                            rows="3"
                        />

                        <x-admin::form.control-group.error control-name="description" />
                    </x-admin::form.control-group>
                </div>

                <!-- Order Items - Edit Mode -->
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900" id="order-items-container">
                    <div class="mb-4 flex items-center justify-between">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('Order Items')
                        </p>

                        <button
                            type="button"
                            class="secondary-button"
                            onclick="orderItems.addItem()"
                        >
                            @lang('Add Item')
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-800">
                                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Product</th>
                                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Quantity</th>
                                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Price</th>
                                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Discount %</th>
                                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Tax %</th>
                                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">Total</th>
                                    <th class="px-2 py-3 text-center text-sm font-medium text-gray-600 dark:text-gray-400">Action</th>
                                </tr>
                            </thead>
                            <tbody id="items-tbody"></tbody>
                        </table>
                    </div>

                    <!-- Order Totals -->
                    <div class="mt-4 flex justify-end">
                        <div class="w-64 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Subtotal:</span>
                                <span class="font-medium" id="subtotal-display">$0.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Discount:</span>
                                <span class="font-medium text-red-600" id="discount-display">-$0.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">Tax:</span>
                                <span class="font-medium" id="tax-display">$0.00</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-semibold dark:border-gray-700">
                                <span>Grand Total:</span>
                                <span id="grand-total-display">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('Terms & Conditions')
                    </p>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label>
                            @lang('Payment Terms')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="text"
                            name="payment_terms"
                            value="{{ old('payment_terms', $purchaseOrder->payment_terms) }}"
                            placeholder="e.g., Net 30 days"
                        />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label>
                            @lang('Delivery Terms')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="text"
                            name="delivery_terms"
                            value="{{ old('delivery_terms', $purchaseOrder->delivery_terms) }}"
                            placeholder="e.g., FOB, CIF"
                        />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group class="!mb-0">
                        <x-admin::form.control-group.label>
                            @lang('Terms & Conditions')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="textarea"
                            name="terms_conditions"
                            value="{{ old('terms_conditions', $purchaseOrder->terms_conditions) }}"
                            rows="4"
                        />
                    </x-admin::form.control-group>
                </div>
            </div>
        </div>
    </x-admin::form>

    @push('scripts')
    <script>
        const orderItems = {
            items: [],
            itemIndex: 0,
            currencyCode: '{{ core()->getBaseCurrency()->code }}',
            products: {!! json_encode($products->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'price' => $product->price ?? 0
                ];
            })->values()) !!},
            existingItems: {!! json_encode($purchaseOrder->items->map(function($item) {
                return [
                    'product_id' => $item->product_id,
                    'name' => $item->name,
                    'qty_ordered' => (float) $item->qty_ordered,
                    'price' => (float) $item->price,
                    'discount_percent' => (float) $item->discount_percent,
                    'tax_percent' => (float) $item->tax_percent,
                    'total' => (float) $item->total
                ];
            })->values()) !!},

            init() {
                if (this.existingItems.length > 0) {
                    this.existingItems.forEach(function(itemData) {
                        orderItems.addItemWithData(itemData);
                    });
                } else {
                    this.addItem();
                }
            },

            addItem() {
                this.addItemWithData({
                    product_id: '',
                    name: '',
                    qty_ordered: 1,
                    price: 0,
                    discount_percent: 0,
                    tax_percent: 0,
                    total: 0
                });
            },

            addItemWithData(itemData) {
                const index = this.itemIndex++;
                const item = {
                    index: index,
                    product_id: itemData.product_id || '',
                    name: itemData.name || '',
                    qty_ordered: itemData.qty_ordered || 1,
                    price: itemData.price || 0,
                    discount_percent: itemData.discount_percent || 0,
                    tax_percent: itemData.tax_percent || 0,
                    total: itemData.total || 0
                };

                this.items.push(item);
                this.renderItem(item);
                this.calculateItemTotal(item);
                this.updateTotals();
            },

            renderItem(item) {
                const tbody = document.getElementById('items-tbody');
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-200 dark:border-gray-800';
                row.id = 'item-row-' + item.index;
                
                let productOptions = '<option value="">Select Product</option>';
                this.products.forEach(function(p) {
                    const selected = p.id == item.product_id ? 'selected' : '';
                    productOptions += '<option value="' + p.id + '" data-price="' + p.price + '" data-name="' + p.name + '" ' + selected + '>' + p.name + ' (' + p.sku + ')</option>';
                });
                
                row.innerHTML = `
                    <td class="px-2 py-3">
                        <select name="items[${item.index}][product_id]" class="w-full rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900" onchange="orderItems.updateProductInfo(${item.index}, this)" required>
                            ${productOptions}
                        </select>
                    </td>
                    <td class="px-2 py-3">
                        <input type="number" name="items[${item.index}][qty_ordered]" value="${item.qty_ordered}" oninput="orderItems.updateItem(${item.index}, 'qty_ordered', this.value)" class="w-20 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900" step="0.01" min="0.01" required />
                    </td>
                    <td class="px-2 py-3">
                        <input type="number" name="items[${item.index}][price]" value="${item.price}" oninput="orderItems.updateItem(${item.index}, 'price', this.value)" class="w-24 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900" step="0.01" min="0" required />
                    </td>
                    <td class="px-2 py-3">
                        <input type="number" name="items[${item.index}][discount_percent]" value="${item.discount_percent}" oninput="orderItems.updateItem(${item.index}, 'discount_percent', this.value)" class="w-20 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900" step="0.01" min="0" max="100" />
                    </td>
                    <td class="px-2 py-3">
                        <input type="number" name="items[${item.index}][tax_percent]" value="${item.tax_percent}" oninput="orderItems.updateItem(${item.index}, 'tax_percent', this.value)" class="w-20 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900" step="0.01" min="0" />
                    </td>
                    <td class="px-2 py-3 text-sm font-medium" id="total-${item.index}">${this.formatPrice(item.total)}</td>
                    <td class="px-2 py-3 text-center">
                        <button type="button" class="text-red-600 hover:text-red-700" onclick="orderItems.removeItem(${item.index})">
                            <span class="icon-delete text-xl"></span>
                        </button>
                    </td>
                `;

                tbody.appendChild(row);
                
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'items[' + item.index + '][name]';
                hiddenInput.value = item.name;
                hiddenInput.id = 'name-' + item.index;
                row.appendChild(hiddenInput);
            },

            updateProductInfo(index, selectElement) {
                const selectedOption = selectElement.options[selectElement.selectedIndex];
                const price = selectedOption.getAttribute('data-price');
                const name = selectedOption.getAttribute('data-name');
                
                if (price && name) {
                    this.updateItem(index, 'price', price);
                    this.updateItem(index, 'name', name);
                    
                    const nameInput = document.getElementById('name-' + index);
                    if (nameInput) nameInput.value = name;
                    
                    const priceInput = selectElement.closest('tr').querySelector('input[name*="[price]"]');
                    if (priceInput) priceInput.value = price;
                }
            },

            updateItem(index, field, value) {
                const item = this.items.find(function(i) { return i.index === index; });
                if (item) {
                    item[field] = parseFloat(value) || 0;
                    this.calculateItemTotal(item);
                    this.updateTotals();
                }
            },

            calculateItemTotal(item) {
                const subtotal = item.qty_ordered * item.price;
                const discount = (subtotal * item.discount_percent) / 100;
                const tax = ((subtotal - discount) * item.tax_percent) / 100;
                item.total = subtotal - discount + tax;
                
                const totalElement = document.getElementById('total-' + item.index);
                if (totalElement) totalElement.textContent = this.formatPrice(item.total);
            },

            removeItem(index) {
                this.items = this.items.filter(function(i) { return i.index !== index; });
                const row = document.getElementById('item-row-' + index);
                if (row) row.remove();
                this.updateTotals();
            },

            updateTotals() {
                let subtotal = 0, discount = 0, tax = 0;
                this.items.forEach(function(item) {
                    const itemSubtotal = item.qty_ordered * item.price;
                    const itemDiscount = (itemSubtotal * item.discount_percent) / 100;
                    const itemTax = ((itemSubtotal - itemDiscount) * item.tax_percent) / 100;
                    subtotal += itemSubtotal;
                    discount += itemDiscount;
                    tax += itemTax;
                });
                document.getElementById('subtotal-display').textContent = this.formatPrice(subtotal);
                document.getElementById('discount-display').textContent = '-' + this.formatPrice(discount);
                document.getElementById('tax-display').textContent = this.formatPrice(tax);
                document.getElementById('grand-total-display').textContent = this.formatPrice(subtotal - discount + tax);
            },

            formatPrice(value) {
                return new Intl.NumberFormat('en-US', { style: 'currency', currency: this.currencyCode }).format(value || 0);
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() { orderItems.init(); });
        } else {
            orderItems.init();
        }
    </script>
    @endpush
</x-admin::layouts>