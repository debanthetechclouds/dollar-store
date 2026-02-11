<x-admin::layouts>
    <x-slot:title>
        @lang('purchase::app.requisitions.edit-title')
    </x-slot>

    <x-admin::form
        :action="route('admin.purchase.requisitions.update', $requisition->id)"
        method="PUT"
        enctype="multipart/form-data"
    >
        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('purchase::app.requisitions.edit-title')
            </p>

            <div class="flex items-center gap-x-2.5">
                <a
                    href="{{ route('admin.purchase.requisitions.index') }}"
                    class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                >
                    @lang('admin::app.catalog.products.edit.back-btn')
                </a>

                <button
                    type="submit"
                    class="primary-button"
                >
                    @lang('admin::app.catalog.products.edit.save-btn')
                </button>
            </div>
        </div>

        <div class="mt-3.5 flex gap-2.5 max-xl:flex-wrap">
            <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                
                <!-- Requisition Information -->
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('Requisition Information')
                    </p>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('Requisition Name')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="text"
                            name="name"
                            rules="required"
                            :value="old('name', $requisition->name)"
                        />

                        <x-admin::form.control-group.error control-name="name" />
                    </x-admin::form.control-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('Type')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="type"
                                rules="required"
                                :value="old('type', $requisition->type)"
                            >
                                <option value="purchase">@lang('Purchase')</option>
                                <option value="service">@lang('Service')</option>
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="type" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('Reference')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="text"
                                name="reference"
                                :value="old('reference', $requisition->reference)"
                            />

                            <x-admin::form.control-group.error control-name="reference" />
                        </x-admin::form.control-group>
                    </div>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('Supplier')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="select"
                            name="supplier_id"
                            rules="required"
                            :value="old('supplier_id', $requisition->supplier_id)"
                        >
                            <option value="">@lang('Select Supplier')</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ $supplier->id == $requisition->supplier_id ? 'selected' : '' }}>
                                    {{ $supplier->name }} ({{ $supplier->code }})
                                </option>
                            @endforeach
                        </x-admin::form.control-group.control>

                        <x-admin::form.control-group.error control-name="supplier_id" />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('Currency')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="select"
                            name="currency_id"
                            rules="required"
                            :value="old('currency_id', $requisition->currency_id)"
                        >
                            @foreach ($currencies as $currency)
                                <option 
                                    value="{{ $currency->id }}"
                                    {{ $currency->id == $requisition->currency_id ? 'selected' : '' }}
                                >
                                    {{ $currency->code }} - {{ $currency->name }}
                                </option>
                            @endforeach
                        </x-admin::form.control-group.control>

                        <x-admin::form.control-group.error control-name="currency_id" />
                    </x-admin::form.control-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('Start Date')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="date"
                                name="starts_at"
                                :value="old('starts_at', $requisition->starts_at?->format('Y-m-d'))"
                            />

                            <x-admin::form.control-group.error control-name="starts_at" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('End Date')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="date"
                                name="ends_at"
                                :value="old('ends_at', $requisition->ends_at?->format('Y-m-d'))"
                            />

                            <x-admin::form.control-group.error control-name="ends_at" />
                        </x-admin::form.control-group>
                    </div>

                    <x-admin::form.control-group class="!mb-0">
                        <x-admin::form.control-group.label>
                            @lang('Description')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="textarea"
                            name="description"
                            :value="old('description', $requisition->description)"
                            rows="3"
                        />

                        <x-admin::form.control-group.error control-name="description" />
                    </x-admin::form.control-group>
                </div>

                <!-- Edit Items Section -->
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900" v-scope="requisitionItems()">
                    <div class="mb-4 flex items-center justify-between">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            @lang('Requisition Items')
                        </p>

                        <button
                            type="button"
                            class="secondary-button"
                            @click="addItem"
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
                                        @lang('Unit Price')
                                    </th>
                                    <th class="px-2 py-3 text-left text-sm font-medium text-gray-600 dark:text-gray-400">
                                        @lang('Total')
                                    </th>
                                    <th class="px-2 py-3 text-center text-sm font-medium text-gray-600 dark:text-gray-400">
                                        @lang('Action')
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(item, index) in items" :key="index">
                                    <tr class="border-b border-gray-200 dark:border-gray-800">
                                        <td class="px-2 py-3">
                                            <select
                                                :name="'items[' + index + '][product_id]'"
                                                class="w-full rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
                                                v-model="item.product_id"
                                                @change="updateProductInfo(index)"
                                                required
                                            >
                                                <option value="">@lang('Select Product')</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                        {{ $product->name }} ({{ $product->sku }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-2 py-3">
                                            <input
                                                type="number"
                                                :name="'items[' + index + '][qty]'"
                                                v-model="item.qty"
                                                @input="calculateItemTotal(index)"
                                                class="w-24 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
                                                step="0.01"
                                                min="0.01"
                                                required
                                            />
                                        </td>
                                        <td class="px-2 py-3">
                                            <input
                                                type="number"
                                                :name="'items[' + index + '][price_unit]'"
                                                v-model="item.price_unit"
                                                @input="calculateItemTotal(index)"
                                                class="w-28 rounded border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
                                                step="0.01"
                                                min="0"
                                                required
                                            />
                                        </td>
                                        <td class="px-2 py-3 text-sm font-medium">
                                            @{{ formatPrice(item.total) }}
                                        </td>
                                        <td class="px-2 py-3 text-center">
                                            <button
                                                type="button"
                                                class="text-red-600 hover:text-red-700"
                                                @click="removeItem(index)"
                                            >
                                                <i class="icon-delete text-xl"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <div class="w-64 space-y-2">
                            <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-semibold dark:border-gray-700">
                                <span>@lang('Total'):</span>
                                <span>@{{ formatPrice(requisitionTotal) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin::form>

    @pushOnce('scripts')
        <script type="text/x-template" id="requisition-items-template">
            <div>
                <slot></slot>
            </div>
        </script>

        <script type="module">
            app.component('requisition-items', {
                template: '#requisition-items-template',

                data() {
                    return {
                        items: @json($requisition->lines->map(function($line) {
                            return [
                                'product_id' => $line->product_id,
                                'qty' => $line->qty,
                                'price_unit' => $line->price_unit,
                                'total' => $line->qty * $line->price_unit,
                            ];
                        })),
                    }
                },

                computed: {
                    requisitionTotal() {
                        let total = 0;
                        this.items.forEach(item => {
                            total += parseFloat(item.qty || 0) * parseFloat(item.price_unit || 0);
                        });
                        return total;
                    }
                },

                methods: {
                    addItem() {
                        this.items.push({
                            product_id: '',
                            qty: 1,
                            price_unit: 0,
                            total: 0,
                        });
                    },

                    removeItem(index) {
                        this.items.splice(index, 1);
                    },

                    updateProductInfo(index) {
                        const select = event.target;
                        const selectedOption = select.options[select.selectedIndex];
                        const price = selectedOption.getAttribute('data-price');
                        
                        if (price) {
                            this.items[index].price_unit = parseFloat(price);
                            this.calculateItemTotal(index);
                        }
                    },

                    calculateItemTotal(index) {
                        const item = this.items[index];
                        item.total = parseFloat(item.qty || 0) * parseFloat(item.price_unit || 0);
                    },

                    formatPrice(value) {
                        return new Intl.NumberFormat('en-US', {
                            style: 'currency',
                            currency: '{{ core()->getBaseCurrency()->code }}',
                        }).format(value || 0);
                    },
                },
            });
        </script>
    @endPushOnce
</x-admin::layouts>