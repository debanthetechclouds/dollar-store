<x-admin::layouts>
    <x-slot:title>
        @lang('purchase::app.orders.create-title')
    </x-slot>

    <x-admin::form
        :action="route('admin.purchase.orders.store')"
        enctype="multipart/form-data"
    >
        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('purchase::app.orders.create-title')
            </p>

            <div class="flex items-center gap-x-2.5">
                <a
                    href="{{ route('admin.purchase.orders.index') }}"
                    class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                >
                    @lang('Back')
                </a>

                <button
                    type="submit"
                    class="primary-button"
                >
                    @lang('purchase::app.orders.create-purchase-btn')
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
                            :value="old('name')"
                            :placeholder="trans('Enter order name')"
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

                    <div class="grid grid-cols-2 gap-4">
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

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('Priority')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="priority"
                                :value="old('priority', 'normal')"
                            >
                                <option value="low">@lang('Low')</option>
                                <option value="normal" selected>@lang('Normal')</option>
                                <option value="high">@lang('High')</option>
                                <option value="urgent">@lang('Urgent')</option>
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="priority" />
                        </x-admin::form.control-group>
                    </div>

                  {{--  <div class="grid grid-cols-2 gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('Order Date')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="datetime-local"
                                name="ordered_at"
                                rules="required"
                                :value="old('ordered_at', now()->format('Y-m-d\TH:i'))"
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
                                :value="old('expected_delivery_date')"
                            />

                            <x-admin::form.control-group.error control-name="expected_delivery_date" />
                        </x-admin::form.control-group>
                    </div>



--}}




                    <div class="grid grid-cols-2 gap-4">
    <x-admin::form.control-group>
        <x-admin::form.control-group.label class="required">
            @lang('Order Date')
        </x-admin::form.control-group.label>

        <x-admin::form.control-group.control
            type="date"
            name="ordered_at"
            rules="required"
            :value="old('ordered_at', now()->format('Y-m-d'))"
            :label="trans('Order Date')"
            :placeholder="trans('Order Date')"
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
            :value="old('expected_delivery_date')"
            :label="trans('Expected Delivery Date')"
            :placeholder="trans('Expected Delivery Date')"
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
                            :value="old('description')"
                            rows="3"
                        />

                        <x-admin::form.control-group.error control-name="description" />
                    </x-admin::form.control-group>
                </div>

                <!-- Order Items -->
                @include('purchase::admin.orders.items')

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
                            :value="old('payment_terms')"
                            :placeholder="trans('e.g., Net 30 days')"
                        />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label>
                            @lang('Delivery Terms')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="text"
                            name="delivery_terms"
                            :value="old('delivery_terms')"
                            :placeholder="trans('e.g., FOB, CIF')"
                        />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group class="!mb-0">
                        <x-admin::form.control-group.label>
                            @lang('Terms & Conditions')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="textarea"
                            name="terms_conditions"
                            :value="old('terms_conditions')"
                            rows="4"
                        />
                    </x-admin::form.control-group>
                </div>
            </div>
        </div>
    </x-admin::form>
</x-admin::layouts>