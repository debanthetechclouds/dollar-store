<x-admin::layouts>
    <x-slot:title>
        @lang('purchase::app.requisitions.create-title')
    </x-slot>

    <x-admin::form
        :action="route('admin.purchase.requisitions.store')"
        enctype="multipart/form-data"
    >
        <!-- Header -->
        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('purchase::app.requisitions.create-title')
            </p>

            <div class="flex items-center gap-x-2.5">
                <a
                    href="{{ route('admin.purchase.requisitions.index') }}"
                    class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                >
                    @lang('Back')
                </a>

                <button
                    type="submit"
                    class="primary-button"
                >
                    @lang('Requisition Save')
                </button>
            </div>
        </div>

        <!-- Body -->
        <div class="mt-3.5 flex gap-2.5 max-xl:flex-wrap">
            <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">

                <!-- Requisition Information -->
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('Requisition Information')
                    </p>

                    <!-- Requisition Name -->
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('Requisition Name')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="text"
                            name="name"
                            rules="required"
                            :value="old('name')"
                            :placeholder="trans('Enter requisition name')"
                        />

                        <x-admin::form.control-group.error control-name="name" />
                    </x-admin::form.control-group>

                    <!-- Type & Reference -->
                    <div class="grid grid-cols-2 gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('Type')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="type"
                                rules="required"
                                :value="old('type', 'purchase')"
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
                                :value="old('reference')"
                                :placeholder="trans('Enter reference')"
                            />

                            <x-admin::form.control-group.error control-name="reference" />
                        </x-admin::form.control-group>
                    </div>

                    <!-- Supplier -->
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('Supplier')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="select"
                            name="supplier_id"
                            rules="required"
                            :value="old('supplier_id')"
                        >
                            <option value="">@lang('Select Supplier')</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">
                                    {{ $supplier->name }} ({{ $supplier->code }})
                                </option>
                            @endforeach
                        </x-admin::form.control-group.control>

                        <x-admin::form.control-group.error control-name="supplier_id" />
                    </x-admin::form.control-group>

                    <!-- Currency -->
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('Currency')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="select"
                            name="currency_id"
                            rules="required"
                            :value="old('currency_id', core()->getBaseCurrency()->id)"
                        >
                            @foreach ($currencies as $currency)
                                <option 
                                    value="{{ $currency->id }}"
                                    @if ($currency->id == core()->getBaseCurrency()->id) selected @endif
                                >
                                    {{ $currency->code }} - {{ $currency->name }}
                                </option>
                            @endforeach
                        </x-admin::form.control-group.control>

                        <x-admin::form.control-group.error control-name="currency_id" />
                    </x-admin::form.control-group>

                    <!-- Start & End Dates -->
                    <div class="grid grid-cols-2 gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('Start Date')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="date"
                                name="starts_at"
                                :value="old('starts_at')"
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
                                :value="old('ends_at')"
                            />

                            <x-admin::form.control-group.error control-name="ends_at" />
                        </x-admin::form.control-group>
                    </div>

                    <!-- Description -->
                    <x-admin::form.control-group class="!mb-0">
                        <x-admin::form.control-group.label>
                            @lang('Description')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="textarea"
                            name="description"
                            :value="old('description')"
                            rows="3"
                        />

                        <x-admin::form.control-group.error control-name="description" />
                    </x-admin::form.control-group>
                </div>

                <!-- Requisition Items -->
                @include('purchase::admin.requisitions.items')
            </div>
        </div>
    </x-admin::form>
</x-admin::layouts>
