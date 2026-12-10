<?php

namespace App\Http\Controllers\Admin\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PathaoController extends Controller
{
    private function getAccessToken()
    {
        Log::info('Fetching access token from Pathao');
        $client = new Client();
        $response = $client->post(env('PATHAO_BASE_URL') . '/api/v1/issue-token', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'client_id' => env('PATHAO_CLIENT_ID'),
                'client_secret' => env('PATHAO_CLIENT_SECRET'),
                'username' => env('PATHAO_CLIENT_EMAIL'),
                'password' => env('PATHAO_CLIENT_PASSWORD'),
                'grant_type' => 'password',
            ],
        ]);

        $data = json_decode($response->getBody(), true);
        if ($response->getStatusCode() == 200) {
            Cache::put('pathao_access_token', $data['access_token'], $data['expires_in']);
            Log::info('Access token obtained successfully');
            return $data['access_token'];
        }

        Log::error('Failed to obtain access token', ['response' => $response->getBody()->getContents()]);
        throw new \Exception('Failed to obtain access token');
    }

    private function getCachedAccessToken()
    {
        if (Cache::has('pathao_access_token')) {
            Log::info('Using cached access token');
            return Cache::get('pathao_access_token');
        }

        return $this->getAccessToken();
    }

    private function getHeaders()
    {
        $accessToken = $this->getCachedAccessToken();
        return [
            'Authorization' => 'Bearer ' . $accessToken,
            'Accept' => 'application/json',
        ];
    }

    private function fetchFromPathaoApi($endpoint)
    {
        Log::info('Fetching data from Pathao API', ['endpoint' => $endpoint]);
        $client = new Client();
        $response = $client->get(env('PATHAO_BASE_URL') . $endpoint, [
            'headers' => $this->getHeaders(),
        ]);

        $data = json_decode($response->getBody(), true);
        Log::info('Data fetched from Pathao API', ['data' => $data]);
        return $data;
    }

    public function getCities()
    {
        return $this->fetchFromPathaoApi('/aladdin/api/v1/city-list');
    }

    public function getZones($cityId)
    {
        return $this->fetchFromPathaoApi("/aladdin/api/v1/cities/{$cityId}/zone-list");
    }

    public function getStores()
    {
        return $this->fetchFromPathaoApi('/aladdin/api/v1/store-list');
    }

    public function sendToPathao(Request $request)
    {
        $orderIds = $request->input('orders');
        Log::info('Sending orders to Pathao', ['orderIds' => $orderIds]);
        $client = new Client();
        $pathaoApiUrl = env('PATHAO_BASE_URL') . '/aladdin/api/v1/orders';

        foreach ($orderIds as $orderId) {
            $order = Order::find($orderId);
            $orderAddress = json_decode(json_encode($order['shipping_address_data']), true);

            if (!is_array($orderAddress)) {
                return response()->json(['success' => false, 'message' => 'Invalid order address format'], 400);
            }

            $cityId = $this->getCityId($orderAddress['city'], $this->getCities());
            $zoneId = $this->getZoneId($orderAddress['state'], $this->getZones($cityId));
            $storeId = $this->getStoreId(env('PATHAO_STORE_ID'), $this->getStores());

            $data = [
                'store_id' => $storeId,
                'recipient_name' => $orderAddress['contact_person_name'],
                'recipient_phone' => $orderAddress['phone'],
                'recipient_address' => $orderAddress['address'],
                'recipient_city' => $cityId,
                'recipient_zone' => $zoneId,
                'delivery_type' => 48, // Normal Delivery
                'item_type' => 2, // Parcel
                'item_quantity' => 1,
                'item_weight' => 1.0,
                'amount_to_collect' => $order->order_amount,
                // Add other necessary fields as required by Pathao API
            ];

            Log::info('Sending order data to Pathao', ['data' => $data]);

            try {
                $response = $client->post($pathaoApiUrl, [
                    'headers' => $this->getHeaders(),
                    'json' => $data,
                ]);

                $responseBody = json_decode($response->getBody(), true);
                if ($response->getStatusCode() != 200) {
                    Log::error('Failed to send order to Pathao', ['response' => $responseBody]);
                    return response()->json(['message' => 'Failed to send order to Pathao', 'error' => $responseBody], 500);
                }

                Log::info('Order sent to Pathao successfully', ['response' => $responseBody]);
            } catch (\GuzzleHttp\Exception\ClientException $e) {
                $responseBody = json_decode($e->getResponse()->getBody()->getContents(), true);
                Log::error('Validation error from Pathao', ['response' => $responseBody]);
                return response()->json(['message' => 'Validation error from Pathao', 'error' => $responseBody], 422);
            }
        }

        return response()->json([
            'success' => true,
            'message' => $data
        ], 200);
    }

    private function getCityId($cityName, $cities)
    {
        Log::info('Finding city ID', ['cityName' => $cityName, 'cities' => $cities]);
        foreach ($cities['data']['data'] as $city) {
            if (trim($city['city_name']) === trim($cityName)) {
                return $city['city_id'];
            }
        }
        Log::error('Invalid city name', ['cityName' => $cityName]);
        throw new \Exception('Invalid city name');
    }

    private function getZoneId($zoneName, $zones)
    {
        Log::info('Finding zone ID', ['zoneName' => $zoneName, 'zones' => $zones]);
        foreach ($zones['data']['data'] as $zone) {
            if (trim($zone['zone_name']) === trim($zoneName)) {
                return $zone['zone_id'];
            }
        }
        Log::error('Invalid zone name', ['zoneName' => $zoneName]);
        throw new \Exception('Invalid zone name');
    }

    private function getStoreId($storeId, $stores)
    {
        Log::info('Finding store ID', ['storeId' => $storeId, 'stores' => $stores]);
        foreach ($stores['data'] as $store) {
            if ($store['store_id'] == $storeId) {
                return $store['store_id'];
            }
        }
        Log::error('Invalid store ID', ['storeId' => $storeId]);
        throw new \Exception('Invalid store ID');
    }
}