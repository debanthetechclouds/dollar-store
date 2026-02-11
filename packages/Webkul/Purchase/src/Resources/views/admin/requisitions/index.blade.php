<x-admin::layouts>
    <x-slot:title>
        @lang('purchase::app.requisitions.index-title')
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('purchase::app.requisitions.index-title')
        </p>

        <div class="flex items-center gap-x-2.5">
            @if (bouncer()->hasPermission('purchase.requisitions.create'))
                <a
                    href="{{ route('admin.purchase.requisitions.create') }}"
                    class="primary-button"
                >
                    @lang('purchase::app.requisitions.create-title')
                </a>
            @endif
        </div>
    </div>

    <x-admin::datagrid :src="route('admin.purchase.requisitions.index')" />
</x-admin::layouts>