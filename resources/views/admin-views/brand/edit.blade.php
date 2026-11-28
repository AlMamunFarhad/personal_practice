@extends('layouts.back-end.app')

@section('title', translate('brand_Update'))

@section('content')
    <div class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="flex size-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg shadow-blue-500/20">
                    <img src="{{ asset('assets/back-end/img/brand.png') }}" width="24" alt="">
                </span>
                <div>
                    <p class="mb-1 text-xs font-semibold uppercase tracking-[0.16em] text-blue-600 dark:text-blue-300">
                        {{ translate('brand') }}
                    </p>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100 sm:text-3xl">
                        {{ translate('brand_Update') }}
                    </h1>
                </div>
            </div>
            <a
                href="{{ route('admin.brand.list') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true">
                    <path d="m15 18-6-6 6-6M9 12h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                {{ translate('back') }}
            </a>
        </div>

        <form
            action="{{ route('admin.brand.update', [$brand['id']]) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6 text-left"
        >
            @csrf

            <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] dark:border-slate-700/70 dark:bg-[#121d30] dark:shadow-black/10">
                <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4 dark:border-slate-700/70 dark:bg-slate-900/40 sm:px-7">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                        <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true">
                            <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h5l9.5 9.5-6.5 6.5L4 10.5v-5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <circle cx="8" cy="8" r="1" fill="currentColor"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="font-semibold text-slate-900 dark:text-slate-100">{{ translate('general_information') }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ translate('brand') }} #{{ $brand['id'] }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-8 p-5 sm:p-7 lg:grid-cols-5">
                    <div class="space-y-6 lg:col-span-3">
                        <div>
                            <p class="mb-3 text-sm font-semibold text-slate-800 dark:text-slate-200">
                                {{ translate('brand_Name') }}
                            </p>
                            <div
                                class="flex flex-wrap gap-2 border-b border-slate-200 pb-3 dark:border-slate-700"
                                role="tablist"
                                aria-label="{{ translate('brand_Name') }}"
                            >
                                @foreach ($language as $lang)
                                    <button
                                        type="button"
                                        class="form-system-language-tab rounded-lg border px-3 py-2 text-sm font-medium capitalize transition focus:outline-none focus:ring-4 focus:ring-blue-500/10 {{ $lang == $defaultLanguage ? 'active border-blue-600 bg-blue-50 text-blue-700 dark:border-blue-400 dark:bg-blue-500/10 dark:text-blue-300' : 'border-transparent text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800' }}"
                                        id="{{ $lang }}-link"
                                        role="tab"
                                        aria-selected="{{ $lang == $defaultLanguage ? 'true' : 'false' }}"
                                        aria-controls="{{ $lang }}-form"
                                    >
                                        {{ ucfirst(getLanguageName($lang)) }}
                                        <span class="text-xs opacity-70">({{ strtoupper($lang) }})</span>
                                    </button>
                                @endforeach
                            </div>

                            @foreach ($language as $languageIndex => $lang)
                                @php
                                    $brandTranslation = $brand->translations->first(
                                        fn ($translation) => $translation->locale === $lang && $translation->key === 'name',
                                    );
                                    $brandName = $lang == $defaultLanguage
                                        ? $brand['name']
                                        : ($brandTranslation?->value ?? '');
                                @endphp
                                <div
                                    class="form-system-language-form mt-4 {{ $lang != $defaultLanguage ? 'hidden' : '' }}"
                                    id="{{ $lang }}-form"
                                    role="tabpanel"
                                    aria-labelledby="{{ $lang }}-link"
                                    @if ($lang != $defaultLanguage) hidden @endif
                                >
                                    <label
                                        for="brand-name-{{ $lang }}"
                                        class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"
                                    >
                                        {{ translate('brand_Name') }}
                                        <span class="text-rose-500">*</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">({{ strtoupper($lang) }})</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="name[]"
                                        id="brand-name-{{ $lang }}"
                                        value="{{ old('name.'.$languageIndex, $brandName) }}"
                                        class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-100 dark:placeholder:text-slate-500 dark:hover:border-slate-600 dark:focus:border-blue-400 dark:focus:ring-blue-400/10"
                                        placeholder="{{ translate('ex') }}: {{ translate('LUX') }}"
                                        @if ($lang == $defaultLanguage) required @endif
                                    >
                                </div>
                                <input type="hidden" name="lang[]" value="{{ $lang }}">
                            @endforeach
                        </div>

                        <div>
                            <label for="brand-image" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                {{ translate('brand_Logo') }}
                                <span class="ml-1 font-normal text-blue-600 dark:text-blue-300">
                                    ({{ THEME_RATIO[theme_root_path()]['Brand Image'] }})
                                </span>
                            </label>
                            <input
                                type="file"
                                name="image"
                                id="brand-image"
                                class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-sm text-slate-600 transition hover:border-blue-300 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-300 dark:hover:border-blue-800 dark:file:bg-slate-800 dark:file:text-slate-200 dark:hover:file:bg-slate-700"
                                accept="image/*"
                                data-brand-image-preview
                            >
                            @error('image')
                                <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <p class="mb-3 text-sm font-semibold text-slate-800 dark:text-slate-200">{{ translate('brand_Logo') }}</p>
                        <div class="flex min-h-64 items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-6 dark:border-slate-600 dark:bg-slate-900/30">
                            <img
                                id="brand-image-preview"
                                class="h-56 w-full max-w-56 rounded-2xl border border-slate-200 bg-white object-contain p-2 shadow-sm dark:border-slate-700 dark:bg-slate-900/40"
                                src="{{ getValidImage(path: 'storage/app/public/brand/'.$brand['image'], type: 'backend-brand') }}"
                                alt="{{ $brand['name'] }} {{ translate('brand_Logo') }}"
                            >
                        </div>
                        <p class="mt-3 text-center text-xs text-slate-500 dark:text-slate-400">
                            {{ translate('choose_file') }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 bg-slate-50/60 px-5 py-4 dark:border-slate-700/70 dark:bg-slate-900/30 sm:px-7">
                    <button
                        type="reset"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-500/10 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-800"
                    >
                        {{ translate('reset') }}
                    </button>
                    <button
                        type="submit"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                    >
                        {{ translate('update') }}
                    </button>
                </div>
            </section>
        </form>
    </div>
@endsection

@push('script')
    <script>
        const brandImageInput = document.querySelector('[data-brand-image-preview]');
        const brandImagePreview = document.getElementById('brand-image-preview');
        const initialBrandImagePreview = brandImagePreview?.src;
        let brandImagePreviewUrl;

        brandImageInput?.addEventListener('change', () => {
            const image = brandImageInput.files?.[0];

            if (!image || !brandImagePreview) {
                return;
            }

            if (brandImagePreviewUrl) {
                URL.revokeObjectURL(brandImagePreviewUrl);
            }

            brandImagePreviewUrl = URL.createObjectURL(image);
            brandImagePreview.src = brandImagePreviewUrl;
        });

        brandImageInput?.form?.addEventListener('reset', () => {
            if (brandImagePreviewUrl) {
                URL.revokeObjectURL(brandImagePreviewUrl);
                brandImagePreviewUrl = undefined;
            }

            if (brandImagePreview && initialBrandImagePreview) {
                brandImagePreview.src = initialBrandImagePreview;
            }
        });
    </script>
@endpush
