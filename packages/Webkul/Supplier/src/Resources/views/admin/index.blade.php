<x-admin::layouts>
    <x-slot:title>
        @lang('Suppliers')
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('Suppliers')
        </p>

        <div class="flex items-center gap-x-2.5">
            @if (bouncer()->hasPermission('purchase.suppliers.create'))
                <a
                    href="{{ route('admin.suppliers.create') }}"
                    class="primary-button"
                >
                    @lang('Add Supplier')
                </a>
            @endif
        </div>
    </div>

    <x-admin::datagrid :src="route('admin.suppliers.index')" />
</x-admin::layouts>