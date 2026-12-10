@extends('layouts.back-end.app')

@section('title', translate('order_List'))

@section('content')
    <div class="order-admin-page mx-auto w-full max-w-[1600px] space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300">
                    <svg viewBox="0 0 24 24" fill="none" class="size-6" aria-hidden="true">
                        <path d="M5 7.5h14l1 12H4l1-12Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                        <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-[0.16em] text-blue-600 dark:text-blue-300">
                        {{ translate('orders') }}
                    </p>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
                        @if ($status == 'processing')
                            {{ translate('packaging') }}
                        @elseif ($status == 'failed')
                            {{ translate('failed_to_Deliver') }}
                        @elseif ($status == 'all')
                            {{ translate('all') }}
                        @else
                            {{ translate(str_replace('_', ' ', $status)) }}
                        @endif
                        {{ translate('orders') }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ translate('order_List') }}</p>
                </div>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm dark:border-slate-700 dark:bg-[#121d30]">
                <span class="size-2 rounded-full bg-blue-500"></span>
                <span class="font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $orders->total() }}</span>
                <span class="text-slate-500 dark:text-slate-400">{{ translate('orders') }}</span>
            </div>
        </header>

        <section class="overflow-visible rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
            <div class="flex items-start gap-3 border-b border-slate-100 px-5 py-5 dark:border-slate-700/70 sm:px-6">
                <span class="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true">
                        <path d="M4 7h16M7 12h10m-7 5h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100">{{ translate('filter_order') }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ translate('filter_order') }}</p>
                </div>
            </div>

            <form action="{{ route('admin.orders.list', ['status' => request('status')]) }}" id="form-data" method="GET" class="p-5 sm:p-6">
                @if (request('delivery_man_id'))
                    <input type="hidden" name="delivery_man_id" value="{{ request('delivery_man_id') }}">
                @endif

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
                    <div class="min-w-0">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="filter">{{ translate('order_type') }}</label>
                        <select name="filter" id="filter" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:focus:border-blue-400">
                            <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>{{ translate('all') }}</option>
                            <option value="admin" {{ $filter == 'admin' ? 'selected' : '' }}>{{ translate('in_House_Order') }}</option>
                            <option value="seller" {{ $filter == 'seller' ? 'selected' : '' }}>{{ translate('vendor_Order') }}</option>
                            @if (($status == 'all' || $status == 'delivered') && !request()->has('delivery_man_id'))
                                <option value="POS" {{ $filter == 'POS' ? 'selected' : '' }}>{{ translate('POS_Order') }}</option>
                            @endif
                        </select>
                    </div>

                    <div class="min-w-0" id="seller_id_area" style="{{ $filter && $filter == 'admin' ? 'display: none;' : '' }}">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="seller_id">{{ translate('store') }}</label>
                        <select name="seller_id" id="seller_id" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:focus:border-blue-400">
                            <option value="all">{{ translate('all_shop') }}</option>
                            <option value="0" id="seller_id_inhouse" {{ request('seller_id') == 0 ? 'selected' : '' }}>{{ translate('inhouse') }}</option>
                            @foreach ($sellers as $seller)
                                @isset($seller->shop)
                                    <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                                        {{ $seller->shop->name }}
                                    </option>
                                @endisset
                            @endforeach
                        </select>
                    </div>

                    <div class="min-w-0">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="customer_id_value">{{ translate('customer') }}</label>
                        <input type="hidden" id="customer_id" name="customer_id" value="{{ request('customer_id') ?: 'all' }}">
                        <select
                            id="customer_id_value"
                            data-placeholder="@if ($customer == 'all'){{ translate('all_customer') }}@else{{ $customer->name ?? $customer->f_name . ' ' . $customer->l_name . ' (' . $customer->phone . ')' }}@endif"
                            class="js-data-example-ajax form-ellipsis w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100"
                        >
                            <option value="all">{{ translate('all_customer') }}</option>
                        </select>
                    </div>

                    <div class="min-w-0">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="date_type">{{ translate('date_type') }}</label>
                        <select name="date_type" id="date_type" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:focus:border-blue-400">
                            <option value="" {{ $dateType ? '' : 'selected' }} disabled>{{ translate('select_Date_Type') }}</option>
                            <option value="this_year" {{ $dateType == 'this_year' ? 'selected' : '' }}>{{ translate('this_Year') }}</option>
                            <option value="this_month" {{ $dateType == 'this_month' ? 'selected' : '' }}>{{ translate('this_Month') }}</option>
                            <option value="this_week" {{ $dateType == 'this_week' ? 'selected' : '' }}>{{ translate('this_Week') }}</option>
                            <option value="custom_date" {{ $dateType == 'custom_date' ? 'selected' : '' }}>{{ translate('custom_Date') }}</option>
                        </select>
                    </div>

                    <div class="min-w-0" id="from_div">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="from_date">{{ translate('start_date') }}</label>
                        <input type="date" name="from" value="{{ $from }}" id="from_date" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:focus:border-blue-400">
                    </div>

                    <div class="min-w-0" id="to_div">
                        <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300" for="to_date">{{ translate('end_date') }}</label>
                        <input type="date" value="{{ $to }}" name="to" id="to_date" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:focus:border-blue-400">
                    </div>
                </div>

                <div class="mt-5 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 dark:border-slate-700/70 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.orders.list', ['status' => request('status')]) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-300 dark:hover:bg-slate-800">
                        {{ translate('reset') }}
                    </a>
                    <button type="submit" id="formUrlChange" data-action="{{ url()->current() }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                            <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        {{ translate('show_data') }}
                    </button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
            <div class="flex flex-col gap-4 border-b border-slate-100 p-5 dark:border-slate-700/70 sm:p-6 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex items-center gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ translate('order_list') }}</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ $orders->count() }} / {{ $orders->total() }} {{ translate('orders') }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center xl:justify-end">
                    <form action="" method="GET" class="flex min-w-0 flex-1 gap-2 sm:min-w-[280px]">
                        <label for="datatableSearch_" class="sr-only">{{ translate('search_by_Order_ID') }}</label>
                        <div class="relative min-w-0 flex-1">
                            <svg viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-slate-400" aria-hidden="true">
                                <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8" />
                                <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                            <input id="datatableSearch_" type="search" name="searchValue" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-blue-400" placeholder="{{ translate('search_by_Order_ID') }}" aria-label="{{ translate('search_by_Order_ID') }}" value="{{ $searchValue }}">
                        </div>
                        <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                            {{ translate('search') }}
                        </button>
                    </form>

                    @php
                        $couriers = \App\Utils\Helpers::get_couriers();
                    @endphp

                    @if ($couriers->count() > 0)
                        <div class="dropdown relative">
                            <button type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800" data-toggle="dropdown">
                                {{ translate('send_to_courier') }}
                                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-right absolute right-0 z-20 mt-2 min-w-48 rounded-xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10 dark:border-slate-700 dark:bg-[#121d30]">
                                @foreach ($couriers as $courier)
                                    <li>
                                        <a href="javascript:void(0)" class="dropdown-item courier-btn flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800" data-courier="{{ $courier->key_name }}">
                                            {{ translate($courier->key_name) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="dropdown relative">
                        <button type="button" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800" data-toggle="dropdown">
                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            {{ translate('export') }}
                            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-right absolute right-0 z-20 mt-2 min-w-40 rounded-xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10 dark:border-slate-700 dark:bg-[#121d30]">
                            <li>
                                <a class="dropdown-item flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800" href="{{ route('admin.orders.export-excel', ['delivery_man_id' => request('delivery_man_id'), 'status' => $status, 'from' => $from, 'to' => $to, 'filter' => $filter, 'searchValue' => $searchValue, 'seller_id' => $vendorId, 'customer_id' => $customerId, 'date_type' => $dateType]) }}">
                                    <img width="16" src="{{ asset('assets/back-end/img/excel.png') }}" alt="">
                                    {{ translate('excel') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1080px] border-collapse text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500 dark:bg-slate-900/50 dark:text-slate-400">
                        <tr>
                            @if ($couriers->count() > 0)
                                <th scope="col" class="w-12 px-4 py-3.5 text-center">{{ translate('Select') }}</th>
                            @endif
                            <th scope="col" class="w-16 px-4 py-3.5">{{ translate('SL') }}</th>
                            <th scope="col" class="px-4 py-3.5">{{ translate('order_ID') }}</th>
                            <th scope="col" class="px-4 py-3.5">{{ translate('order_Date') }}</th>
                            <th scope="col" class="px-4 py-3.5">{{ translate('customer_Info') }}</th>
                            <th scope="col" class="px-4 py-3.5">{{ translate('store') }}</th>
                            <th scope="col" class="px-4 py-3.5 text-right">{{ translate('total_Amount') }}</th>
                            <th scope="col" class="px-4 py-3.5 text-center">{{ translate('order_Status') }}</th>
                            <th scope="col" class="w-28 px-4 py-3.5 text-center">{{ translate('action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 dark:divide-slate-700/70 dark:text-slate-300">
                        @forelse ($orders as $key => $order)
                            <tr class="status-{{ $order['order_status'] }} class-all transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                @if ($couriers->count() > 0)
                                    <td class="px-4 py-4 text-center">
                                        <input type="checkbox" class="order-select size-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800" value="{{ $order->id }}" aria-label="{{ translate('Select') }} {{ $order->id }}">
                                    </td>
                                @endif
                                <td class="px-4 py-4 text-xs tabular-nums text-slate-500 dark:text-slate-400">
                                    {{ $orders->firstItem() + $key }}
                                </td>
                                <td class="px-4 py-4">
                                    <a class="inline-flex items-center gap-2 font-semibold text-blue-700 transition hover:text-blue-800 dark:text-blue-300 dark:hover:text-blue-200" href="{{ route('admin.orders.details', ['id' => $order['id']]) }}">
                                        #{{ $order['id'] }}
                                    </a>
                                    @if ($order->order_type == 'POS')
                                        <span class="mt-1 block w-fit rounded-md bg-violet-50 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-violet-700 dark:bg-violet-500/10 dark:text-violet-300">POS</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <span class="block whitespace-nowrap font-medium text-slate-700 dark:text-slate-200">{{ date('d M Y', strtotime($order['created_at'])) }}</span>
                                    <span class="mt-1 block whitespace-nowrap text-xs text-slate-500 dark:text-slate-400">{{ date('h:i A', strtotime($order['created_at'])) }}</span>
                                </td>
                                <td class="max-w-56 px-4 py-4">
                                    @if ($order->is_guest)
                                        <span class="block font-medium text-slate-800 dark:text-slate-200">{{ translate('guest_customer') }}</span>
                                    @elseif ($order->customer_id == 0)
                                        <span class="block font-medium text-slate-800 dark:text-slate-200">{{ translate('walking_customer') }}</span>
                                    @elseif ($order->customer)
                                        <a class="block truncate font-medium text-slate-800 hover:text-blue-700 dark:text-slate-200 dark:hover:text-blue-300" href="{{ route('admin.orders.details', ['id' => $order['id']]) }}">
                                            {{ $order->customer['f_name'] . ' ' . $order->customer['l_name'] }}
                                        </a>
                                        <a class="mt-1 block text-xs text-slate-500 hover:text-blue-700 dark:text-slate-400 dark:hover:text-blue-300" href="tel:{{ $order->customer['phone'] }}">
                                            {{ $order->customer['phone'] }}
                                        </a>
                                    @else
                                        <span class="inline-flex rounded-lg bg-rose-50 px-2 py-1 text-xs font-medium text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">{{ translate('invalid_customer_data') }}</span>
                                    @endif
                                </td>
                                <td class="max-w-48 px-4 py-4">
                                    <span class="block truncate font-medium text-slate-700 dark:text-slate-200">
                                        @if ($order->seller_is == 'seller')
                                            {{ isset($order->seller->shop) ? $order->seller->shop->name : translate('Store_not_found') }}
                                        @elseif ($order->seller_is == 'admin')
                                            {{ translate('in_House') }}
                                        @endif
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right">
                                    @php
                                        $discount = 0;
                                        if ($order->order_type == 'default_type' && $order->coupon_discount_bearer == 'inhouse' && !in_array($order['coupon_code'], [0, null])) {
                                            $discount = $order->discount_amount;
                                        }
                                        $free_shipping = $order->is_shipping_free ? $order->shipping_cost : 0;
                                    @endphp
                                    <span class="block whitespace-nowrap font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                                        {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $order->order_amount + $discount + $free_shipping), currencyCode: getCurrencyCode()) }}
                                    </span>
                                    @if ($order->payment_status == 'paid')
                                        <span class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                                            <span class="size-1.5 rounded-full bg-emerald-500"></span>{{ translate('paid') }}
                                        </span>
                                    @else
                                        <span class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-rose-600 dark:text-rose-400">
                                            <span class="size-1.5 rounded-full bg-rose-500"></span>{{ translate('unpaid') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-center">
                                    @if ($order['order_status'] == 'pending')
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold capitalize text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">{{ translate($order['order_status']) }}</span>
                                    @elseif ($order['order_status'] == 'processing' || $order['order_status'] == 'out_for_delivery')
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold capitalize text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">{{ str_replace('_', ' ', $order['order_status'] == 'processing' ? translate('packaging') : translate($order['order_status'])) }}</span>
                                    @elseif ($order['order_status'] == 'confirmed' || $order['order_status'] == 'delivered')
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold capitalize text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">{{ translate($order['order_status']) }}</span>
                                    @elseif ($order['order_status'] == 'failed')
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold capitalize text-rose-700 dark:bg-rose-500/15 dark:text-rose-300">{{ translate('failed_to_deliver') }}</span>
                                    @else
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold capitalize text-slate-700 dark:bg-slate-700 dark:text-slate-200">{{ translate($order['order_status']) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a class="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 dark:border-slate-700 dark:text-slate-300 dark:hover:border-blue-500/30 dark:hover:bg-blue-500/10 dark:hover:text-blue-300" title="{{ translate('view') }}" aria-label="{{ translate('view') }}" href="{{ route('admin.orders.details', ['id' => $order['id']]) }}">
                                            <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true">
                                                <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                                                <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7" />
                                            </svg>
                                        </a>
                                        <a class="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700 dark:border-slate-700 dark:text-slate-300 dark:hover:border-emerald-500/30 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-300" target="_blank" rel="noopener" title="{{ translate('invoice') }}" aria-label="{{ translate('invoice') }}" href="{{ route('admin.orders.generate-invoice', [$order['id']]) }}">
                                            <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true">
                                                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $couriers->count() > 0 ? 9 : 8 }}" class="px-6 py-16 text-center">
                                    <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-6" aria-hidden="true">
                                            <path d="M5 7.5h14l1 12H4l1-12Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                                            <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 font-semibold text-slate-800 dark:text-slate-200">{{ translate('no_order_found') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 dark:border-slate-700/70 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        {{ translate('showing') }}
                        <span class="font-medium text-slate-700 dark:text-slate-200">{{ $orders->firstItem() }}–{{ $orders->lastItem() }}</span>
                        {{ translate('of') }}
                        <span class="font-medium text-slate-700 dark:text-slate-200">{{ $orders->total() }}</span>
                    </p>
                    <div>{{ $orders->links() }}</div>
                </div>
            @endif
        </section>

        <div class="modal fade" id="courierConfirmModal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="courierConfirmTitle">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-slate-950/20 dark:border-slate-700 dark:bg-[#121d30]">
                    <div class="modal-header">
                        <h2 class="text-base font-semibold text-slate-900 dark:text-slate-100" id="courierConfirmTitle">{{ translate('confirm_action') }}</h2>
                        <button type="button" class="rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-slate-200" data-dismiss="modal" aria-label="{{ translate('close') }}">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p id="courierConfirmText" class="text-sm leading-6 text-slate-600 dark:text-slate-300">{{ translate('are_you_sure_to_send_order') }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800" data-dismiss="modal">
                            {{ translate('cancel') }}
                        </button>
                        <form id="courierForm" method="POST" action="{{ route('admin.courier.send') }}">
                            @csrf
                            <input type="hidden" name="courier_key" id="courierKey">
                            <input type="hidden" name="order_ids" id="orderIds">
                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                {{ translate('confirm') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <span id="message-date-range-text" class="hidden" data-text="{{ translate('invalid_date_range') }}"></span>
        <span id="js-data-example-ajax-url" class="hidden" data-url="{{ route('admin.orders.customers') }}"></span>
    </div>
@endsection

@push('script')
    <script>
        $(document).on('click', '.courier-btn', function () {
            let courierKey = $(this).data('courier');
            let selectedOrders = [];

            $('.order-select:checked').each(function () {
                selectedOrders.push($(this).val());
            });

            if (selectedOrders.length === 0) {
                toastr.error('{{ translate("please_select_at_least_one_order") }}');
                return;
            }

            $('#courierKey').val(courierKey);
            $('#orderIds').val(JSON.stringify(selectedOrders));

            $('#courierConfirmText').html(
                "{{ translate('are_you_sure_to_send_order') }}" +
                "<br><strong>(" + courierKey + " · " + selectedOrders.length + " {{ translate('orders') }})</strong>"
            );

            $('#courierConfirmModal').modal('show');
        });
    </script>
@endpush

@push('script_2')
    <script src="{{ asset('assets/back-end/js/admin/order.js') }}"></script>
@endpush
