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
                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">
                        @lang('Product')
                    </th>
                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">
                        @lang('Quantity')
                    </th>
                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">
                        @lang('Price')
                    </th>
                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">
                        @lang('Discount %')
                    </th>
                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">
                        @lang('Tax %')
                    </th>
                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">
                        @lang('Total')
                    </th>
                    <th class="px-2 py-3 text-center text-sm font-medium text-gray-600 dark:text-gray-400">
                        @lang('Action')
                    </th>
                </tr>
            </thead>
            <tbody id="items-tbody">
                <!-- Items will be inserted here -->
            </tbody>
        </table>
    </div>

    <!-- Order Totals -->
    <div class="mt-4 flex justify-end">
        <div class="w-64 space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">@lang('Subtotal'):</span>
                <span class="font-medium" id="subtotal-display">$0.00</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">@lang('Discount'):</span>
                <span class="font-medium text-red-600" id="discount-display">-$0.00</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600 dark:text-gray-400">@lang('Tax'):</span>
                <span class="font-medium" id="tax-display">$0.00</span>
            </div>
            <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-semibold dark:border-gray-700">
                <span>@lang('Grand Total'):</span>
                <span id="grand-total-display">$0.00</span>
            </div>
        </div>
    </div>
</div>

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

        init() {
            // Add one item by default
            this.addItem();
        },

        addItem() {
            const index = this.itemIndex++;
            const item = {
                index: index,
                product_id: '',
                name: '',
                qty_ordered: 1,
                price: 0,
                discount_percent: 0,
                tax_percent: 0,
                total: 0
            };

            this.items.push(item);
            this.renderItem(item);
            this.updateTotals();
        },

        renderItem(item) {
            const tbody = document.getElementById('items-tbody');
            const row = document.createElement('tr');
            row.className = 'border-b border-gray-200 dark:border-gray-800';
            row.id = 'item-row-' + item.index;
            
            let productOptions = '<option value="">Select Product</option>';
            this.products.forEach(function(p) {
                productOptions += '<option value="' + p.id + '" data-price="' + p.price + '" data-name="' + p.name + '">' + p.name + ' (' + p.sku + ')</option>';
            });
            
            row.innerHTML = `
                <td class="px-2 py-3">
                    <select
                        name="items[${item.index}][product_id]"
                        class="w-full rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
                        onchange="orderItems.updateProductInfo(${item.index}, this)"
                        required
                    >
                        ${productOptions}
                    </select>
                </td>
                <td class="px-2 py-3">
                    <input
                        type="number"
                        name="items[${item.index}][qty_ordered]"
                        value="${item.qty_ordered}"
                        oninput="orderItems.updateItem(${item.index}, 'qty_ordered', this.value)"
                        class="w-20 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
                        step="0.01"
                        min="0.01"
                        required
                    />
                </td>
                <td class="px-2 py-3">
                    <input
                        type="number"
                        name="items[${item.index}][price]"
                        value="${item.price}"
                        oninput="orderItems.updateItem(${item.index}, 'price', this.value)"
                        class="w-24 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
                        step="0.01"
                        min="0"
                        required
                    />
                </td>
                <td class="px-2 py-3">
                    <input
                        type="number"
                        name="items[${item.index}][discount_percent]"
                        value="${item.discount_percent}"
                        oninput="orderItems.updateItem(${item.index}, 'discount_percent', this.value)"
                        class="w-20 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
                        step="0.01"
                        min="0"
                        max="100"
                    />
                </td>
                <td class="px-2 py-3">
                    <input
                        type="number"
                        name="items[${item.index}][tax_percent]"
                        value="${item.tax_percent}"
                        oninput="orderItems.updateItem(${item.index}, 'tax_percent', this.value)"
                        class="w-20 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
                        step="0.01"
                        min="0"
                    />
                </td>
                <td class="px-2 py-3 text-sm font-medium" id="total-${item.index}">
                    ${this.formatPrice(item.total)}
                </td>
                <td class="px-2 py-3 text-center">
                    <button
                        type="button"
                        class="text-red-600 hover:text-red-700"
                        onclick="orderItems.removeItem(${item.index})"
                    >
                        <span class="icon-delete text-xl"></span>
                    </button>
                </td>
            `;

            tbody.appendChild(row);
            
            // Add hidden name field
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
                
                // Update hidden name field
                const nameInput = document.getElementById('name-' + index);
                if (nameInput) {
                    nameInput.value = name;
                }
                
                // Update price input field
                const priceInput = selectElement.closest('tr').querySelector('input[name*="[price]"]');
                if (priceInput) {
                    priceInput.value = price;
                }
            }
        },

        updateItem(index, field, value) {
            const item = this.items.find(function(i) {
                return i.index === index;
            });
            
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
            
            // Update display
            const totalElement = document.getElementById('total-' + item.index);
            if (totalElement) {
                totalElement.textContent = this.formatPrice(item.total);
            }
        },

        removeItem(index) {
            // Remove from array
            const self = this;
            this.items = this.items.filter(function(i) {
                return i.index !== index;
            });
            
            // Remove from DOM
            const row = document.getElementById('item-row-' + index);
            if (row) {
                row.remove();
            }
            
            this.updateTotals();
        },

        updateTotals() {
            let subtotal = 0;
            let discount = 0;
            let tax = 0;

            this.items.forEach(function(item) {
                const itemSubtotal = item.qty_ordered * item.price;
                const itemDiscount = (itemSubtotal * item.discount_percent) / 100;
                const itemTax = ((itemSubtotal - itemDiscount) * item.tax_percent) / 100;

                subtotal += itemSubtotal;
                discount += itemDiscount;
                tax += itemTax;
            });

            const grandTotal = subtotal - discount + tax;

            // Update displays
            document.getElementById('subtotal-display').textContent = this.formatPrice(subtotal);
            document.getElementById('discount-display').textContent = '-' + this.formatPrice(discount);
            document.getElementById('tax-display').textContent = this.formatPrice(tax);
            document.getElementById('grand-total-display').textContent = this.formatPrice(grandTotal);
        },

        formatPrice(value) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: this.currencyCode,
            }).format(value || 0);
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            orderItems.init();
        });
    } else {
        orderItems.init();
    }
</script>
@endpush