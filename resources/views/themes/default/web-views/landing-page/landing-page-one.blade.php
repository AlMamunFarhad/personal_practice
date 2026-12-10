@extends('layouts.front-end.app')
@php
    use Illuminate\Support\Str;
    $___seoTitle = $product->meta_title ?? ($product->name ?? '');
    $___seoDesc = $product->meta_description ?? Str::limit(strip_tags($product->details ?? ''), 160);
    // Use meta_keywords as the source of tags/keywords
    $___seoKeywords = $product->tags->pluck('name')->implode(', ') ?? 'keywords, keywords, keywords';
    $___seoAuthor = $product->seller->shop->name ?? '';
    $___seoRobots = $product->meta_robots ?? 'index,follow';
    $___seoCanonical = isset($product->slug) ? route('landing.show', $product->slug) : url()->current();
    // Build absolute image URL
    $___thumb = !empty($product->meta_image) ? $product->meta_image : ($product->thumbnail ?? '');
    $___image = !empty($___thumb)
        ? getValidImage(path: 'storage/app/public/product/'.$___thumb, type: 'product')
        : asset('assets/front-end/img/placeholder.png');
@endphp
@section('title', $___seoTitle)
@section('description', $___seoDesc)
@section('keywords', $___seoKeywords)
@section('author', $___seoAuthor)
@section('robots', $___seoRobots)
@section('canonical', $___seoCanonical)
@section('image', $___image)
@section('og:title', $___seoTitle)
@section('og:description', $___seoDesc)
@section('og:image', $___image)

@push('css_or_js')
    @vite('resources/css/app.css')
    <script>
        if (localStorage.getItem('northstar-theme') === 'dark') {
            document.documentElement.classList.add('dark');
            document.documentElement.style.colorScheme = 'dark';
        }
    </script>
    <meta name="description" content="{{ $product->slug }}">
    <meta name="keywords" content="@foreach(explode(' ', $product->name ?? '') as $keyword) {{ $keyword.' , ' }} @endforeach">
    @if($product->added_by=='seller')
        <meta name="author" content="{{ $product->seller->shop ? $product->seller->shop->name : ($product->seller->f_name ?? '') }}">
    @elseif($product->added_by=='admin')
        <meta name="author" content="{{ $web_config['name']->value ?? '' }}">
    @endif

    @if(!empty($product->meta_image))
        <meta property="og:image" content="{{ asset('storage/product/meta') }}/{{ $product->meta_image }}"/>
        <meta property="twitter:card" content="{{ asset('storage/product/meta') }}/{{ $product->meta_image }}"/>
    @else
        <meta property="og:image" content="{{ asset('storage/product/thumbnail') }}/{{ $product->thumbnail }}"/>
        <meta property="twitter:card" content="{{ asset('storage/product/thumbnail') }}/{{ $product->thumbnail }}"/>
    @endif

    @if(!empty($product->meta_title))
        <meta property="og:title" content="{{ $product->meta_title }}"/>
        <meta property="twitter:title" content="{{ $product->meta_title }}"/>
    @else
        <meta property="og:title" content="{{ $product->name }}"/>
        <meta property="twitter:title" content="{{ $product->name }}"/>
    @endif
    <meta property="og:url" content="{{ url()->current() }}">

    @if(!empty($product->meta_description))
        <meta property="twitter:description" content="{!! $product->meta_description !!}">
        <meta property="og:description" content="{!! $product->meta_description !!}">
    @else
        <meta property="og:description" content="@foreach(explode(' ',$product->name ?? '') as $keyword) {{ $keyword.' , ' }} @endforeach">
        <meta property="twitter:description" content="@foreach(explode(' ',$product->name ?? '') as $keyword) {{ $keyword.' , ' }} @endforeach">
    @endif
    <meta property="twitter:url" content="{{ url()->current() }}">


@endpush

@section('content')

