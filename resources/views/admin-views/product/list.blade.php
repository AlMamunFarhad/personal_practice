@extends('layouts.back-end.app')

@section('title', translate('product_List'))

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-300">
                    <img src="{{ asset('assets/back-end/img/inhouse-product-list.png') }}" width="22" alt="">
                </span>
                <div>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ translate('product') }}</p>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                        @if($type == 'in_house')
                            {{ translate('in_House_Product_List') }}
                        @elseif($type == 'seller')
                            {{ translate('vendor_Product_List') }}
                        @endif
                    </h1>
                </div>
            </div>

            @if($type == 'in_house')
                <a href="{{ route('admin.products.add') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                        <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    {{ translate('add_new_product') }}
                </a>
            @endif
        </div>

        <section class="mb-6 overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
            <form action="{{ url()->current() }}" method="GET" class="p-5 sm:p-7">
                <input type="hidden" value="{{ request('status') }}" name="status">
                <h2 class="mb-5 text-lg font-semibold text-slate-900 dark:text-slate-100">{{ translate('filter_Products') }}</h2>
                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                    @if (request('type') == 'seller')
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="store">{{ translate('store') }}</label>
                            <select id="store" name="seller_id" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm capitalize text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100">
                                <option value="" selected>{{ translate('all_store') }}</option>
                                @foreach ($sellers as $seller)
                                    <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                                        {{ $seller->shop->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="brand_id">{{ translate('brand') }}</label>
                        <select id="brand_id" name="brand_id" class="js-select2-custom w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm capitalize text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100">
                            <option value="" selected>{{ translate('all_brand') }}</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->default_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="category_id">{{ translate('category') }}</label>
                        <select id="category_id" class="js-select2-custom action-get-request-onchange w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100"
                                name="category_id"
                                data-url-prefix="{{ url('/admin/products/get-categories?parent_id=') }}"
                                data-element-id="sub-category-select"
                                data-element-type="select">
                            <option value="{{ old('category_id') }}" selected disabled>{{ translate('select_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category['id'] }}" {{ request('category_id') == $category['id'] ? 'selected' : '' }}>
                                    {{ $category['defaultName'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="sub-category-select">{{ translate('sub_Category') }}</label>
                        <select class="js-select2-custom action-get-request-onchange w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100"
                                name="sub_category_id"
                                id="sub-category-select"
                                data-url-prefix="{{ url('/admin/products/get-categories?parent_id=') }}"
                                data-element-id="sub-sub-category-select"
                                data-element-type="select">
                            <option value="{{ request('sub_category_id') != null ? request('sub_category_id') : null }}"
                                    selected {{ request('sub_category_id') != null ? '' : 'disabled' }}>
                                {{ request('sub_category_id') != null ? $subCategory['defaultName'] : translate('select_Sub_Category') }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="sub-sub-category-select">{{ translate('sub_Sub_Category') }}</label>
                        <select class="js-select2-custom w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100"
                                name="sub_sub_category_id"
                                id="sub-sub-category-select">
                            <option value="{{ request('sub_sub_category_id') != null ? request('sub_sub_category_id') : null }}"
                                    selected {{ request('sub_sub_category_id') != null ? '' : 'disabled' }}>
                                {{ request('sub_sub_category_id') != null ? $subSubCategory['defaultName'] : translate('select_Sub_Sub_Category') }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap justify-end gap-3">
                    <a href="{{ route('admin.products.list', ['type' => request('type')]) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800">
                        {{ translate('reset') }}
                    </a>
                    <button type="submit" class="action-get-element-type inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                        {{ translate('show_data') }}
                    </button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
            <div class="flex flex-col gap-5 border-b border-slate-100 bg-slate-50/70 px-5 py-5 dark:border-slate-700/70 dark:bg-slate-900/40 sm:px-7 lg:flex-row lg:items-center lg:justify-between">
                <h2 class="flex items-center gap-2 text-lg font-semibold text-slate-900 dark:text-slate-100">
                    {{ translate('product_List') }}
                    <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                        {{ $products->total() }}
                    </span>
                </h2>

                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center lg:justify-end">
                    <form action="{{ url()->current() }}" method="GET" class="flex min-w-0 gap-2 sm:min-w-[280px]">
                        <input type="hidden" value="{{ request('status') }}" name="status">
                        <label for="datatableSearch_" class="sr-only">{{ translate('search_Product_Name') }}</label>
                        <input id="datatableSearch_" type="search" name="searchValue"
                               class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-blue-400 dark:focus:ring-blue-400/10"
                               placeholder="{{ translate('search_Product_Name') }}"
                               aria-label="{{ translate('search_Product_Name') }}"
                               value="{{ request('searchValue') }}">
                        <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                            {{ translate('search') }}
                        </button>
                    </form>

                    <details class="relative">
                        <summary class="flex cursor-pointer list-none items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800">
                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            {{ translate('export') }}
                        </summary>
                        <ul class="absolute end-0 z-20 mt-2 min-w-40 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg dark:border-slate-700 dark:bg-[#121d30]">
                            <li>
                                <a class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800"
                                   href="{{ route('admin.products.export-excel',['type'=>request('type')]) }}?brand_id={{request('brand_id') }}&searchValue={{ request('searchValue') }}&category_id={{request('category_id') }}&sub_category_id={{request('sub_category_id') }}&sub_sub_category_id={{request('sub_sub_category_id') }}&seller_id={{request('seller_id') }}&status={{request('status') }}">
                                    <img width="14" src="{{ asset('assets/back-end/img/excel.png') }}" alt="">
                                    {{ translate('excel') }}
                                </a>
                            </li>
                        </ul>
                    </details>

                    @if($type == 'in_house')
                        <a href="{{ route('admin.products.stock-limit-list',['in_house']) }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-sky-50 px-4 py-2.5 text-sm font-semibold text-sky-700 transition hover:bg-sky-100 dark:border-sky-900/70 dark:bg-sky-500/10 dark:text-sky-300">
                            {{ translate('limited_Stocks') }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="datatable"
                       style="text-align: {{ Session::get('direction') === 'rtl' ? 'right' : 'left' }};"
                       class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-700/70">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-900/40 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('SL') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('product Name') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-end">{{ translate('product Type') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-end">{{ translate('selling_price') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-center">{{ translate('show_as_featured') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-center">{{ translate('active_status') }}</th>
                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-center">{{ translate('action') }}</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 dark:divide-slate-700/70 dark:text-slate-300">
                    @forelse($products as $key => $product)
                        @php($productName = str_replace("'",'`',$product['name']))
                        <tr class="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500 dark:text-slate-400">
                                {{ $products->firstItem()+$key }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <a href="{{ route('admin.products.view',[$product['id']]) }}" class="flex items-center gap-3 font-medium text-slate-900 transition hover:text-blue-700 dark:text-slate-100 dark:hover:text-blue-300">
                                    <img src="{{ getValidImage(path: 'storage/app/public/product/thumbnail/'.$product['thumbnail'], type: 'backend-product') }}"
                                         class="size-12 rounded-xl border border-slate-200 bg-white object-cover dark:border-slate-700 dark:bg-slate-900/40" alt="">
                                    <span>{{ Str::limit($product['name'], 20) }}</span>
                                </a>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-end">
                                {{ translate(str_replace('_',' ',$product['product_type'])) }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-end font-semibold text-slate-900 dark:text-slate-100">
                                {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $product['unit_price']), currencyCode: getCurrencyCode()) }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <form action="{{ route('admin.products.featured-status') }}" method="post" id="product-featured{{ $product['id'] }}-form">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product['id'] }}">
                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input type="checkbox" class="switcher_input swal-status-toggle peer sr-only"
                                               name="status"
                                               id="product-featured{{ $product['id'] }}" value="1"
                                               {{ $product['featured'] == 1 ? 'checked' : '' }}
                                               data-current-status="{{ $product['featured'] ? '1' : '0' }}"
                                               data-on-title="{{ translate('Want_to_Add').' '.$productName.' '.translate('to_the_featured_section') }}"
                                               data-off-title="{{ translate('Want_to_Remove').' '.$productName.' '.translate('to_the_featured_section') }}"
                                               data-on-message="{{ translate('if_enabled_this_product_will_be_shown_in_the_featured_product_on_the_website_and_customer_app') }}"
                                               data-off-message="{{ translate('if_disabled_this_product_will_be_removed_from_the_featured_product_section_of_the_website_and_customer_app') }}"
                                               data-confirm-button="{{ translate('confirm') }}"
                                               data-cancel-button="{{ translate('cancel') }}"
                                               data-error-title="{{ translate('error') }}"
                                               data-error-message="{{ translate('something_went_wrong') }}"
                                               data-success-message="{{ translate('featured_status_updated_successfully') }}">
                                        <span class="switcher_control relative h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-blue-600 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/20 after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5 dark:bg-slate-600 dark:peer-checked:bg-blue-500"></span>
                                    </label>
                                </form>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <form action="{{ route('admin.products.status-update') }}" method="post"
                                      id="product-status{{ $product['id'] }}-form">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product['id'] }}">
                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input type="checkbox" class="switcher_input swal-status-toggle peer sr-only"
                                               name="status"
                                               id="product-status{{ $product['id'] }}" value="1"
                                               {{ $product['status'] == 1 ? 'checked' : '' }}
                                               data-current-status="{{ $product['status'] ? '1' : '0' }}"
                                               data-on-title="{{ translate('Want_to_Turn_ON').' '.$productName.' '.translate('status') }}"
                                               data-off-title="{{ translate('Want_to_Turn_OFF').' '.$productName.' '.translate('status') }}"
                                               data-on-message="{{ translate('if_enabled_this_product_will_be_available_on_the_website_and_customer_app') }}"
                                               data-off-message="{{ translate('if_disabled_this_product_will_be_hidden_from_the_website_and_customer_app') }}"
                                               data-confirm-button="{{ translate('confirm') }}"
                                               data-cancel-button="{{ translate('cancel') }}"
                                               data-error-title="{{ translate('error') }}"
                                               data-error-message="{{ translate('something_went_wrong') }}"
                                               data-success-message="{{ translate('status_updated_successfully') }}">
                                        <span class="switcher_control relative h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-blue-600 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/20 after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5 dark:bg-slate-600 dark:peer-checked:bg-blue-500"></span>
                                    </label>
                                </form>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a class="inline-flex size-9 items-center justify-center rounded-lg border border-sky-200 text-sky-700 transition hover:bg-sky-50 focus:outline-none focus:ring-4 focus:ring-sky-500/10 dark:border-sky-900/70 dark:text-sky-300 dark:hover:bg-sky-500/10"
                                       title="{{ translate('landing_page') }}" aria-label="{{ translate('landing_page') }}"
                                       href="{{ isset($product->slug) ? route('landing.show', $product->slug) : '#' }}" target="_blank">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/>
                                            <path d="M3 12h18M12 3c2.2 2.5 3.3 5.5 3.3 9S14.2 18.5 12 21c-2.2-2.5-3.3-5.5-3.3-9S9.8 5.5 12 3Z" stroke="currentColor" stroke-width="1.7"/>
                                        </svg>
                                    </a>
                                    <a class="inline-flex size-9 items-center justify-center rounded-lg border border-sky-200 text-sky-700 transition hover:bg-sky-50 focus:outline-none focus:ring-4 focus:ring-sky-500/10 dark:border-sky-900/70 dark:text-sky-300 dark:hover:bg-sky-500/10"
                                       title="{{ translate('barcode') }}" aria-label="{{ translate('barcode') }}"
                                       href="{{ route('admin.products.barcode', [$product['id']]) }}">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                            <path d="M4 5v14m3-14v14m3-14v14m4-14v14m3-14v14m3-14v14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        </svg>
                                    </a>
                                    <a class="inline-flex size-9 items-center justify-center rounded-lg border border-sky-200 text-sky-700 transition hover:bg-sky-50 focus:outline-none focus:ring-4 focus:ring-sky-500/10 dark:border-sky-900/70 dark:text-sky-300 dark:hover:bg-sky-500/10"
                                       title="{{ translate('view') }}" aria-label="{{ translate('view') }}"
                                       href="{{ route('admin.products.view',[$product['id']]) }}">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                            <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.7"/>
                                            <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/>
                                        </svg>
                                    </a>
                                    <a class="inline-flex size-9 items-center justify-center rounded-lg border border-blue-200 text-blue-700 transition hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-blue-900/70 dark:text-blue-300 dark:hover:bg-blue-500/10"
                                       title="{{ translate('edit') }}" aria-label="{{ translate('edit') }}"
                                       href="{{ route('admin.products.update',[$product['id']]) }}">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                            <path d="m14 5 5 5M4 20l4.4-.9L19 8.5a2.1 2.1 0 0 0-3-3L5.4 16.1 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                    <button type="button"
                                            class="delete-data inline-flex size-9 items-center justify-center rounded-lg border border-rose-200 text-rose-600 transition hover:bg-rose-50 focus:outline-none focus:ring-4 focus:ring-rose-500/10 dark:border-rose-900/70 dark:text-rose-300 dark:hover:bg-rose-500/10"
                                            title="{{ translate('delete') }}" aria-label="{{ translate('delete') }}"
                                            data-id="product-{{ $product['id'] }}">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                            <path d="M4 7h16m-10 4v6m4-6v6M5.5 7l1 14h11l1-14M9 7V4h6v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                                {{-- <form action="{{ route('admin.products.delete',[$product['id']]) }}"
                                      method="post" id="product-{{ $product['id'] }}">
                                    @csrf @method('delete')
                                </form> --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <img class="mx-auto mb-3 w-40"
                                     src="{{ asset('assets/back-end/svg/illustrations/sorry.svg') }}"
                                     alt="{{ translate('image_description') }}">
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ translate('no_data_to_show') }}</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end border-t border-slate-100 px-5 py-4 dark:border-slate-700/70 sm:px-7">
                {{ $products->links() }}
            </div>
        </section>
    </div>

    <span id="message-select-word" data-text="{{ translate('select') }}"></span>
@endsection
