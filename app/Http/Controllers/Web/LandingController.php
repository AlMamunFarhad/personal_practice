<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartShipping;
use App\Models\Product;
use App\Models\Review;
// use App\Models\ShippingAddress;
// use App\Models\BillingAddress;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Utils\CartManager;
use App\Utils\Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// use App\Models\ShippingType;

class LandingController extends Controller
{
    public function show(string $slug, Request $request)
    {
        $product = Product::with(['reviews', 'tags'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        // Basic related products (same primary category if possible)
        $relatedProducts = collect();
        try {
            $categoryIds = json_decode($product->category_ids, true);
            $primaryCategoryId = is_array($categoryIds) && isset($categoryIds[0]['id']) ? $categoryIds[0]['id'] : null;
            $query = Product::active()->where('id', '!=', $product->id);
            if ($primaryCategoryId) {
                $query = $query->where('category_ids', 'LIKE', '%"id":'.$primaryCategoryId.'%');
            }
            $relatedProducts = $query->with('reviews')->take(8)->get();
        } catch (\Exception $e) {
            $relatedProducts = collect();
        }

        $decimalPointSettings = getWebConfig('decimal_point_settings');
        // Payment configs (reuse variables used by payment page)
        $cash_on_delivery = Helpers::get_business_settings('cash_on_delivery');
        $digital_payment = Helpers::get_business_settings('digital_payment');
        if (function_exists('payment_gateways')) {
            $payment_gateways_list = payment_gateways();
        } else {
            // Fallback: fetch gateways from settings like the helper does
            $payment_published_status = config('get_payment_publish_status');
            $payment_gateway_published_status = isset($payment_published_status[0]['is_published']) ? $payment_published_status[0]['is_published'] : 0;
            $payment_gateways_query = Setting::whereIn('settings_type', ['payment_config'])->where('is_active', 1);
            if ($payment_gateway_published_status == 1) {
                $payment_gateways_list = $payment_gateways_query->get();
            } else {
                $payment_gateways_list = $payment_gateways_query->whereIn('key_name', Helpers::default_payment_gateways())->get();
            }
        }
        // Calculate review ratings
        $overallRating = getOverallRating($product->reviews ?? []);
        $rating = getRating($product->reviews ?? []);

        // Get product reviews (first 2 for display)
        $productReviews = Review::where('product_id', $product->id)
            ->orderBy('id', 'desc')
            ->paginate(2);

        // $shippingMethod = Helpers::get_business_settings('shipping_method');

        // if ($shippingMethod=='inhouse_shipping'){
        //      $admin_shipping = \App\Models\ShippingType::where('seller_id', 0)->first();
        //     $shipping_type = isset($admin_shipping) == true ? $admin_shipping->shipping_type : 'order_wise';
        // }
        // else{
        //     if ($product->added_by == 'admin') {
        //         $admin_shipping = ShippingType::where('seller_id', 0)->first();
        //         $shipping_type = isset($admin_shipping) == true ? $admin_shipping->shipping_type : 'order_wise';
        //     } else {
        //         $seller_shipping = ShippingType::where('seller_id', $product->seller_id)->first();
        //         $shipping_type = isset($seller_shipping) == true ? $seller_shipping->shipping_type : 'order_wise';
        //     }
        // }

        /* ---------------- Shipping ---------------- */
        $shippingMethodType = Helpers::get_business_settings('shipping_method');
        $sellerId = $product->added_by === 'admin' ? 1 : $product->added_by;

        $shipping_methods = ShippingMethod::where('creator_type', 'admin')->where('status', 1)->where('creator_id', 1)->get();

        // dd($shipping_methods);

        $landingPageView = theme_view(
            'landing_page',
            'themes.'.theme_root_path().'.web-views.landing-page.landing-page-one'
        );

        return view($landingPageView, [
            'product' => $product,
            'productId' => $product->id,
            'productSlug' => $product->slug,
            'relatedProducts' => $relatedProducts,
            'decimal_point_settings' => $decimalPointSettings,
            'cash_on_delivery' => $cash_on_delivery,
            'digital_payment' => $digital_payment,
            'payment_gateways_list' => $payment_gateways_list,
            'shipping_methods' => $shipping_methods,
            'overallRating' => $overallRating,
            'rating' => $rating,
            'productReviews' => $productReviews,
        ]);
    }

    public function landingAddToCart(Request $request)
    {
        // Add product to cart
        $cartResponse = CartManager::add_to_cart($request);

        // Get user and guest ID
        $user = Helpers::get_customer($request);
        $guest_id = session('guest_id') ?? ($request->guest_id ?? 0);

        // Check if product is already in cart
        $isAlreadyInCart = ($cartResponse['status'] == 0 &&
            (stripos($cartResponse['message'] ?? '', 'already') !== false ||
             stripos($cartResponse['message'] ?? '', 'added') !== false));

        // Get cart (either newly created or existing)
        $cart = Cart::where([
            'product_id' => $request->id,
            'customer_id' => ($user == 'offline' ? $guest_id : $user->id),
            'is_guest' => ($user == 'offline' ? 1 : '0'),
        ])->latest()->first();

        // If product is not in cart and add failed, return error
        if (! $isAlreadyInCart && $cartResponse['status'] == 0) {
            return response()->json($cartResponse);
        }

        // If product is already in cart but we couldn't find the cart, return error
        if (! $cart) {
            return response()->json([
                'status' => 0,
                'message' => translate('cart_not_found'),
            ]);
        }

        $cart_group_id = $cart->cart_group_id;

        // Set shipping method if provided (works for both new and existing cart)
        if ($request->has('shipping_method_id') && $request->shipping_method_id) {
            $shipping_method = ShippingMethod::find($request->shipping_method_id);
            if ($shipping_method) {
                // Use the same pattern as SystemController::insert_into_cart_shipping
                $cart_shipping = CartShipping::where(['cart_group_id' => $cart_group_id])->first();
                if (! $cart_shipping) {
                    $cart_shipping = new CartShipping;
                }
                $cart_shipping->cart_group_id = $cart_group_id;
                $cart_shipping->shipping_method_id = $shipping_method->id;
                $cart_shipping->shipping_cost = $shipping_method->cost;
                $cart_shipping->save();
            }
        }

        // Save shipping and billing addresses if provided
        $address_id = null;
        $billing_address_id = null;

        if ($request->has('shipping_name') && $request->shipping_name) {
            // Save shipping address
            $address_id = DB::table('shipping_addresses')->insertGetId([
                'customer_id' => ($user == 'offline' ? $guest_id : ($user->id ?? null)),
                'is_guest' => ($user == 'offline' ? 1 : 0),
                'contact_person_name' => $request->shipping_name ?? '',
                'address_type' => 'Home', // Default address type
                'address' => $request->shipping_address ?? '',
                'city' => $request->shipping_city ?? '',
                'zip' => $request->shipping_postcode ?? $request->shipping_zip ?? '',
                'country' => $request->shipping_country ?? 'Bangladesh', // Default country
                'phone' => $request->shipping_phone ?? '',
                'email' => ($user == 'offline' ? ($request->shipping_email ?? null) : null),
                'latitude' => $request->shipping_latitude ?? null,
                'longitude' => $request->shipping_longitude ?? null,
                'is_billing' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Save billing address
            $billing_same_as_shipping = $request->billing_same_as_shipping ?? '1';

            if ($billing_same_as_shipping == '1' || $billing_same_as_shipping === true) {
                // Use same address for billing
                $billing_address_id = $address_id;
            } else {
                // Save separate billing address
                $billing_address_id = DB::table('shipping_addresses')->insertGetId([
                    'customer_id' => ($user == 'offline' ? $guest_id : ($user->id ?? null)),
                    'is_guest' => ($user == 'offline' ? 1 : 0),
                    'contact_person_name' => $request->billing_name ?? $request->shipping_name ?? '',
                    'address_type' => 'Home',
                    'address' => $request->billing_address ?? $request->shipping_address ?? '',
                    'city' => $request->billing_city ?? $request->shipping_city ?? '',
                    'zip' => $request->billing_postcode ?? $request->billing_zip ?? $request->shipping_postcode ?? '',
                    'country' => $request->billing_country ?? $request->shipping_country ?? 'Bangladesh',
                    'phone' => $request->billing_phone ?? $request->shipping_phone ?? '',
                    'email' => ($user == 'offline' ? ($request->billing_email ?? null) : null),
                    'latitude' => $request->billing_latitude ?? null,
                    'longitude' => $request->billing_longitude ?? null,
                    'is_billing' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Store address IDs in session (required for checkout-details - uses 'address_id' and 'billing_address_id')
            if ($address_id) {
                session()->put('address_id', $address_id);
            }
            if ($billing_address_id) {
                session()->put('billing_address_id', $billing_address_id);
            }
        }

        // Clear coupon session (same as regular add to cart)
        session()->forget('coupon_code');
        session()->forget('coupon_type');
        session()->forget('coupon_bearer');
        session()->forget('coupon_discount');
        session()->forget('coupon_seller_id');

        // Return response - if already in cart, return status 0 but with cart_group_id
        if ($isAlreadyInCart) {
            return response()->json([
                'status' => 0,
                'message' => $cartResponse['message'] ?? translate('already_added!'),
                'cart_group_id' => $cart_group_id,
                'already_in_cart' => true,
                'address_id' => $address_id,
                'billing_address_id' => $billing_address_id,
            ]);
        }

        // Return success response with cart_group_id and address IDs for frontend use
        return response()->json([
            'status' => 1,
            'message' => $cartResponse['message'] ?? translate('successfully_added!'),
            'cart_group_id' => $cart_group_id,
            'address_id' => $address_id,
            'billing_address_id' => $billing_address_id,
        ]);
    }
}
