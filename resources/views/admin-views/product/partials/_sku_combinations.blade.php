@if (! empty($variationRows))
    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">
        <div class="overflow-x-auto">
            <table class="min-w-[760px] w-full divide-y divide-slate-200 dark:divide-slate-700">
                <thead class="bg-slate-50 dark:bg-slate-900/60">
                    <tr>
                        <th scope="col" class="w-16 px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            {{ translate('SL') }}
                        </th>
                        <th scope="col" class="min-w-40 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            {{ translate('attribute_Variation') }}
                        </th>
                        <th scope="col" class="min-w-48 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            {{ translate('variation_Wise_Price') }} ({{ getCurrencySymbol(currencyCode: getCurrencyCode()) }})
                        </th>
                        <th scope="col" class="min-w-48 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            {{ translate('SKU') }}
                        </th>
                        <th scope="col" class="min-w-40 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            {{ translate('Variation_Wise_Stock') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white dark:divide-slate-800 dark:bg-[#121d30]">
                    @foreach ($variationRows as $index => $variation)
                        <tr class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-3 text-center text-sm font-medium text-slate-500 dark:text-slate-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold text-slate-800 dark:text-slate-100">
                                {{ $variation['name'] }}
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" min="0" step="0.01" required
                                       name="price_{{ $variation['key'] }}" value="{{ $variation['price'] }}"
                                       class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100">
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" name="sku_{{ $variation['key'] }}" value="{{ $variation['sku'] }}"
                                       class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100">
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" min="0" step="1" required
                                       name="qty_{{ $variation['key'] }}" value="{{ $variation['quantity'] }}"
                                       class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
