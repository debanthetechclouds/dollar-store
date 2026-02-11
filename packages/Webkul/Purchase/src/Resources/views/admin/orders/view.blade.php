{{-- resources/views/admin/purchase/orders/view.blade.php --}}

<x-admin::layouts>
    <x-slot:title>
        @lang('Purchase Order') #{{ $purchaseOrder->increment_id }}
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('Purchase Order') #{{ $purchaseOrder->increment_id }}
            </p>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                @lang('Order Date'): {{ $purchaseOrder->ordered_at->format('M d, Y H:i') }}
            </p>
        </div>

        <div class="flex items-center gap-x-2.5">
            <a
                href="{{ route('admin.purchase.orders.index') }}"
                class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
            >
                @lang('Back')
            </a>

            @if ($purchaseOrder->state === 'draft')
                <button
                    type="button"
                    class="primary-button"
                    onclick="confirmOrder({{ $purchaseOrder->id }})"
                >
                    @lang('Confirm Order')
                </button>
            @endif

            @if (bouncer()->hasPermission('purchase.orders.edit'))
                <a
                    href="{{ route('admin.purchase.orders.edit', $purchaseOrder->id) }}"
                    class="secondary-button"
                >
                    @lang('Edit')
                </a>
            @endif

            <button
                type="button"
                class="secondary-button"
                onclick="window.print()"
            >
                @lang('Print')
            </button>
        </div>
    </div>

    <div class="mt-3.5 flex gap-2.5 max-xl:flex-wrap">
        <!-- Left Section -->
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            
            <!-- Order Status -->
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            {{ $purchaseOrder->name }}
                        </p>
                        @if ($purchaseOrder->description)
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                {{ $purchaseOrder->description }}
                            </p>
                        @endif
                    </div>

                    <div>
                        @php
                            $statusColors = [
                                'draft' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200',
                                'sent' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                'confirmed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                'received' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
                                'canceled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$purchaseOrder->state] ?? $statusColors['draft'] }}">
                            {{ ucfirst($purchaseOrder->state) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">@lang('Priority')</p>
                        <p class="text-sm font-medium mt-1">{{ ucfirst($purchaseOrder->priority) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">@lang('Expected Delivery')</p>
                        <p class="text-sm font-medium mt-1">
                            {{ $purchaseOrder->expected_delivery_date ? $purchaseOrder->expected_delivery_date->format('M d, Y') : 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">@lang('Currency')</p>
                        <p class="text-sm font-medium mt-1">{{ $purchaseOrder->currency->code }}</p>
                    </div>
                </div>
            </div>

            <!-- Supplier Information -->
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <p class="mb-3 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('Supplier Information')
                </p>

                <div class="space-y-2">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">
                            {{ $purchaseOrder->supplier->name }}
                        </p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">
                            {{ $purchaseOrder->supplier->code }}
                        </p>
                    </div>

                    @if ($purchaseOrder->supplier->email)
                        <div class="flex items-center gap-2 text-sm">
                            <i class="icon-email text-gray-500"></i>
                            <span>{{ $purchaseOrder->supplier->email }}</span>
                        </div>
                    @endif

                    @if ($purchaseOrder->supplier->phone)
                        <div class="flex items-center gap-2 text-sm">
                            <i class="icon-phone text-gray-500"></i>
                            <span>{{ $purchaseOrder->supplier->phone }}</span>
                        </div>
                    @endif

                    @if ($purchaseOrder->supplier->address1)
                        <div class="flex items-start gap-2 text-sm">
                            <i class="icon-location text-gray-500 mt-0.5"></i>
                            <div>
                                <p>{{ $purchaseOrder->supplier->address1 }}</p>
                                @if ($purchaseOrder->supplier->address2)
                                    <p>{{ $purchaseOrder->supplier->address2 }}</p>
                                @endif
                                <p>
                                    {{ $purchaseOrder->supplier->city }}, 
                                    {{ $purchaseOrder->supplier->state }} 
                                    {{ $purchaseOrder->supplier->postcode }}
                                </p>
                                @if ($purchaseOrder->supplier->country)
                                    <p>{{ $purchaseOrder->supplier->country }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('Order Items')
                </p>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">
                                    @lang('Product')
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">
                                    @lang('Quantity')
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">
                                    @lang('Price')
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">
                                    @lang('Discount')
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">
                                    @lang('Tax')
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 dark:text-gray-400 uppercase">
                                    @lang('Total')
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($purchaseOrder->items as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div>
                                            <p class="text-sm font-medium text-gray-800 dark:text-white">
                                                {{ $item->name }}
                                            </p>
                                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                                SKU: {{ $item->sku }}
                                            </p>
                                            @if ($item->description)
                                                <p class="text-xs text-gray-500 mt-1">
                                                    {{ $item->description }}
                                                </p>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm">
                                        {{ number_format($item->qty_ordered, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm">
                                        {{ core()->formatPrice($item->price, $purchaseOrder->currency->code) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm">
                                        @if ($item->discount_amount > 0)
                                            {{ core()->formatPrice($item->discount_amount, $purchaseOrder->currency->code) }}
                                            <span class="text-xs text-gray-500">({{ $item->discount_percent }}%)</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm">
                                        @if ($item->tax_amount > 0)
                                            {{ core()->formatPrice($item->tax_amount, $purchaseOrder->currency->code) }}
                                            <span class="text-xs text-gray-500">({{ $item->tax_percent }}%)</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm font-medium">
                                        {{ core()->formatPrice($item->total, $purchaseOrder->currency->code) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-right text-sm font-medium">
                                    @lang('Subtotal'):
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-medium">
                                    {{ core()->formatPrice($purchaseOrder->sub_total, $purchaseOrder->currency->code) }}
                                </td>
                            </tr>
                            @if ($purchaseOrder->discount_amount > 0)
                                <tr>
                                    <td colspan="5" class="px-4 py-2 text-right text-sm font-medium text-red-600">
                                        @lang('Discount'):
                                    </td>
                                    <td class="px-4 py-2 text-right text-sm font-medium text-red-600">
                                        -{{ core()->formatPrice($purchaseOrder->discount_amount, $purchaseOrder->currency->code) }}
                                    </td>
                                </tr>
                            @endif
                            @if ($purchaseOrder->tax_amount > 0)
                                <tr>
                                    <td colspan="5" class="px-4 py-2 text-right text-sm font-medium">
                                        @lang('Tax'):
                                    </td>
                                    <td class="px-4 py-2 text-right text-sm font-medium">
                                        {{ core()->formatPrice($purchaseOrder->tax_amount, $purchaseOrder->currency->code) }}
                                    </td>
                                </tr>
                            @endif
                            <tr class="border-t-2 border-gray-300 dark:border-gray-600">
                                <td colspan="5" class="px-4 py-3 text-right text-base font-bold">
                                    @lang('Grand Total'):
                                </td>
                                <td class="px-4 py-3 text-right text-base font-bold">
                                    {{ core()->formatPrice($purchaseOrder->grand_total, $purchaseOrder->currency->code) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Terms & Conditions -->
            @if ($purchaseOrder->payment_terms || $purchaseOrder->delivery_terms || $purchaseOrder->terms_conditions)
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-3 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('Terms & Conditions')
                    </p>

                    <div class="space-y-2 text-sm">
                        @if ($purchaseOrder->payment_terms)
                            <div>
                                <span class="font-medium">@lang('Payment Terms'):</span>
                                <span class="text-gray-600 dark:text-gray-400">{{ $purchaseOrder->payment_terms }}</span>
                            </div>
                        @endif

                        @if ($purchaseOrder->delivery_terms)
                            <div>
                                <span class="font-medium">@lang('Delivery Terms'):</span>
                                <span class="text-gray-600 dark:text-gray-400">{{ $purchaseOrder->delivery_terms }}</span>
                            </div>
                        @endif

                        @if ($purchaseOrder->terms_conditions)
                            <div class="mt-2">
                                <p class="font-medium mb-1">@lang('Additional Terms'):</p>
                                <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">
                                    {{ $purchaseOrder->terms_conditions }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Section -->
        <div class="flex w-[360px] max-w-full flex-col gap-2">
            
            <!-- Order Actions -->
            @if ($purchaseOrder->state !== 'canceled')
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-3 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('Actions')
                    </p>

                    <div class="space-y-2">
                        @if ($purchaseOrder->state === 'draft')
                            <button
                                type="button"
                                class="w-full primary-button"
                                onclick="confirmOrder({{ $purchaseOrder->id }})"
                            >
                                @lang('Confirm Order')
                            </button>
                        @endif

                        <button
                            type="button"
                            class="w-full secondary-button"
                            onclick="window.print()"
                        >
                            @lang('Print Order')
                        </button>

                        @if ($purchaseOrder->state !== 'canceled' && $purchaseOrder->state !== 'received')
                            <button
                                type="button"
                                class="w-full transparent-button text-red-600 hover:bg-red-50 dark:hover:bg-red-900"
                                onclick="cancelOrder({{ $purchaseOrder->id }})"
                            >
                                @lang('Cancel Order')
                            </button>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Order Timeline -->
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <p class="mb-3 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('Order Timeline')
                </p>

                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-2 h-2 mt-1.5 rounded-full bg-blue-500"></div>
                        <div class="flex-1">
                            <p class="text-sm font-medium">@lang('Order Created')</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                {{ $purchaseOrder->created_at->format('M d, Y H:i') }}
                            </p>
                        </div>
                    </div>

                    @if ($purchaseOrder->approved_at)
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-2 h-2 mt-1.5 rounded-full bg-green-500"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium">@lang('Order Confirmed')</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    {{ $purchaseOrder->approved_at->format('M d, Y H:i') }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Comments -->
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <p class="mb-3 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('Comments')
                </p>

                <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                    @forelse ($purchaseOrder->comments as $comment)
                        <div class="p-3 bg-gray-50 dark:bg-gray-800 rounded">
                            <p class="text-sm">{{ $comment->comment }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                {{ $comment->creator->name }} - {{ $comment->created_at->format('M d, Y H:i') }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">
                            @lang('No comments yet')
                        </p>
                    @endforelse
                </div>

                <form action="{{ route('admin.purchase.orders.add_comment', $purchaseOrder->id) }}" method="POST">
                    @csrf
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.control
                            type="textarea"
                            name="comment"
                            :placeholder="trans('Add a comment...')"
                            rows="3"
                        />
                    </x-admin::form.control-group>

                    <button type="submit" class="w-full secondary-button mt-2">
                        @lang('Add Comment')
                    </button>
                </form>
            </div>
        </div>
    </div>

    @pushOnce('scripts')
        <script>
            function confirmOrder(orderId) {
                if (confirm('@lang("Are you sure you want to confirm this order?")')) {
                    fetch(`/admin/purchase/orders/${orderId}/confirm`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        location.reload();
                    })
                    .catch(error => {
                        alert('@lang("An error occurred")');
                    });
                }
            }

            function cancelOrder(orderId) {
                if (confirm('@lang("Are you sure you want to cancel this order?")')) {
                    fetch(`/admin/purchase/orders/${orderId}/cancel`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        location.reload();
                    })
                    .catch(error => {
                        alert('@lang("An error occurred")');
                    });
                }
            }
        </script>
    @endPushOnce
</x-admin::layouts>