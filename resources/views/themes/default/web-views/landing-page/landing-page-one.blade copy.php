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

    <link rel="stylesheet" href="{{asset('assets/front-end/css/product-details.css')}}"/>
    <style>
        body {
            background: #f5f7fb;
        }

        main {
            /* max-width: 1320px; */
            margin-inline: auto;
            padding-inline: clamp(1rem, 4vw, 2.5rem);
        }

        .hero {
            background: linear-gradient(135deg, rgba(15, 111, 232, 0.08), rgba(249, 117, 0, 0.08));
            border-radius: 32px;
            padding: clamp(1.5rem, 3vw, 2.5rem);
            box-shadow: 0 20px 50px rgba(25, 40, 72, 0.08);
            position: relative;
            overflow: hidden;
        }

        .hero::after,
        .hero::before {
            content: '';
            position: absolute;
            inset: 0 auto auto 0;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(15, 111, 232, 0.25) 0%, transparent 70%);
            filter: blur(10px);
            z-index: 0;
        }

        .hero::after {
            left: auto;
            right: -60px;
            bottom: -60px;
            background: radial-gradient(circle, rgba(250, 177, 5, 0.25) 0%, transparent 70%);
        }

        .hero > * {
            position: relative;
            z-index: 1;
        }

        .gallery {
            background: #0f6fe80d;
            border-radius: 24px;
            padding: 1.5rem;
            min-height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 0 0 1px rgba(15, 111, 232, 0.08);
        }

        .gallery img {
            max-height: 380px;
            object-fit: cover;
            transition: transform .4s ease, opacity .3s ease;
        }

        .gallery img.image-fade {
            opacity: .6;
            transform: scale(.98);
        }

        .thumbs img {
            width: 74px;
            height: 74px;
            object-fit: cover;
            border-radius: 14px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all .3s ease;
            background: #ffffff;
            box-shadow: 0 10px 25px rgba(34, 41, 47, 0.08);
        }

        .thumbs img.active,
        .thumbs img:hover {
            border-color: #0f6fe8;
            transform: translateY(-3px);
        }

        #productName {
            font-weight: 700;
            font-size: clamp(1.5rem, 2.2vw, 2.25rem);
        }

        .hero-meta {
            background: #ffffff;
            border-radius: 18px;
            padding: 1rem 1.25rem;
            box-shadow: 0 12px 32px rgba(17, 24, 39, 0.08);
            margin: 1.5rem 0;
        }

        .hero-meta .stat {
            text-align: center;
        }

        .hero-meta .stat strong {
            display: block;
            font-size: 1.4rem;
            color: #0f6fe8;
        }

        .price {
            font-size: 2rem;
            font-weight: 600;
        }

        .badge-feature {
            background: rgba(15, 111, 232, 0.1);
            color: #0f6fe8;
            padding: .45rem .9rem;
            border-radius: 999px;
            margin-right: .5rem;
            margin-bottom: .5rem;
            font-size: .9rem;
        }

        .btn-lg {
            border-radius: 999px;
            padding-inline: 1.75rem;
        }

        /* Related Products Section */
        .related-products-section {
            padding: 2rem 0;
        }

        /* Custom width for 80% - Bootstrap compatible */
        @media (min-width: 992px) {
            .col-lg-10.related-products-section {
                flex: 0 0 80%;
                max-width: 80%;
            }
        }

        .related-products-section h4 {
            color: #2c3e50;
            font-size: 1.75rem;
        }

        .related-product-wrapper {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .related-product-wrapper:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(15, 111, 232, 0.15);
        }

        /* Trust Badges Section */
        .trust-badges-section {
            padding: 3rem 0;
            background: linear-gradient(135deg, rgba(15, 111, 232, 0.03) 0%, rgba(4, 210, 156, 0.03) 100%);
            border-radius: 24px;
            margin: 2rem 0;
        }

        .trust-badge-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .trust-badge-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0f6fe8, #04d29c);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .trust-badge-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 50px rgba(15, 111, 232, 0.2);
            border-color: rgba(15, 111, 232, 0.2);
        }

        .trust-badge-card:hover::before {
            transform: scaleX(1);
        }

        .trust-icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #0f6fe8 0%, #04d29c 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(15, 111, 232, 0.3);
            transition: all 0.4s ease;
        }

        .trust-badge-card:hover .trust-icon-wrapper {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 12px 30px rgba(15, 111, 232, 0.4);
        }

        .trust-icon-wrapper i {
            font-size: 2rem;
            color: #ffffff;
        }

        .trust-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.75rem;
        }

        .trust-description {
            font-size: 0.95rem;
            color: #6c757d;
            line-height: 1.6;
            margin: 0;
        }

        @media (max-width: 768px) {
            .trust-badge-card {
                padding: 2rem 1.5rem;
                margin-bottom: 1.5rem;
            }

            .trust-icon-wrapper {
                width: 70px;
                height: 70px;
            }

            .trust-icon-wrapper i {
                font-size: 1.75rem;
            }

            .related-products-section h4 {
                font-size: 1.5rem;
            }
        }

        .reviews .progress-bar {
            background: linear-gradient(90deg, #0f6fe8, #04d29c);
        }

        .form-section {
            background: #ffffff;
            border-radius: 24px;
            padding: clamp(1.5rem, 3vw, 2rem);
            box-shadow: 0 20px 40px rgba(24, 39, 75, 0.12);
        }

        .form-section h5, .form-section h6 {
            font-weight: 600;
        }

        .checkout-actions {
            border: 1px solid rgba(15, 111, 232, 0.15);
        }

        .related-products .card {
            border: none;
            border-radius: 18px;
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .related-products .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(27, 38, 62, 0.15);
        }

        .floating-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #0f6fe8;
            color: #fff;
            border-radius: 20px;
            padding: 1rem 1.5rem;
            margin-top: 2.5rem;
            box-shadow: 0 20px 30px rgba(15, 111, 232, 0.35);
        }

        .floating-cta p {
            margin: 0;
        }

        @media (max-width: 991px) {
            .hero {
                border-radius: 24px;
            }

            .form-section {
                margin-top: 2rem;
            }

            .floating-cta {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }

        @media (max-width: 575px) {
            .thumbs {
                gap: .75rem;
            }

            .thumbs img {
                width: 64px;
                height: 64px;
            }
        }

        /* Payment option active state */
        .payment-option.active {
            border-color: #0f6fe8 !important;
            box-shadow: 0 0 0 2px rgba(15, 111, 232, 0.15);
            background-color: #f5f9ff;
        }
    </style>
@endpush

@section('content')

<main class="row g-4 mt-4">
    <div class="col-lg-7">
      <div class="hero">
        {{-- Hidden hook for product context (controller can pass $productId or use query ?product_id=) --}}
        <span id="landing-product-id" data-id="{{ $productId ?? request()->get('product_id') }}"></span>
        <span id="landing-product-slug" data-slug="{{ $productSlug ?? request()->get('slug') }}"></span>
        <span id="landing-offline-complete-url" data-url="{{ route('offline-payment-checkout-complete') }}"></span>
        <span id="landing-checkout-complete-url" data-url="{{ route('checkout-complete') }}"></span>
        <span id="landing-order-complete-url" data-url="{{ route('order-placed') }}"></span>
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
            $primaryImage = isset($product)
                ? getValidImage(path: 'storage/app/public/product/'.($images[0] ?? $product->thumbnail), type: 'product')
                : asset('assets/front-end/img/placeholder.png');
        @endphp
        <div class="row g-3">
          <div class="col-md-6">
            <div class="gallery text-center mb-3">
              <img id="mainImage" src="{{ $primaryImage }}" alt="{{ $product->name ?? 'Product' }}" class="img-fluid rounded">
            </div>
            <div class="d-flex thumbs justify-content-center" id="thumbs">
              @if(count($images) > 0)
                  @foreach($images as $idx => $img)
                      @php
                          $src = getValidImage(path: 'storage/app/public/product/'.$img, type: 'product');
                      @endphp
                      <img id="preview-img{{ $idx }}" src="{{ $src }}" data-src="{{ $src }}" class="me-2 {{ $idx===0?'active':'' }}" alt="{{ $product->name }} {{ $idx+1 }}">
                  @endforeach
              @else
                  @php $thumb = isset($product) ? getValidImage(path: 'storage/app/public/product/'.$product->thumbnail, type: 'product') : asset('assets/front-end/img/placeholder.png'); @endphp
                  <img id="preview-img0" src="{{ $thumb }}" data-src="{{ $thumb }}" class="me-2 active" alt="{{ $product->name ?? 'Product' }}">
              @endif
            </div>
          </div>

          <div class="col-md-6">
            <h2 id="productName">{{ $product->name ?? 'Product' }}</h2>
            @php
                $__unit = (float)($product->unit_price ?? 0);
                $__disc = (float)($product->discount ?? 0);
                $__unit_after_disc = $__unit - ($product->discount_type === 'percent' ? ($__unit * $__disc / 100.0) : $__disc);
                if ($__unit_after_disc < 0) $__unit_after_disc = 0;
            @endphp
            <span id="landing-unit-price" data-value="{{ $__unit_after_disc }}" class="d-none"></span>

            <div class="d-flex align-items-center mb-2">
              <div class="me-3">
                @if(isset($product) && $product->product_type == 'physical')
                    @if($product->current_stock > 0)
                        <span class="badge bg-success">{{ translate('In_stock') }}</span>
                    @else
                        <span class="badge bg-danger">{{ translate('Out_of_stock') }}</span>
                    @endif
                @endif
              </div>

              <div class="me-3">
                <div class="star-rating" title="{{ $overallRating[0] }}/5">
                    @for($inc=1;$inc<=5;$inc++)
                        @if ($inc <= (int)$overallRating[0])
                            ★
                        @elseif ($overallRating[0] != 0 && $inc <= (int)$overallRating[0] + 1.1 && $overallRating[0] > ((int)$overallRating[0]))
                            ☆
                        @else
                            ☆
                        @endif
                    @endfor
                    <small class="text-muted">({{ number_format($overallRating[0],1) }})</small>
              </div>
              </div>
              <div class="text-muted">{{ $product->reviews_count ?? count($product->reviews ?? []) }} {{ translate('reviews') }}</div>
            </div>

            <p class="lead text-muted">
                {!! Str::limit($product->details, 220) !!}
            </p>


            <div class="mb-3">
              <div class="price">
                  {!! isset($product) ? getPriceRangeWithDiscount(product: $product) : '' !!}
              </div>
            </div>

            <form id="add-to-cart-form" class="mb-3">
                @csrf
                <input type="hidden" name="id" value="{{ $product->id ?? '' }}">

                @if(isset($product) && count(json_decode($product->colors ?? '[]')) > 0)
                    <div class="flex-start align-items-center mb-3">
                        <div class="product-description-label m-0 text-dark font-bold">{{translate('color')}} :</div>
                        <div class="ms-2">
                            <ul class="list-inline checkbox-color mb-0 flex-start ms-2 ps-0">
                                @foreach (json_decode($product->colors) as $key => $color)
                                    @php $colorKey = str_replace('#','',$color); @endphp
                                    <li>
                                        <input type="radio" id="{{ $product->id }}-color-{{ $colorKey }}"
                                               name="color" value="{{ $color }}" @if($key==0) checked @endif>
                                        <label style="background: {{ $color }};"
                                               class="focus-preview-image-by-color"
                                               for="{{ $product->id }}-color-{{ $colorKey }}"
                                               data-key="{{ $key }}">
                                            <span class="outline"></span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
            </div>
                    </div>
                @endif

                @if(isset($product) && $product->choice_options)
                    @foreach (json_decode($product->choice_options) as $key => $choice)
                        <div class="row flex-start mx-0 align-items-center">
                            <div class="product-description-label text-dark font-bold {{ Session::get('direction') === 'rtl' ? 'pl-2' : 'pr-2' }} text-capitalize mb-2">{{ $choice->title }} :</div>
                            <div>
                                <div class="list-inline checkbox-alphanumeric checkbox-alphanumeric--style-1 mb-0 mx-1 flex-start row ps-0">
                                    @foreach ($choice->options as $index => $option)
                                        <div>
                                            <div class="for-mobile-capacity">
                                                <input type="radio" id="{{ $choice->name }}-{{ $option }}" name="{{ $choice->name }}" value="{{ $option }}" @if($index==0) checked @endif>
                                                <label class="__text-12px" for="{{ $choice->name }}-{{ $option }}">{{ $option }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                <div class="mt-4">
                    <label for="qty" class="form-label">{{ translate('quantity') }}</label>
                    <div class="d-flex align-items-center gap-2 quantity-box">
                        <button class="btn lp-btn-number btn-outline-primary btn-text-lg" type="button" data-type="minus" data-field="quantity" style="font-size:26px; line-height:1; width:44px; height:44px; display:flex; align-items:center; justify-content:center;">-</button>
                        <input id="qty" name="quantity" type="number"
                               value="{{ $product->minimum_order_qty ?? 1 }}"
                               min="{{ $product->minimum_order_qty ?? 1 }}"
                               class="form-control cart-qty-field text-center" style="width:120px; color:#000 !important; -webkit-text-fill-color:#000; background:#fff; opacity:1;" readonly>
                        <button class="btn lp-btn-number btn-outline-primary btn-text-lg" type="button" data-type="plus" data-field="quantity" style="font-size:26px; line-height:1; width:44px; height:44px; display:flex; align-items:center; justify-content:center;">+</button>
                    </div>
            </div>

                <div id="chosen_price_div" class="mt-3">
                    <div class="d-flex justify-content-start align-items-center">
                        <div class="product-description-label text-dark font-bold text-capitalize">
                            <strong>{{translate('total_price')}}</strong> :
                        </div>
                        &nbsp; <strong id="chosen_price" class="text-base"></strong>
                        <small class="ms-2 font-regular">
                            (<small>{{translate('tax')}} : </small>
                            <small id="set-tax-amount"></small>)
                        </small>
                    </div>
                </div>
            </form>

            <div class="mb-3 d-flex gap-2">
              <button type="button" class="btn btn-primary btn-lg action-buy-now-this-product">Buy Now</button>
              <button type="button" class="btn btn-outline-primary btn-lg action-add-to-cart-form">Add to Cart</button>
            </div>
          </div>
        </div>

        <!-- Overview and Reviews Section with Tabs -->
        <div class="mt-4">
          <div class="row">
            <div class="col-12">
              <style>
                h2,h3{font-family:"Trebuchet MS", sans-serif;
                    font-size: 20px;
                    font-weight: bold
                }
                p{font-weight: 600}
                table{width:100%}
              </style>
              <div class="px-4 pb-3 mb-3 mr-0 mr-md-2 bg-white __review-overview __rounded-10 pt-3">
                <ul class="nav nav-tabs nav--tabs d-flex justify-content-center mt-3" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link __inline-27 active" href="#overview" data-toggle="tab" role="tab">
                      {{translate('overview')}}
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link __inline-27" href="#reviews" data-toggle="tab" role="tab">
                      {{translate('reviews')}}
                    </a>
                  </li>
                </ul>
                <div class="tab-content px-lg-3">
                  <!-- Overview Tab -->
                  <div class="tab-pane fade show active text-justify" id="overview" role="tabpanel">
                    <div class="row pt-2 specification">
                      @if($product->video_url != null && (str_contains($product->video_url, "youtube.com/embed/")))
                        <div class="col-12 mb-4">
                          <iframe width="420" height="315" src="{{$product->video_url}}"></iframe>
                        </div>
                      @endif
                      
                      @if ($product['details'])
                        <div class="text-body col-lg-12 col-md-12 overflow-scroll fs-13 text-justify a_link">
                          {!! $product['details'] !!}
                        </div>
                      @endif
                    </div>
                    @if (!$product['details'] && ($product->video_url == null || !(str_contains($product->video_url, "youtube.com/embed/"))))
                      <div>
                        <div class="text-center text-capitalize">
                          <img class="mw-90" src="{{asset('assets/front-end/img/icons/nodata.svg')}}" alt="">
                          <p class="text-capitalize mt-2">
                            <small>{{translate('product_details_not_found')}}!</small>
                          </p>
                        </div>
                      </div>
                    @endif
                  </div>

                  <!-- Reviews Tab -->
                  <div class="tab-pane fade" id="reviews" role="tabpanel">
                    @php
                      $reviewsCount = isset($productReviews) ? $productReviews->total() : (isset($product->reviews) ? count($product->reviews) : 0);
                      $overallRating = $overallRating ?? [0, 0];
                      $rating = $rating ?? [0, 0, 0, 0, 0];
                    @endphp
                    
                    @if($reviewsCount == 0 && (!isset($product->reviews) || count($product->reviews) == 0))
                      <div>
                        <div class="text-center text-capitalize">
                          <img class="mw-100" src="{{asset('assets/front-end/img/icons/empty-review.svg')}}" alt="">
                          <p class="text-capitalize">
                            <small>{{translate('No_review_given_yet')}}!</small>
                          </p>
                        </div>
                      </div>
                    @else
                      <div class="row pt-2 pb-3">
                        <div class="col-lg-4 col-md-5">
                          <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-12 d-flex justify-content-center align-items-center">
                              <h2 class="overall_review mb-2 __inline-28">
                                {{$overallRating[0]}}
                              </h2>
                            </div>
                            <div class="d-flex justify-content-center align-items-center star-rating">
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
                            <div class="col-12 d-flex justify-content-center align-items-center mt-2">
                              <span class="text-center">
                                {{$reviewsCount}} {{translate('ratings')}}
                              </span>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-8 col-md-7 pt-sm-3 pt-md-0">
                          <div class="d-flex align-items-center mb-2 font-size-sm">
                            <div class="__rev-txt">
                              <span class="d-inline-block align-middle text-body">{{translate('excellent')}}</span>
                            </div>
                            <div class="w-0 flex-grow">
                              <div class="progress text-body __h-5px">
                                <div class="progress-bar web--bg-primary" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[0] != 0 && $overallRating[1] != 0) ? ($rating[0] / $overallRating[1]) * 100 : (0); ?>%;"
                                     aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                              </div>
                            </div>
                            <div class="col-1 text-body">
                              <span class="{{Session::get('direction') === "rtl" ? 'mr-3 float-left' : 'ml-3 float-right'}}">
                                {{$rating[0]}}
                              </span>
                            </div>
                          </div>

                          <div class="d-flex align-items-center mb-2 text-body font-size-sm">
                            <div class="__rev-txt">
                              <span class="d-inline-block align-middle">{{translate('good')}}</span>
                            </div>
                            <div class="w-0 flex-grow">
                              <div class="progress __h-5px">
                                <div class="progress-bar web--bg-primary" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[1] != 0 && $overallRating[1] != 0) ? ($rating[1] / $overallRating[1]) * 100 : (0); ?>%; background-color: #a7e453;"
                                     aria-valuenow="27" aria-valuemin="0" aria-valuemax="100"></div>
                              </div>
                            </div>
                            <div class="col-1">
                              <span class="{{Session::get('direction') === "rtl" ? 'mr-3 float-left' : 'ml-3 float-right'}}">
                                {{$rating[1]}}
                              </span>
                            </div>
                          </div>

                          <div class="d-flex align-items-center mb-2 text-body font-size-sm">
                            <div class="__rev-txt">
                              <span class="d-inline-block align-middle">{{translate('average')}}</span>
                            </div>
                            <div class="w-0 flex-grow">
                              <div class="progress __h-5px">
                                <div class="progress-bar web--bg-primary" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[2] != 0 && $overallRating[1] != 0) ? ($rating[2] / $overallRating[1]) * 100 : (0); ?>%; background-color: #ffda75;"
                                     aria-valuenow="17" aria-valuemin="0" aria-valuemax="100"></div>
                              </div>
                            </div>
                            <div class="col-1">
                              <span class="{{Session::get('direction') === "rtl" ? 'mr-3 float-left' : 'ml-3 float-right'}}">
                                {{$rating[2]}}
                              </span>
                            </div>
                          </div>

                          <div class="d-flex align-items-center mb-2 text-body font-size-sm">
                            <div class="__rev-txt">
                              <span class="d-inline-block align-middle">{{translate('below_Average')}}</span>
                            </div>
                            <div class="w-0 flex-grow">
                              <div class="progress __h-5px">
                                <div class="progress-bar web--bg-primary" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[3] != 0 && $overallRating[1] != 0) ? ($rating[3] / $overallRating[1]) * 100 : (0); ?>%; background-color: #fea569;"
                                     aria-valuenow="9" aria-valuemin="0" aria-valuemax="100"></div>
                              </div>
                            </div>
                            <div class="col-1">
                              <span class="{{Session::get('direction') === "rtl" ? 'mr-3 float-left' : 'ml-3 float-right'}}">
                                {{$rating[3]}}
                              </span>
                            </div>
                          </div>

                          <div class="d-flex align-items-center text-body font-size-sm">
                            <div class="__rev-txt">
                              <span class="d-inline-block align-middle">{{translate('poor')}}</span>
                            </div>
                            <div class="w-0 flex-grow">
                              <div class="progress __h-5px">
                                <div class="progress-bar web--bg-primary" role="progressbar"
                                     style="width: <?php echo $widthRating = ($rating[4] != 0 && $overallRating[1] != 0) ? ($rating[4] / $overallRating[1]) * 100 : (0); ?>%;"
                                     aria-valuenow="4" aria-valuemin="0" aria-valuemax="100"></div>
                              </div>
                            </div>
                            <div class="col-1">
                              <span class="{{Session::get('direction') === "rtl" ? 'mr-3 float-left' : 'ml-3 float-right'}}">
                                {{$rating[4]}}
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="row pb-4 mb-3">
                        <div class="__inline-30">
                          <span class="text-capitalize">{{ translate('Product_review') }}</span>
                        </div>
                      </div>
                    @endif

                    <div class="row pb-4">
                      <div class="col-12" id="product-review-list">
                        @include('web-views.partials._product-reviews')
                      </div>

                      @if(isset($product->reviews) && count($product->reviews) > 2)
                        <div class="col-12">
                          <div class="card-footer d-flex justify-content-center align-items-center">
                            <button class="btn text-white view_more_button web--bg-primary">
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
    </div>

    <div class="col-lg-5">
      <div class="form-section">
        <h5 class="mb-3">Checkout</h5>

        <form id="checkoutForm">
          <div class="mb-3">
            <label class="form-label">Shipping Address</label>
            <input type="text" class="form-control mb-2" id="ship_name" placeholder="Full name" value="">
            <input type="text" class="form-control mb-2" id="ship_phone" placeholder="Phone" value="">
            <input type="text" class="form-control mb-2" id="ship_address" placeholder="Address line" value="">
            <input type="text" class="form-control mb-2" id="ship_city" placeholder="City" value="">
            <input type="text" class="form-control mb-2" id="ship_postcode" placeholder="Postal code" value="">
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" value="" id="sameAsShipping" checked>
            <label class="form-check-label" for="sameAsShipping">Billing address same as shipping</label>
          </div>

          <div id="billingSection" style="display:none">
            <label class="form-label">Billing Address</label>
            <input type="text" class="form-control mb-2" id="bill_name" placeholder="Full name">
            <input type="text" class="form-control mb-2" id="bill_phone" placeholder="Phone">
            <input type="text" class="form-control mb-2" id="bill_address" placeholder="Address line">
            <input type="text" class="form-control mb-2" id="bill_city" placeholder="City">
            <input type="text" class="form-control mb-2" id="bill_postcode" placeholder="Postal code">
          </div>

          <hr>
          <h6>Choose Shipping Method</h6>
          @php($selectedShippingMethodId = $selectedShippingMethodId ?? 0)
          <div class="mb-3">
              <select id="deliverySelect" class="form-control">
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



          <hr>
          <h6>Payment Method</h6>
          <div class="mb-3">
            <input type="hidden" name="payment" id="payment_method" value="{{ (isset($cash_on_delivery['status']) && $cash_on_delivery['status']) ? 'cash_on_delivery' : '' }}">

            @if(isset($cash_on_delivery['status']) && $cash_on_delivery['status'])
              <div class="payment-option p-2 mb-2 border rounded {{ (isset($cash_on_delivery['status']) && $cash_on_delivery['status']) ? 'active' : '' }}"
                   data-value="cash_on_delivery"
                   style="cursor:pointer; user-select:none;">
                <div class="d-flex align-items-center justify-content-between">
                  <span>{{ translate('cash_on_Delivery') }}</span>
                  <span class="badge bg-secondary">{{ translate('COD') }}</span>
            </div>
            </div>
            @endif

            @if(isset($digital_payment['status']) && $digital_payment['status'] == 1 && isset($payment_gateways_list))
              @foreach ($payment_gateways_list as $gateway)
                <?php
                  $title = $gateway->additional_data && json_decode($gateway->additional_data)->gateway_title != null
                      ? json_decode($gateway->additional_data)->gateway_title
                      : str_replace('_',' ',$gateway->key_name);
                ?>
                <div class="payment-option p-2 mb-2 border rounded"
                     data-value="{{ $gateway->key_name }}"
                     style="cursor:pointer; user-select:none;">
                  <div class="d-flex align-items-center justify-content-between">
                    <span class="text-capitalize">{{ $title }}</span>
                    <span class="badge bg-light text-dark">{{ str_replace('_',' ',$gateway->key_name) }}</span>
            </div>
                </div>
              @endforeach
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label">Order Note (optional)</label>
            <textarea class="form-control" rows="2" placeholder="Delivery instructions, etc."></textarea>
          </div>
        </form>
      </div>

      <div class="mt-3 p-3 form-section checkout-actions">
        <h6>Order Summary</h6>
        <div class="d-flex justify-content-between"><div>Subtotal</div><div id="summarySubtotal"> {{ webCurrencyConverter(amount: 0) }}</div></div>
        <div class="d-flex justify-content-between"><div>Delivery</div><div id="summaryDelivery">{{ webCurrencyConverter(amount: 60) }}</div></div>
        <div class="d-flex justify-content-between fw-bold mt-2"><div>Total</div><div id="summaryTotal"> {{ webCurrencyConverter(amount: 0) }}</div></div>
        <div class="mt-3">
          <button type="button" class="btn btn-primary btn-lg w-100" id="placeOrderSummary">Place Order</button>
        </div>
      </div>

    </div>

    <!-- Related Products Section -->
    @if(isset($relatedProducts) && count($relatedProducts) > 0)
    <div class="col-lg-12 related-products-section mt-5 mb-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
          <h4 class="fw-bold mb-2">{{ translate('similar_products') }}</h4>
          <p class="text-muted mb-0 small">Discover more products you might like</p>
      </div>
        <a href="{{ route('products') }}" class="btn btn-outline-primary btn-sm">
          {{ translate('view_all') }} <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
      <div class="row g-4">
        @foreach($relatedProducts as $relatedProduct)
          <div class="col-4 col-md-3 col-lg-2">
            <div class="related-product-wrapper">
              @include('web-views.partials._inline-single-product',['product'=>$relatedProduct,'decimal_point_settings'=>$decimal_point_settings ?? 0])
            </div>
          </div>
        @endforeach
      </div>
    </div>
    @endif

    <!-- Trust Badges Section -->
    <div class="col-lg-12 trust-badges-section mt-5 mb-4">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="trust-badge-card">
            <div class="trust-icon-wrapper">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h5 class="trust-title">Authentic Guarantee</h5>
            <p class="trust-description">Verified quality &amp; craftsmanship from trusted sources</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="trust-badge-card">
            <div class="trust-icon-wrapper">
              <i class="fas fa-exchange-alt"></i>
            </div>
            <h5 class="trust-title">Free Exchange</h5>
            <p class="trust-description">7 days easy swap - no questions asked</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="trust-badge-card">
            <div class="trust-icon-wrapper">
              <i class="fas fa-lock"></i>
            </div>
            <h5 class="trust-title">Secure Checkout</h5>
            <p class="trust-description">PCI compliant payments with encrypted transactions</p>
          </div>
        </div>
      </div>
    </div>

</main>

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

    if (thumbs.length && mainImage) {
      thumbs.forEach(img => {
        img.addEventListener('click', () => {
          thumbs.forEach(i => i.classList.remove('active'));
          img.classList.add('active');

          if (mainImage.dataset.current !== img.dataset.src) {
            mainImage.dataset.current = img.dataset.src;
            mainImage.classList.add('image-fade');
            mainImage.src = img.getAttribute('data-src');
            setTimeout(() => mainImage.classList.remove('image-fade'), 300);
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
        const landingAddToCartUrl = '{{ route("landing-add-to-cart") }}';
        const checkoutCompleteUrl = '{{ route("checkout-complete") }}';
        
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
          paymentOptions.forEach(o => o.classList.remove('active'));
          opt.classList.add('active');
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
