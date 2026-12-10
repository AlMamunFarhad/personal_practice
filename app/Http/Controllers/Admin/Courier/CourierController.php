<?php
namespace App\Http\Controllers\Admin\Courier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Order;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;

class CourierController extends Controller
{
    public function sendCourier(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'courier_key' => 'required|string',
            'order_ids'   => 'required|json',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $orderIds   = json_decode($request->order_ids, true);
        $courierKey = $request->courier_key;

        if (empty($orderIds)) {
            Toastr::error(translate('please_select_at_least_one_order'));
            return back();
        }

        // Dynamically create service class name
        $serviceClass = '\\App\\Services\\Courier\\' . Str::studly($courierKey) . 'Service';
        if (!class_exists($serviceClass)) {
            Toastr::error(translate('invalid_courier'));
            return back()->with('error', translate('invalid_courier'));
        }

        $results = app($serviceClass)->send($orderIds);
        $successCount = collect($results)->where('success', true)->count();
        $failCount = count($results) - $successCount;

        $message = translate('Orders sent successfully:') . " {$successCount}, " .
                translate('Failed:') . " {$failCount}";

        $failedMessages = collect($results)
            ->filter(fn($r) => isset($r['success']) && $r['success'] === false)
            ->pluck('message')
            ->filter(fn($msg) => !empty($msg)) 
            ->values()
            ->all();

        if ($failCount > 0) { 
            if (!empty($failedMessages)) {
                $message .= ' - ' . implode('; ', $failedMessages);
            }
            Toastr::error($message);
        } else {
            Toastr::success($message);
        }
        return back()->with('success', $message)->with('results', $results);
       
    }


    public function getCourierStatus($orderId)
    {
        $order = Order::findOrFail($orderId);
        $deliveryKey = $order->delivery_service_name;

        $serviceClass = '\\App\\Services\\Courier\\' . ucfirst(camel_case($deliveryKey)) . 'Service';

        if (!class_exists($serviceClass)) {
            return response()->json([
                'error' => true,
                'message' => translate('invalid_courier')
            ]);
        }

        return response()->json(
            app($serviceClass)->fetchStatus($order->third_party_delivery_tracking_id)
        );
    }
}