<div class="min-h-screen bg-[#f5f7fb] dark:bg-slate-950">
<main class="mx-auto grid w-full max-w-[1320px] grid-cols-1 gap-6 px-[clamp(1rem,4vw,2.5rem)] pt-6 min-[992px]:grid-cols-12">
    <div class="space-y-6 min-[992px]:col-span-7">
      <div class="relative isolate overflow-hidden rounded-3xl bg-[linear-gradient(135deg,rgba(15,111,232,0.08),rgba(249,117,0,0.08))] p-[clamp(1.5rem,3vw,2.5rem)] shadow-[0_20px_50px_rgba(25,40,72,0.08)] dark:bg-slate-900 min-[992px]:rounded-[32px]">
        <div aria-hidden="true" class="pointer-events-none absolute left-0 top-0 size-[220px] bg-[radial-gradient(circle,rgba(15,111,232,0.25)_0%,transparent_70%)] blur-[10px]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-[60px] -right-[60px] size-[220px] bg-[radial-gradient(circle,rgba(250,177,5,0.25)_0%,transparent_70%)] blur-[10px]"></div>
        <div class="relative z-10 space-y-6">
        {{-- Hidden hook for product context (controller can pass $productId or use query ?product_id=) --}}
        <span id="landing-product-id" data-id="{{ $productId ?? request()->get('product_id') }}"></span>
        <span id="landing-product-slug" data-slug="{{ $productSlug ?? request()->get('slug') }}"></span>
        @php
            $__offlineCompleteUrl = \Illuminate\Support\Facades\Route::has('offline-payment-checkout-complete')
                ? route('offline-payment-checkout-complete')
                : '';
            $__checkoutCompleteUrl = \Illuminate\Support\Facades\Route::has('checkout-complete')
                ? route('checkout-complete')
                : '';
            $__orderPlacedUrl = \Illuminate\Support\Facades\Route::has('order-placed')
                ? route('order-placed')
                : '';
            $__landingAddToCartUrl = \Illuminate\Support\Facades\Route::has('landing-add-to-cart')
                ? route('landing-add-to-cart')
                : '';
        @endphp
        <span id="landing-offline-complete-url" data-url="{{ $__offlineCompleteUrl }}"></span>
        <span id="landing-checkout-complete-url" data-url="{{ $__checkoutCompleteUrl }}"></span>
        <span id="landing-order-complete-url" data-url="{{ $__orderPlacedUrl }}"></span>
        <span id="landing-customer-id" data-id="{{ auth('customer')->check() ? auth('customer')->id() : '' }}"></span>
        <span id="landing-guest-id" data-id="{{ session()->get('guest_id') ?? session()->getId() }}"></span>
        @php
            $__setShipUrl = \Illuminate\Support\Facades\Route::has('set-shipping-method')
                ? route('set-shipping-method')
                : url('set-shipping-method');
        @endphp
        <span id="landing-set-shipping-url" data-url="{{ $__setShipUrl }}"></span>
        @php
            $overallRating = isset($product) ? getOverallRating($product->reviews) : [0,0];
            $images = [];
            if(isset($product) && $product->images){
                $decoded = json_decode($product->images, true);
                if(is_array($decoded)){
                    $images = $decoded;
                }
            }
            $primaryImage = asset('assets/front-end/img/placeholder.png');
            if (isset($product)) {
                $thumbnailImage = getValidImage(
                    path: 'storage/app/public/product/'.$product->thumbnail,
                    type: 'product'
                );
                $primaryImage = !empty($images[0])
                    ? getValidImage(path: 'storage/product/'.$images[0], type: 'product', source: $thumbnailImage)
                    : $thumbnailImage;
            }
        @endphp
        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <div class="flex min-h-[320px] items-center justify-center overflow-hidden rounded-3xl bg-[#0f6fe80d] p-6 shadow-[inset_0_0_0_1px_rgba(15,111,232,0.08)] dark:bg-blue-950/20">
              <img id="mainImage" src="{{ $primaryImage }}" alt="{{ $product->name ?? 'Product' }}" class="max-h-[380px] max-w-full rounded-xl object-cover transition-[transform,opacity] duration-[400ms]">
            </div>
            <div class="thumbs mt-4 flex flex-wrap justify-center gap-3" id="thumbs">
              @if(count($images) > 0)
                  @foreach($images as $idx => $img)
                      @php
                          $src = getValidImage(path: 'storage/product/'.$img, type: 'product');
                      @endphp
                      <img id="preview-img{{ $idx }}" src="{{ $src }}" data-src="{{ $src }}" class="size-[74px] cursor-pointer rounded-[14px] border-2 bg-white object-cover shadow-[0_10px_25px_rgba(34,41,47,0.08)] transition duration-300 max-[575px]:size-16 {{ $idx===0?'border-blue-500':'border-transparent' }} hover:-translate-y-[3px] hover:border-blue-500" alt="{{ $product->name }} {{ $idx+1 }}">
                  @endforeach
              @else
                  @php $thumb = isset($product) ? getValidImage(path: 'storage/app/public/product/'.$product->thumbnail, type: 'product') : asset('assets/front-end/img/placeholder.png'); @endphp
                  <img id="preview-img0" src="{{ $thumb }}" data-src="{{ $thumb }}" class="size-[74px] cursor-pointer rounded-[14px] border-2 border-blue-500 bg-white object-cover shadow-[0_10px_25px_rgba(34,41,47,0.08)] transition duration-300 max-[575px]:size-16 hover:-translate-y-[3px]" alt="{{ $product->name ?? 'Product' }}">
              @endif
            </div>
          </div>

          <div class="space-y-4">
            <h1 id="productName" class="text-[clamp(1.5rem,2.2vw,2.25rem)] font-bold tracking-tight text-slate-900 dark:text-white">{{ $product->name ?? 'Product' }}</h1>
            @php
                $__unit = (float)($product->unit_price ?? 0);
                $__disc = (float)($product->discount ?? 0);
                $__unit_after_disc = $__unit - ($product->discount_type === 'percent' ? ($__unit * $__disc / 100.0) : $__disc);
                if ($__unit_after_disc < 0) $__unit_after_disc = 0;
            @endphp
            <span id="landing-unit-price" data-value="{{ $__unit_after_disc }}" class="hidden"></span>

            <div class="flex flex-wrap items-center gap-3">
              <div>
                @if(isset($product) && $product->product_type == 'physical')
                    @if($product->current_stock > 0)
                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">{{ translate('In_stock') }}</span>
                    @else
                        <span class="inline-flex rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">{{ translate('Out_of_stock') }}</span>
                    @endif
                @endif
              </div>

              <div>
                <div class="text-amber-500" title="{{ $overallRating[0] }}/5">
                    @for($inc=1;$inc<=5;$inc++)
                        @if ($inc <= (int)$overallRating[0])
                            ★
                        @elseif ($overallRating[0] != 0 && $inc <= (int)$overallRating[0] + 1.1 && $overallRating[0] > ((int)$overallRating[0]))
                            ☆
                        @else
                            ☆
                        @endif
                    @endfor
                    <small class="text-slate-500 dark:text-slate-400">({{ number_format($overallRating[0],1) }})</small>
              </div>
              </div>
              <div class="text-sm text-slate-500 dark:text-slate-400">{{ $product->reviews_count ?? count($product->reviews ?? []) }} {{ translate('reviews') }}</div>
            </div>

            <p class="text-xl font-light leading-[1.5] text-slate-600 dark:text-slate-300">
                {!! Str::limit($product->details, 220) !!}
            </p>


            <div class="py-2">
              <div class="text-[2rem] font-semibold text-blue-700 dark:text-blue-300">
                  {!! isset($product) ? getPriceRangeWithDiscount(product: $product) : '' !!}
              </div>
            </div>

            <form id="add-to-cart-form" class="space-y-5">
                @csrf
                <input type="hidden" name="id" value="{{ $product->id ?? '' }}">

                @if(isset($product) && count(json_decode($product->colors ?? '[]')) > 0)
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="font-semibold text-slate-800 dark:text-slate-200">{{translate('color')}} :</div>
                        <div>
                            <ul class="m-0 flex list-none flex-wrap items-center gap-3 p-0">
                                @foreach (json_decode($product->colors) as $key => $color)
                                    @php $colorKey = str_replace('#','',$color); @endphp
                                    <li>
                                        <input class="peer sr-only" type="radio" id="{{ $product->id }}-color-{{ $colorKey }}"
                                               name="color" value="{{ $color }}" @if($key==0) checked @endif>
                                        <label style="background: {{ $color }};"
                                               class="focus-preview-image-by-color size-7 cursor-pointer rounded-full ring-2 ring-transparent ring-offset-2 ring-offset-white transition hover:ring-blue-400 peer-checked:ring-blue-500 dark:ring-offset-slate-900 dark:peer-checked:ring-blue-400"
                                               for="{{ $product->id }}-color-{{ $colorKey }}"
                                               data-key="{{ $key }}">
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
            </div>
                    </div>
                @endif

                @if(isset($product) && $product->choice_options)
                    @foreach (json_decode($product->choice_options) as $key => $choice)
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="font-semibold capitalize text-slate-800 dark:text-slate-200">{{ $choice->title }} :</div>
                            <div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($choice->options as $index => $option)
                                        <div class="relative">
                                                <input class="peer sr-only" type="radio" id="{{ $choice->name }}-{{ $option }}" name="{{ $choice->name }}" value="{{ $option }}" @if($index==0) checked @endif>
                                                <label class="inline-flex cursor-pointer rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 transition hover:border-blue-400 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 dark:border-slate-700 dark:text-slate-200 dark:hover:border-blue-500 dark:peer-checked:border-blue-400 dark:peer-checked:bg-blue-950/40 dark:peer-checked:text-blue-300" for="{{ $choice->name }}-{{ $option }}">{{ $option }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                <div class="space-y-2">
                    <label for="qty" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">{{ translate('quantity') }}</label>
                    <div class="flex items-center gap-2">
                        <button class="lp-btn-number flex size-11 items-center justify-center rounded-md border border-blue-600 text-2xl text-blue-600 transition hover:bg-blue-50 dark:border-blue-400 dark:text-blue-300 dark:hover:bg-blue-950/40" type="button" data-type="minus" data-field="quantity">-</button>
                        <input id="qty" name="quantity" type="number"
                               value="{{ $product->minimum_order_qty ?? 1 }}"
                               min="{{ $product->minimum_order_qty ?? 1 }}"
                               class="cart-qty-field h-11 w-[120px] rounded-md border border-slate-300 bg-white text-center text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" readonly>
                        <button class="lp-btn-number flex size-11 items-center justify-center rounded-md border border-blue-600 text-2xl text-blue-600 transition hover:bg-blue-50 dark:border-blue-400 dark:text-blue-300 dark:hover:bg-blue-950/40" type="button" data-type="plus" data-field="quantity">+</button>
                    </div>
            </div>

                <div id="chosen_price_div" class="mt-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="font-semibold capitalize text-slate-800 dark:text-slate-200">
                            <strong>{{translate('total_price')}}</strong> :
                        </div>
                        <strong id="chosen_price" class="text-lg text-slate-900 dark:text-white"></strong>
                        <small class="text-slate-500 dark:text-slate-400">
                            (<small>{{translate('tax')}} : </small>
                            <small id="set-tax-amount"></small>)
                        </small>
                    </div>
                </div>
            </form>

            <div class="flex flex-col gap-2 pt-2 sm:flex-row">
              <button type="button" class="action-buy-now-this-product inline-flex min-h-12 items-center justify-center rounded-full bg-blue-600 px-7 py-3 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Buy Now</button>
              <button type="button" class="action-add-to-cart-form inline-flex min-h-12 items-center justify-center rounded-full border border-blue-600 px-7 py-3 font-semibold text-blue-700 transition hover:bg-blue-50 dark:border-blue-400 dark:text-blue-300 dark:hover:bg-blue-950/40">Add to Cart</button>
            </div>
          </div>
        </div>

        <!-- Overview and Reviews Section with Tabs -->
        <div class="overflow-hidden rounded-[10px] bg-white dark:bg-slate-900">
              <div class="border-b border-slate-200 px-4 dark:border-slate-700">
                <ul class="mt-3 flex justify-center gap-8" role="tablist">
                  <li>
                    <a class="inline-flex border-b-2 border-transparent px-1 py-4 text-sm font-semibold text-slate-500 transition hover:text-blue-600 [&.active]:border-blue-600 [&.active]:text-blue-700 dark:text-slate-400 dark:hover:text-blue-300 dark:[&.active]:border-blue-400 dark:[&.active]:text-blue-300" href="#overview" data-toggle="tab" role="tab">
                      {{translate('overview')}}
                    </a>
                  </li>
                  <li>
                    <a class="inline-flex border-b-2 border-transparent px-1 py-4 text-sm font-semibold text-slate-500 transition hover:text-blue-600 [&.active]:border-blue-600 [&.active]:text-blue-700 dark:text-slate-400 dark:hover:text-blue-300 dark:[&.active]:border-blue-400 dark:[&.active]:text-blue-300" href="#reviews" data-toggle="tab" role="tab">
                      {{translate('reviews')}}
                    </a>
                  </li>
                </ul>
                <div class="tab-content p-5 sm:p-6">
                  <!-- Overview Tab -->
                  <div class="tab-pane fade show active leading-7 text-slate-700 dark:text-slate-300 [&_h2]:mb-3 [&_h2]:text-xl [&_h2]:font-bold [&_h3]:mb-2 [&_h3]:text-lg [&_h3]:font-semibold [&_p]:mb-4 [&_table]:w-full" id="overview" role="tabpanel">
                    <div class="space-y-4">
                      @if($product->video_url != null && (str_contains($product->video_url, "youtube.com/embed/")))
                        <div class="overflow-hidden rounded-xl">
                          <iframe class="aspect-video w-full" src="{{$product->video_url}}" title="{{ $product->name ?? 'Product video' }}" allowfullscreen></iframe>
                        </div>
                      @endif
                      
                      @if ($product['details'])
                        <div class="max-w-none overflow-x-auto break-words">
                          {!! $product['details'] !!}
                        </div>
                      @endif
                    </div>
                    @if (!$product['details'] && ($product->video_url == null || !(str_contains($product->video_url, "youtube.com/embed/"))))
                      <div>
                        <div class="flex flex-col items-center py-8 text-center">
                          <img class="w-24" src="{{asset('assets/front-end/img/icons/nodata.svg')}}" alt="">
                          <p class="mt-3 capitalize text-slate-500 dark:text-slate-400">
                            <small>{{translate('product_details_not_found')}}!</small>
                          </p>
                        </div>
                      </div>
                    @endif
                  </div>

                  <!-- Reviews Tab -->
                  <div class="tab-pane fade space-y-6" id="reviews" role="tabpanel">
                    @php
                      $reviewsCount = isset($productReviews) ? $productReviews->total() : (isset($product->reviews) ? count($product->reviews) : 0);
                      $overallRating = $overallRating ?? [0, 0];
                      $rating = $rating ?? [0, 0, 0, 0, 0];
                    @endphp
                    
                    @if($reviewsCount == 0 && (!isset($product->reviews) || count($product->reviews) == 0))
                      <div>
                        <div class="flex flex-col items-center py-8 text-center">
                          <img class="w-32" src="{{asset('assets/front-end/img/icons/empty-review.svg')}}" alt="">
                          <p class="mt-3 capitalize text-slate-500 dark:text-slate-400">
                            <small>{{translate('No_review_given_yet')}}!</small>
                          </p>
                        </div>
                      </div>
                    @else
                      <div class="grid gap-6 py-6 md:grid-cols-[180px_minmax(0,1fr)]">
                        <div class="flex justify-center">
                          <div class="flex flex-col items-center justify-center">
                            <div class="flex items-center justify-center">
                              <h2 class="mb-2 text-4xl font-bold text-slate-900 dark:text-white">
                                {{$overallRating[0]}}
                              </h2>
                            </div>
                            <div class="flex items-center justify-center text-amber-500">
                              @for($inc=1;$inc<=5;$inc++)
                                @if ($inc <= (int)$overallRating[0])
                                  <i class="tio-star text-warning"></i>
                                @elseif ($overallRating[0] != 0 && $inc <= (int)$overallRating[0] + 1.1 && $overallRating[0] > ((int)$overallRating[0]))
                                  <i class="tio-star-half text-warning"></i>
                                @else
                                  <i class="tio-star-outlined text-warning"></i>
                                @endif
                              @endfor
                            </div>
                            <div class="mt-2 flex items-center justify-center">
                              <span class="text-center text-sm text-slate-500 dark:text-slate-400">
                                {{$reviewsCount}} {{translate('ratings')}}
                              </span>
                            </div>
                          </div>
                        </div>
                        <div class="space-y-3">
                          <div class="flex items-center gap-3 text-sm">
                            <div class="w-24 shrink-0">
                              <span class="text-slate-600 dark:text-slate-300">{{translate('excellent')}}</span>
                            </div>
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full rounded-full bg-blue-600" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[0] != 0 && $overallRating[1] != 0) ? ($rating[0] / $overallRating[1]) * 100 : (0); ?>%;"
                                     aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="w-8 text-right text-slate-600 dark:text-slate-300">
                              <span>
                                {{$rating[0]}}
                              </span>
                            </div>
                          </div>

                          <div class="flex items-center gap-3 text-sm">
                            <div class="w-24 shrink-0">
                              <span class="text-slate-600 dark:text-slate-300">{{translate('good')}}</span>
                            </div>
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full rounded-full bg-emerald-500" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[1] != 0 && $overallRating[1] != 0) ? ($rating[1] / $overallRating[1]) * 100 : (0); ?>%;"
                                     aria-valuenow="27" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="w-8 text-right text-slate-600 dark:text-slate-300">
                              <span>
                                {{$rating[1]}}
                              </span>
                            </div>
                          </div>

                          <div class="flex items-center gap-3 text-sm">
                            <div class="w-24 shrink-0">
                              <span class="text-slate-600 dark:text-slate-300">{{translate('average')}}</span>
                            </div>
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full rounded-full bg-amber-400" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[2] != 0 && $overallRating[1] != 0) ? ($rating[2] / $overallRating[1]) * 100 : (0); ?>%;"
                                     aria-valuenow="17" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="w-8 text-right text-slate-600 dark:text-slate-300">
                              <span>
                                {{$rating[2]}}
                              </span>
                            </div>
                          </div>

                          <div class="flex items-center gap-3 text-sm">
                            <div class="w-24 shrink-0">
                              <span class="text-slate-600 dark:text-slate-300">{{translate('below_Average')}}</span>
                            </div>
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full rounded-full bg-orange-400" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[3] != 0 && $overallRating[1] != 0) ? ($rating[3] / $overallRating[1]) * 100 : (0); ?>%;"
                                     aria-valuenow="9" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="w-8 text-right text-slate-600 dark:text-slate-300">
                              <span>
                                {{$rating[3]}}
                              </span>
                            </div>
                          </div>

                          <div class="flex items-center gap-3 text-sm">
                            <div class="w-24 shrink-0">
                              <span class="text-slate-600 dark:text-slate-300">{{translate('poor')}}</span>
                            </div>
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full rounded-full bg-rose-500" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[4] != 0 && $overallRating[1] != 0) ? ($rating[4] / $overallRating[1]) * 100 : (0); ?>%;"
                                     aria-valuenow="4" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="w-8 text-right text-slate-600 dark:text-slate-300">
                              <span>
                                {{$rating[4]}}
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="border-t border-slate-200 pt-5 dark:border-slate-700">
                        <div class="font-semibold capitalize text-slate-800 dark:text-slate-200">
                          <span>{{ translate('Product_review') }}</span>
                        </div>
                      </div>
                    @endif

                    <div class="space-y-4 pb-4">
                      <div id="product-review-list">
                        @includeWhen(view()->exists('web-views.partials._product-reviews'), 'web-views.partials._product-reviews')
                      </div>

                      @if(isset($product->reviews) && count($product->reviews) > 2)
                        <div class="flex justify-center">
                          <div>
                            <button class="view_more_button rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                              {{ translate('view_more') }}
                            </button>
                          </div>
                        </div>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
        </div>
        </div>
      </div>
    </div>

    <div class="space-y-4 min-[992px]:col-span-5">
      <div class="rounded-3xl border border-slate-200 bg-white p-[clamp(1.5rem,3vw,2rem)] shadow-[0_20px_40px_rgba(24,39,75,0.12)] dark:border-slate-700 dark:bg-slate-900">
        <h2 class="mb-3 text-xl font-semibold text-slate-900 dark:text-white">Checkout</h2>

        <form id="checkoutForm" class="space-y-4">
          <div class="space-y-2">
            <label class="block text-base font-medium text-slate-800 dark:text-slate-200">Shipping Address</label>
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="ship_name" placeholder="Full name" value="">
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="ship_phone" placeholder="Phone" value="">
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="ship_address" placeholder="Address line" value="">
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="ship_city" placeholder="City" value="">
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="ship_postcode" placeholder="Postal code" value="">
          </div>

          <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
            <input class="size-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800" type="checkbox" value="" id="sameAsShipping" checked>
            <span>Billing address same as shipping</span>
          </label>

          <div id="billingSection" class="hidden space-y-2">
            <label class="block text-base font-medium text-slate-800 dark:text-slate-200">Billing Address</label>
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="bill_name" placeholder="Full name">
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="bill_phone" placeholder="Phone">
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="bill_address" placeholder="Address line">
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="bill_city" placeholder="City">
            <input type="text" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" id="bill_postcode" placeholder="Postal code">
          </div>

          <div class="space-y-3 border-t border-slate-200 pt-5 dark:border-slate-700">
          <h3 class="text-base font-semibold text-slate-800 dark:text-slate-200">Choose Shipping Method</h3>
          @php($selectedShippingMethodId = $selectedShippingMethodId ?? 0)
              <select id="deliverySelect" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white">
                  @if(!empty($shipping_methods) && is_countable($shipping_methods) && count($shipping_methods) > 0)
                      <option value="0" data-cost="0">Select Shipping Method</option>
                      @foreach($shipping_methods as $method)
                          <option value="{{ $method->id }}"
                                  data-cost="{{ $method->cost ?? 0 }}"
                                  {{ $method->id == $selectedShippingMethodId ? 'selected' : '' }}>
                              {{ $method->title ?? 'Shipping' }} —
                              {{ webCurrencyConverter(amount: $method->cost ?? 0) }}
                          </option>
                      @endforeach
                  @else
                      <option value="0" data-cost="0">
                          {{ translate('free_shipping') }} —
                          {{ webCurrencyConverter(amount: 0) }}
                      </option>
                  @endif
              </select>
          </div>

          <div class="space-y-3 border-t border-slate-200 pt-5 dark:border-slate-700">
          <h3 class="text-base font-semibold text-slate-800 dark:text-slate-200">Payment Method</h3>
          <div class="space-y-2">
            <input type="hidden" name="payment" id="payment_method" value="{{ (isset($cash_on_delivery['status']) && $cash_on_delivery['status']) ? 'cash_on_delivery' : '' }}">

            @if(isset($cash_on_delivery['status']) && $cash_on_delivery['status'])
              <div class="payment-option flex cursor-pointer items-center justify-between rounded-md border border-slate-200 p-2 transition hover:border-blue-400 dark:border-slate-700 {{ (isset($cash_on_delivery['status']) && $cash_on_delivery['status']) ? 'border-blue-500 bg-blue-50 shadow-[0_0_0_2px_rgba(15,111,232,0.15)] dark:border-blue-400 dark:bg-blue-950/30' : '' }}"
                   data-value="cash_on_delivery"
                   >
                  <span>{{ translate('cash_on_Delivery') }}</span>
                  <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ translate('COD') }}</span>
            </div>
            @endif

            @if(isset($digital_payment['status']) && $digital_payment['status'] == 1 && isset($payment_gateways_list))
              @foreach ($payment_gateways_list as $gateway)
                <?php
                  $title = $gateway->additional_data && json_decode($gateway->additional_data)->gateway_title != null
                      ? json_decode($gateway->additional_data)->gateway_title
                      : str_replace('_',' ',$gateway->key_name);
                ?>
                <div class="payment-option flex cursor-pointer items-center justify-between rounded-md border border-slate-200 p-2 transition hover:border-blue-400 dark:border-slate-700"
                     data-value="{{ $gateway->key_name }}"
                     >
                    <span class="capitalize text-slate-700 dark:text-slate-200">{{ $title }}</span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium capitalize text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ str_replace('_',' ',$gateway->key_name) }}</span>
                </div>
              @endforeach
            @endif
          </div>
          </div>

          <div class="space-y-2">
            <label class="block text-base font-medium text-slate-800 dark:text-slate-200">Order Note (optional)</label>
            <textarea class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-600 dark:bg-slate-800 dark:text-white" rows="2" placeholder="Delivery instructions, etc."></textarea>
          </div>
        </form>
      </div>

      <div class="space-y-4 rounded-3xl border border-blue-600/15 bg-white p-[clamp(1.5rem,3vw,2rem)] shadow-[0_20px_40px_rgba(24,39,75,0.12)] dark:border-blue-900/50 dark:bg-slate-900">
        <h3 class="text-base font-semibold text-slate-900 dark:text-white">Order Summary</h3>
        <div class="flex justify-between text-base text-slate-600 dark:text-slate-300"><div>Subtotal</div><div id="summarySubtotal"> {{ webCurrencyConverter(amount: 0) }}</div></div>
        <div class="flex justify-between text-base text-slate-600 dark:text-slate-300"><div>Delivery</div><div id="summaryDelivery">{{ webCurrencyConverter(amount: 60) }}</div></div>
        <div class="flex justify-between border-t border-slate-200 pt-4 font-bold text-slate-900 dark:border-slate-700 dark:text-white"><div>Total</div><div id="summaryTotal"> {{ webCurrencyConverter(amount: 0) }}</div></div>
        <div>
          <button type="button" class="w-full rounded-full bg-blue-600 px-7 py-3 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60" id="placeOrderSummary">Place Order</button>
        </div>
      </div>

    </div>

    <!-- Related Products Section -->
    @if(isset($relatedProducts) && count($relatedProducts) > 0 && view()->exists('web-views.partials._inline-single-product'))
    <div class="space-y-6 py-8 min-[992px]:col-span-12">
      <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
      <div>
          <h2 class="text-[1.75rem] font-bold text-slate-900 dark:text-white">{{ translate('similar_products') }}</h2>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Discover more products you might like</p>
      </div>
        @if(\Illuminate\Support\Facades\Route::has('products'))
            <a href="{{ route('products') }}" class="inline-flex items-center gap-2 self-start rounded-full border border-blue-600 px-5 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50 dark:border-blue-400 dark:text-blue-300 dark:hover:bg-blue-950/40 sm:self-auto">
              {{ translate('view_all') }} <i class="fas fa-arrow-right"></i>
            </a>
        @endif
    </div>
      <div class="grid grid-cols-3 gap-4 md:grid-cols-4 min-[992px]:grid-cols-6">
        @foreach($relatedProducts as $relatedProduct)
          <div class="min-w-0 overflow-hidden rounded-xl bg-white shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition duration-300 hover:-translate-y-2 hover:shadow-[0_12px_30px_rgba(15,111,232,0.15)] dark:bg-slate-900">
              @include('web-views.partials._inline-single-product',['product'=>$relatedProduct,'decimal_point_settings'=>$decimal_point_settings ?? 0])
          </div>
        @endforeach
      </div>
    </div>
    @endif

    <!-- Trust Badges Section -->
    <div class="my-8 grid gap-4 rounded-3xl bg-[linear-gradient(135deg,rgba(15,111,232,0.03),rgba(4,210,156,0.03))] px-4 py-12 dark:bg-slate-900/50 md:grid-cols-3 min-[992px]:col-span-12">
        <div class="group relative h-full overflow-hidden rounded-[20px] border-2 border-transparent bg-white px-6 py-8 text-center shadow-[0_8px_25px_rgba(0,0,0,0.08)] transition-all duration-[400ms] ease-[cubic-bezier(0.4,0,0.2,1)] hover:-translate-y-3 hover:scale-[1.02] hover:border-blue-600/20 hover:shadow-[0_20px_50px_rgba(15,111,232,0.2)] dark:bg-slate-900 dark:hover:border-blue-500/30 min-[769px]:px-8 min-[769px]:py-10">
            <span aria-hidden="true" class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-[linear-gradient(90deg,#0f6fe8,#04d29c)] transition-transform duration-[400ms] group-hover:scale-x-100"></span>
            <div class="mx-auto mb-6 flex size-[70px] items-center justify-center rounded-full bg-[linear-gradient(135deg,#0f6fe8_0%,#04d29c_100%)] text-white shadow-[0_8px_20px_rgba(15,111,232,0.3)] transition-all duration-[400ms] group-hover:rotate-[5deg] group-hover:scale-[1.15] min-[769px]:size-20">
              <i class="fas fa-shield-alt text-2xl"></i>
            </div>
            <h3 class="mb-3 text-xl font-bold text-[#2c3e50] dark:text-white">Authentic Guarantee</h3>
            <p class="m-0 text-[0.95rem] leading-relaxed text-slate-500 dark:text-slate-400">Verified quality &amp; craftsmanship from trusted sources</p>
          </div>
        <div class="group relative h-full overflow-hidden rounded-[20px] border-2 border-transparent bg-white px-6 py-8 text-center shadow-[0_8px_25px_rgba(0,0,0,0.08)] transition-all duration-[400ms] ease-[cubic-bezier(0.4,0,0.2,1)] hover:-translate-y-3 hover:scale-[1.02] hover:border-blue-600/20 hover:shadow-[0_20px_50px_rgba(15,111,232,0.2)] dark:bg-slate-900 dark:hover:border-blue-500/30 min-[769px]:px-8 min-[769px]:py-10">
            <span aria-hidden="true" class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-[linear-gradient(90deg,#0f6fe8,#04d29c)] transition-transform duration-[400ms] group-hover:scale-x-100"></span>
            <div class="mx-auto mb-6 flex size-[70px] items-center justify-center rounded-full bg-[linear-gradient(135deg,#0f6fe8_0%,#04d29c_100%)] text-white shadow-[0_8px_20px_rgba(15,111,232,0.3)] transition-all duration-[400ms] group-hover:rotate-[5deg] group-hover:scale-[1.15] min-[769px]:size-20">
              <i class="fas fa-exchange-alt text-2xl"></i>
            </div>
            <h3 class="mb-3 text-xl font-bold text-[#2c3e50] dark:text-white">Free Exchange</h3>
            <p class="m-0 text-[0.95rem] leading-relaxed text-slate-500 dark:text-slate-400">7 days easy swap - no questions asked</p>
          </div>
        <div class="group relative h-full overflow-hidden rounded-[20px] border-2 border-transparent bg-white px-6 py-8 text-center shadow-[0_8px_25px_rgba(0,0,0,0.08)] transition-all duration-[400ms] ease-[cubic-bezier(0.4,0,0.2,1)] hover:-translate-y-3 hover:scale-[1.02] hover:border-blue-600/20 hover:shadow-[0_20px_50px_rgba(15,111,232,0.2)] dark:bg-slate-900 dark:hover:border-blue-500/30 min-[769px]:px-8 min-[769px]:py-10">
            <span aria-hidden="true" class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-[linear-gradient(90deg,#0f6fe8,#04d29c)] transition-transform duration-[400ms] group-hover:scale-x-100"></span>
            <div class="mx-auto mb-6 flex size-[70px] items-center justify-center rounded-full bg-[linear-gradient(135deg,#0f6fe8_0%,#04d29c_100%)] text-white shadow-[0_8px_20px_rgba(15,111,232,0.3)] transition-all duration-[400ms] group-hover:rotate-[5deg] group-hover:scale-[1.15] min-[769px]:size-20">
              <i class="fas fa-lock text-2xl"></i>
            </div>
            <h3 class="mb-3 text-xl font-bold text-[#2c3e50] dark:text-white">Secure Checkout</h3>
            <p class="m-0 text-[0.95rem] leading-relaxed text-slate-500 dark:text-slate-400">PCI compliant payments with encrypted transactions</p>
          </div>
      </div>

</main>
</div>

@endsection

@push('script')
    <!-- ShareThis script - errors are suppressed globally in app.blade.php -->
    <script type="text/javascript" async="async"
            src="https://platform-api.sharethis.com/js/sharethis.js#property=5f55f75bde227f0012147049&product=sticky-share-buttons"></script>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const mainImage = document.getElementById('mainImage');
    const thumbs = document.querySelectorAll('.thumbs img');
    const sameCheckbox = document.getElementById('sameAsShipping');
    const billingSection = document.getElementById('billingSection');
    const deliverySelect = document.getElementById('deliverySelect');
    const summaryDelivery = document.getElementById('summaryDelivery');
    const summarySubtotal = document.getElementById('summarySubtotal');
    const summaryTotal = document.getElementById('summaryTotal');
    let subtotal = 0;
    // Local state for this page only
    const state = {
      quantity: 1,
      paymentMethod: null,
      unitPrice: (() => {
        const el = document.getElementById('landing-unit-price');
        const v = parseFloat(el?.dataset.value || '0');
        return isNaN(v) ? 0 : v;
      })()
    };
    const placeOrderBtn = document.getElementById('placeOrder');
    const sizeGuideBtn = document.getElementById('sizeGuideBtn');
    const lpAddToCart = document.querySelector('.action-add-to-cart-form');
    const lpBuyNow = document.querySelector('.action-buy-now-this-product');
    const landingProductEl = document.getElementById('landing-product-id');
    const landingProductSlugEl = document.getElementById('landing-product-slug');
    const qs = new URLSearchParams(window.location.search);
    const productId = landingProductEl?.dataset.id || qs.get('product_id');
    const productSlug = landingProductSlugEl?.dataset.slug || qs.get('slug');
    const landingAddToCartUrl = @json($__landingAddToCartUrl);
    const checkoutCompleteUrl = @json($__checkoutCompleteUrl);

    if (thumbs.length && mainImage) {
      thumbs.forEach(img => {
        img.addEventListener('click', () => {
          thumbs.forEach(i => {
            i.classList.remove('border-blue-500');
            i.classList.add('border-transparent');
          });
          img.classList.remove('border-transparent');
          img.classList.add('border-blue-500');

          if (mainImage.dataset.current !== img.dataset.src) {
            mainImage.dataset.current = img.dataset.src;
            mainImage.classList.add('opacity-60', 'scale-[0.98]');
            mainImage.src = img.getAttribute('data-src');
            setTimeout(() => mainImage.classList.remove('opacity-60', 'scale-[0.98]'), 300);
          }
        });
      });
    }

    // wishlist not used on landing page

    const copyShippingToBilling = () => {
      ['name', 'phone', 'address', 'city', 'postcode'].forEach(field => {
        const ship = document.getElementById(`ship_${field}`);
        const bill = document.getElementById(`bill_${field}`);
        if (ship && bill) bill.value = ship.value;
      });
    };

    if (sameCheckbox && billingSection) {
      sameCheckbox.addEventListener('change', () => {
        if (sameCheckbox.checked) {
          billingSection.style.display = 'none';
          copyShippingToBilling();
        } else {
          billingSection.style.display = 'block';
        }
      });
      copyShippingToBilling();
    }

    const parseCurrency = (text) => {
      if (!text) return 0;
      const cleaned = (''+text).replace(/[^0-9.\-]/g,'');
      const num = parseFloat(cleaned);
      return isNaN(num) ? 0 : num;
    };

    const getCurrencySymbol = () => {
      // Try to detect from existing text, else fallback to ৳
      const txt = document.getElementById('chosen_price')?.textContent || summarySubtotal?.textContent || '';
      const match = txt.match(/[^\d.,\s\-]+/);
      return match ? match[0] + ' ' : '৳ ';
    };

    const updateSummary = () => {
      let deliveryPrice = 0;
      if (deliverySelect && deliverySelect.selectedOptions && deliverySelect.selectedOptions.length) {
        deliveryPrice = parseFloat(deliverySelect.selectedOptions[0].dataset.cost || '0') || 0;
      }

      // Compute subtotal locally: unit price * quantity
      const computedSubtotal = (state.unitPrice * state.quantity) || 0;
      const symbol = getCurrencySymbol();

      if (summaryDelivery) summaryDelivery.textContent = symbol + deliveryPrice.toLocaleString();
      if (summarySubtotal) summarySubtotal.textContent = symbol + computedSubtotal.toLocaleString();
      if (summaryTotal) summaryTotal.textContent = symbol + (computedSubtotal + deliveryPrice).toLocaleString();
      if (placeOrderBtn) placeOrderBtn.textContent = 'Place Order — ' + symbol + (computedSubtotal + deliveryPrice).toLocaleString();

      // Also reflect subtotal into chosen_price for visual consistency
      const chosenPrice = document.getElementById('chosen_price');
      if (chosenPrice) {
        chosenPrice.textContent = symbol + computedSubtotal.toLocaleString();
      }
    };

    // Delivery selection via dropdown with confirmation and session persist
    if (deliverySelect) {
      // Ensure dropdown is enabled and visible
      deliverySelect.disabled = false;
      deliverySelect.style.pointerEvents = 'auto';
      deliverySelect.style.opacity = '1';
      
      // Auto-select first shipping method if "Select Shipping Method" is selected and methods exist
      if (deliverySelect.value === '0' && deliverySelect.options.length > 1) {
        // Find first non-zero option
        for (let i = 0; i < deliverySelect.options.length; i++) {
          if (deliverySelect.options[i].value !== '0') {
            deliverySelect.value = deliverySelect.options[i].value;
            updateSummary(); // Update summary with selected shipping cost
            break;
          }
        }
      }
      
      let prevDeliveryId = deliverySelect.value;
      
      // Use a flag to prevent multiple event listeners
      if (deliverySelect.dataset.listenerAttached === 'true') {
        return; // Already has listener
      }
      deliverySelect.dataset.listenerAttached = 'true';
      
      deliverySelect.addEventListener('change', function(e) {
        const selected = this.selectedOptions[0];
        const methodId = selected?.value;
        const methodLabel = selected?.textContent?.trim() || '';
        
        // If same as previous, do nothing
        if (methodId === prevDeliveryId) {
          return;
        }
        
        // If selecting "Select Shipping Method" (value 0), revert
        if (methodId === '0' && prevDeliveryId !== '0') {
          this.value = prevDeliveryId;
          updateSummary();
          return;
        }
        
        // Store the new value and previous value
        const newMethodId = methodId;
        const newMethodLabel = methodLabel;
        const tempPrevId = prevDeliveryId;
        
        // Update UI immediately (dropdown already changed visually)
        prevDeliveryId = newMethodId;
        updateSummary();
      });
    }
    updateSummary();

    if (placeOrderBtn) {
      placeOrderBtn.addEventListener('click', () => {
        alert('Order placed (demo). Integrate with your Laravel backend to process orders.');
      });
    }
    const placeOrderSummaryBtn = document.getElementById('placeOrderSummary');
    if (placeOrderSummaryBtn && !placeOrderSummaryBtn.dataset.bound) {
      placeOrderSummaryBtn.dataset.bound = '1';
      placeOrderSummaryBtn.addEventListener('click', async () => {
        if (placeOrderSummaryBtn.disabled) return;

        if (!landingAddToCartUrl || !checkoutCompleteUrl) {
          const message = 'Checkout is not available on this site yet.';
          if (typeof toastr !== 'undefined') {
            toastr.error(message);
          } else {
            alert(message);
          }
          return;
        }
        
        // Validate shipping address
        const ship_name = (document.getElementById('ship_name')?.value || '').trim();
        const ship_phone = (document.getElementById('ship_phone')?.value || '').trim();
        const ship_address = (document.getElementById('ship_address')?.value || '').trim();
        const ship_city = (document.getElementById('ship_city')?.value || '').trim();
        const ship_postcode = (document.getElementById('ship_postcode')?.value || '').trim();
        
        if (!ship_name || !ship_phone || !ship_address || !ship_city || !ship_postcode) {
          if (typeof toastr !== 'undefined') {
            toastr.error('{{ translate("Please fill all shipping address fields") }}');
          } else {
            alert('{{ translate("Please fill all shipping address fields") }}');
          }
          return;
        }
        
        // Validate shipping method
        const deliveryOpt = deliverySelect?.selectedOptions?.[0];
        const shippingMethodId = deliveryOpt?.value;
        if (!shippingMethodId || shippingMethodId === '0') {
          if (typeof toastr !== 'undefined') {
            toastr.error('{{ translate("Please select a shipping method") }}');
          } else {
            alert('{{ translate("Please select a shipping method") }}');
          }
          return;
        }
        
        placeOrderSummaryBtn.disabled = true;
        const landingCustomerId = document.getElementById('landing-customer-id')?.dataset.id || '';
        const landingGuestId = document.getElementById('landing-guest-id')?.dataset.id || '';
        // Validate payment method
        const paymentMethod = document.getElementById('payment_method')?.value || '';
        if (!paymentMethod) {
          if (typeof toastr !== 'undefined') {
            toastr.error('{{ translate("Please select a payment method") }}');
          } else {
            alert('{{ translate("Please select a payment method") }}');
          }
          placeOrderSummaryBtn.disabled = false;
          return;
        }
        
        // Note: checkout_complete only accepts 'cash_on_delivery'
        // For other payment methods, you may need to use different endpoints
        if (paymentMethod !== 'cash_on_delivery') {
          if (typeof toastr !== 'undefined') {
            toastr.warning('{{ translate("Only cash on delivery is supported for direct order placement") }}');
          } else {
            alert('{{ translate("Only cash on delivery is supported for direct order placement") }}');
          }
          placeOrderSummaryBtn.disabled = false;
          return;
        }

        try {
          // Step 1: Call landingAddToCart to add product to cart, set shipping method, and save addresses
          const token = document.querySelector('meta[name="_token"]')?.getAttribute('content');
          const addToCartForm = document.getElementById('add-to-cart-form');
          const formData = new FormData(addToCartForm);
          
          // Add shipping method and customer/guest ID to the landingAddToCart request
          formData.append('shipping_method_id', shippingMethodId);
          if (landingCustomerId) {
            formData.append('customer_id', landingCustomerId);
          } else if (landingGuestId) {
            formData.append('guest_id', landingGuestId);
          }
          
          // Add shipping address fields
          formData.append('shipping_name', ship_name);
          formData.append('shipping_phone', ship_phone);
          formData.append('shipping_address', ship_address);
          formData.append('shipping_city', ship_city);
          formData.append('shipping_postcode', ship_postcode);
          
          // Add billing address fields
          const same = document.getElementById('sameAsShipping')?.checked;
          formData.append('billing_same_as_shipping', same ? '1' : '0');
          if (!same) {
            const bill_name = (document.getElementById('bill_name')?.value || ship_name).trim();
            const bill_phone = (document.getElementById('bill_phone')?.value || ship_phone).trim();
            const bill_address = (document.getElementById('bill_address')?.value || ship_address).trim();
            const bill_city = (document.getElementById('bill_city')?.value || ship_city).trim();
            const bill_postcode = (document.getElementById('bill_postcode')?.value || ship_postcode).trim();
            formData.append('billing_name', bill_name);
            formData.append('billing_phone', bill_phone);
            formData.append('billing_address', bill_address);
            formData.append('billing_city', bill_city);
            formData.append('billing_postcode', bill_postcode);
          }
          
          // Show loading message
          if (typeof toastr !== 'undefined') {
            toastr.info('{{ translate("Adding to cart...") }}');
          }
          
          const addToCartRes = await fetch(landingAddToCartUrl, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData,
            credentials: 'same-origin'
          });
          
          const addToCartData = await addToCartRes.json();
          
          // Check if product is already in cart (use flag from backend or check message)
          const isAlreadyInCart = addToCartData.already_in_cart === true || 
            (addToCartData.status === 0 && 
             (addToCartData.message?.toLowerCase().includes('already') || 
              addToCartData.message?.toLowerCase().includes('added')));
          
          // If product is not already in cart and add failed, show error
          if (!isAlreadyInCart && (!addToCartRes.ok || addToCartData.status === 0)) {
            const errorMsg = addToCartData.message || '{{ translate("Failed to add product to cart") }}';
            if (typeof toastr !== 'undefined') {
              toastr.error(errorMsg);
            } else {
              alert(errorMsg);
            }
            placeOrderSummaryBtn.disabled = false;
            return;
          }
          
          // Note: Shipping method is already set by landingAddToCart for both new and existing cart
          // But if backend didn't set it (shouldn't happen), we can set it here as fallback
          if (isAlreadyInCart && !addToCartData.cart_group_id) {
            // Fallback: Set shipping method via set-shipping-method endpoint
            const setShipEl = document.getElementById('landing-set-shipping-url');
            const setShipUrl = setShipEl?.dataset.url;
            if (setShipUrl && shippingMethodId) {
              try {
                const url = `${setShipUrl}?id=${encodeURIComponent(shippingMethodId)}&cart_group_id=all_cart_group`;
                await fetch(url, { 
                  method: 'GET', 
                  headers: { 'X-Requested-With': 'XMLHttpRequest' }, 
                  credentials: 'same-origin' 
                });
              } catch (e) {
                console.warn('Failed to set shipping method for existing cart:', e);
              }
            }
          }
          
          // Step 2: Wait a moment for cart/shipping to be fully saved
          await new Promise(resolve => setTimeout(resolve, 500));
          
          // Step 3: Show success message and redirect to checkout-complete to place order
          if (typeof toastr !== 'undefined') {
            toastr.success('{{ translate("Product added to cart successfully") }}');
          }
          
          // Redirect to checkout-complete page to place the order
          // Address IDs are already stored in session by backend
          // Payment method is passed as query parameter (required by checkout_complete)
          const redirectUrl = new URL(checkoutCompleteUrl, window.location.origin);
          redirectUrl.searchParams.set('payment_method', paymentMethod);
          
          // Optional: Also pass address IDs as query parameters for visibility
          if (addToCartData.address_id) {
            redirectUrl.searchParams.set('address_id', addToCartData.address_id);
          }
          if (addToCartData.billing_address_id) {
            redirectUrl.searchParams.set('billing_address_id', addToCartData.billing_address_id);
          }
          
          window.location.href = redirectUrl.toString();
          
        } catch (e) {
          console.error('Error in place order flow:', e);
          if (typeof toastr !== 'undefined') {
            toastr.error('{{ translate("An error occurred. Please try again.") }}');
          } else {
            alert('{{ translate("An error occurred. Please try again.") }}');
          }
          placeOrderSummaryBtn.disabled = false;
        }
      });
    }

    if (sizeGuideBtn) {
      sizeGuideBtn.addEventListener('click', () => {
        alert('Stylist chat not yet connected. Hook this button to your preferred chat widget.');
      });
    }

    // We manage price locally on this page, no dependency on global variant pricing
    state.quantity = parseInt(document.getElementById('qty')?.value || '1', 10) || 1;
    updateSummary();

    // Color → image focus
    document.querySelectorAll('.focus-preview-image-by-color').forEach(lbl => {
      lbl.addEventListener('click', () => {
        const key = lbl.dataset.key;
        const thumb = document.getElementById('preview-img' + key);
        if (thumb && mainImage) {
          mainImage.src = thumb.dataset.src || thumb.src;
        }
        try { getVariantPrice(); } catch(e) {}
        updateSummary();
      });
    });

    // Quantity increment/decrement + direct input change (local state only)
    document.querySelectorAll('.lp-btn-number').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        const type = btn.dataset.type;
        const field = btn.dataset.field;
        const input = document.querySelector(`input[name="${field}"]`);
        if (!input) return;
        let currentVal = parseInt(input.value || '0', 10);
        const min = parseInt(input.getAttribute('min') || '1', 10);
        if (type === 'minus') currentVal = Math.max(min, currentVal - 1);
        if (type === 'plus') currentVal = currentVal + 1;
        input.value = currentVal;
        state.quantity = currentVal;
        updateSummary();
      });
    });
    const qtyInput = document.getElementById('qty');
    if (qtyInput) {
      ['change','input','keyup'].forEach(ev => qtyInput.addEventListener(ev, () => {
        state.quantity = parseInt(qtyInput.value || '1', 10) || 1;
        updateSummary();
      }));
    }

    // Payment method selection: local-only (no network). Just keep selection state.
    const paymentHidden = document.getElementById('payment_method');
    const paymentOptions = document.querySelectorAll('.payment-option');
    if (paymentOptions.length) {
      paymentOptions.forEach(opt => {
        opt.addEventListener('click', () => {
          paymentOptions.forEach(option => {
            option.classList.remove('border-blue-500', 'bg-blue-50', 'shadow-[0_0_0_2px_rgba(15,111,232,0.15)]', 'dark:border-blue-400', 'dark:bg-blue-950/30');
          });
            opt.classList.add('border-blue-500', 'bg-blue-50', 'shadow-[0_0_0_2px_rgba(15,111,232,0.15)]', 'dark:border-blue-400', 'dark:bg-blue-950/30');
          const val = opt.dataset.value || '';
          if (paymentHidden) {
            paymentHidden.value = val;
            // fire a change event in case other code listens for it
            const evt = new Event('change', { bubbles: true });
            paymentHidden.dispatchEvent(evt);
          }
          state.paymentMethod = val;
        });
      });
      // initialize state from hidden input
      if (paymentHidden && paymentHidden.value) {
        state.paymentMethod = paymentHidden.value;
      }
    }

    // Initial price compute for summary subtotal
    setTimeout(() => {
      subtotal = state.unitPrice * state.quantity;
      updateSummary();
    }, 200);
  });
</script>
@endpush
