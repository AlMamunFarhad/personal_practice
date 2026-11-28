@extends('layouts.back-end.app')

@section('title', translate('brand_List'))

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-300">
                    <img src="{{ asset('assets/back-end/img/brand.png') }}" width="22" alt="">
                </span>
                <div>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ translate('brand') }}</p>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                        {{ translate('brand_List') }}
                    </h1>
                </div>
            </div>
            <a
                href="{{ route('admin.brand.add-new') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
            >
                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                    <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                {{ translate('add_new') }}
            </a>
        </div>

        <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
            <div class="flex flex-col gap-5 border-b border-slate-100 bg-slate-50/70 px-5 py-5 dark:border-slate-700/70 dark:bg-slate-900/40 sm:px-7 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="flex items-center gap-2 text-lg font-semibold text-slate-900 dark:text-slate-100">
                        {{ translate('brand_List') }}
                        <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                            {{ $brands->total() }}
                        </span>
                    </h2>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center lg:justify-end">
                    <form action="{{ url()->current() }}" method="GET" class="flex min-w-0 flex-1 gap-2 sm:min-w-[280px]">
                        <label for="brand-search" class="sr-only">{{ translate('search_by_name') }}</label>
                        <input
                            id="brand-search"
                            type="search"
                            name="searchValue"
                            class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-blue-400 dark:focus:ring-blue-400/10"
                            placeholder="{{ translate('search_by_name') }}"
                            aria-label="{{ translate('search_by_name') }}"
                            value="{{ request('searchValue') }}"
                            required
                        >
                        <button
                            type="submit"
                            class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                        >
                            {{ translate('search') }}
                        </button>
                    </form>

                    <details class="relative">
                        <summary class="flex cursor-pointer list-none items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800">
                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            {{ translate('export') }}
                            <svg viewBox="0 0 24 24" fill="none" class="size-3.5" aria-hidden="true">
                                <path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </summary>
                        <ul class="absolute right-0 z-20 mt-2 min-w-40 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg dark:border-slate-700 dark:bg-[#121d30]">
                            <li>
                                <a
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800"
                                    href="{{ route('admin.brand.export', ['searchValue' => request('searchValue')]) }}"
                                >
                                    <img width="14" src="{{ asset('assets/back-end/img/excel.png') }}" alt="">
                                    {{ translate('excel') }}
                                </a>
                            </li>
                        </ul>

                    </details>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table
                    id="datatable"
                    style="text-align: {{ Session::get('direction') === 'rtl' ? 'right' : 'left' }};"
                    class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-700"
                >
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-900/40 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('SL') }}</th>
                            <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('brand_Logo') }}</th>
                            <th scope="col" class="whitespace-nowrap px-5 py-4">{{ translate('name') }}</th>
                            <th scope="col" class="whitespace-nowrap px-5 py-4 text-center">{{ translate('total_Product') }}</th>
                            <th scope="col" class="whitespace-nowrap px-5 py-4 text-center">{{ translate('total_Order') }}</th>
                            <th scope="col" class="whitespace-nowrap px-5 py-4 text-center">{{ translate('status') }}</th>
                            <th scope="col" class="whitespace-nowrap px-5 py-4 text-center">{{ translate('action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 dark:divide-slate-700/70 dark:text-slate-300">
                        @forelse ($brands as $key => $brand)
                            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="whitespace-nowrap px-5 py-4 text-slate-500 dark:text-slate-400">
                                    {{ $brands->firstItem() + $key }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <img
                                        class="size-12 rounded-xl border border-slate-200 bg-white object-contain p-1 dark:border-slate-700 dark:bg-slate-900/40"
                                        alt="{{ $brand['defaultname'] }}"
                                        src="{{ getValidImage(path: 'storage/app/public/brand/'.$brand['image'], type: 'backend-brand') }}"
                                    >
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-900 dark:text-slate-100">
                                    {{ $brand['defaultname'] }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-center">{{ $brand['brand_all_products_count'] }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-center">{{ $brand['brandAllProducts']->sum('order_details_count') }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <form
                                        action="{{ route('admin.brand.status-update') }}"
                                        method="post"
                                        id="brand-status{{ $brand['id'] }}-form"
                                    >
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $brand['id'] }}">
                                        <label class="relative mx-auto inline-flex cursor-pointer items-center">
                                            <input
                                                type="checkbox"
                                                class="switcher_input swal-status-toggle peer sr-only"
                                                name="status"
                                                id="brand-status{{ $brand['id'] }}"
                                                value="1"
                                                {{ $brand['status'] == 1 ? 'checked' : '' }}
                                                {{-- data-modal-id="toggle-status-modal"
                                                data-toggle-id="brand-status{{ $brand['id'] }}"
                                                data-on-image="brand-status-on.png"
                                                data-off-image="brand-status-off.png"
                                                data-on-title="{{ translate('Want_to_Turn_ON').' '.$brand['defaultname'].' '.translate('status') }}"
                                                data-off-title="{{ translate('Want_to_Turn_OFF').' '.$brand['defaultname'].' '.translate('status') }}"
                                                data-on-message="<p>{{ translate('if_enabled_this_brand_will_be_available_on_the_website_and_customer_app') }}</p>"
                                                data-off-message="<p>{{ translate('if_disabled_this_brand_will_be_hidden_from_the_website_and_customer_app') }}</p>" --}}
                                                data-on-message="{{ translate('if_enabled_this_brand_will_be_available_on_the_website_and_customer_app') }}"
                                                data-off-message="{{ translate('if_disabled_this_brand_will_be_hidden_from_the_website_and_customer_app') }}"
                                                data-current-status="{{ $brand['is_active'] ? '1' : '0' }}"
                                                data-on-title="{{ translate('want_to_unblock') }}"
                                                data-off-title="{{ translate('want_to_block')}}"
                                                data-confirm-button="{{ translate('confirm') }}"
                                                data-cancel-button="{{ translate('cancel') }}"
                                                data-error-title="{{ translate('error') }}"
                                                data-error-message="{{ translate('something_went_wrong') }}"
                                            >
                                            <span class="switcher_control relative h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-blue-600 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/20 after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5 dark:bg-slate-600 dark:peer-checked:bg-blue-500"></span>
                                        </label>
                                    </form>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a
                                            href="{{ route('admin.brand.update', [$brand['id']]) }}"
                                            class="inline-flex size-9 items-center justify-center rounded-lg border border-blue-200 text-blue-700 transition hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-blue-900/70 dark:text-blue-300 dark:hover:bg-blue-500/10"
                                            title="{{ translate('edit') }}"
                                            aria-label="{{ translate('edit') }}"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                                <path d="m14 5 5 5M4 20l4.4-.9L19 8.5a2.1 2.1 0 0 0-3-3L5.4 16.1 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                        <button
                                            type="button"
                                            class="swal-ajax-delete inline-flex size-9 items-center justify-center rounded-lg border border-rose-200 text-rose-600 transition hover:bg-rose-50 focus:outline-none focus:ring-4 focus:ring-rose-500/10 dark:border-rose-900/70 dark:text-rose-300 dark:hover:bg-rose-500/10"
                                            title="{{ translate('delete') }}"
                                            aria-label="{{ translate('delete') }}"
                                                data-swal-title="{{ translate('Are_you_sure_to_delete_this') }}?"
                                                data-swal-confirm="{{ translate('yes') }}"
                                                data-swal-cancel="{{ translate('cancel') }}"
                                                title="{{ translate('delete') }}"
                                                aria-label="{{ translate('delete') }}"
                                                data-id="{{ $brand->id }}"
                                                data-url="{{ route('admin.brand.delete') }}"
                                                data-method="POST"

                                            id="{{ $brand['id'] }}"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                                <path d="M4 7h16m-10 4v6m4-6v6M5.5 7l1 14h11l1-14M9 7V4h6v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <img
                                        class="mx-auto mb-3 w-40"
                                        src="{{ asset('assets/back-end/svg/illustrations/sorry.svg') }}"
                                        alt=""
                                    >
                                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ translate('no_data_to_show') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end border-t border-slate-100 px-5 py-4 dark:border-slate-700/70 sm:px-7">
                {{ $brands->links() }}
            </div>
        </section>
    </div>

@endsection

@push('script')
    <script src="{{ asset('assets/back-end/js/products-management.js') }}"></script>
@endpush
