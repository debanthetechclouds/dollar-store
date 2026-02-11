<x-admin::layouts>
    <x-slot:title>
        @lang('purchase::app.orders.index-title')
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('purchase::app.orders.index-title')
        </p>

        <div class="flex items-center gap-x-2.5">
            <a
            @if (bouncer()->hasPermission('purchase.orders.create'))
                
                    href="{{ route('admin.purchase.orders.create') }}"
                    class="primary-button"
                >
                    @lang('purchase::app.orders.create-title')
                </a>
            @endif
        </div>
    </div>

    <x-admin::datagrid :src="route('admin.purchase.orders.index')" />
</x-admin::layouts>