<?php

namespace App\Http\Controllers\Admin\Courier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class CourierSettingsController extends Controller
{
    public function index(): View
    {
        $courierList = DB::table('addon_settings')
            ->where('settings_type', 'courier_setting')
            ->orderBy('created_at')
            ->get();
            // dd($courierList);
        return view('admin-views.business-settings.courier-settings', compact('courierList'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'            => 'required|uuid',
            'courier_title' => 'required|string|max:255',
            'courier_key'   => 'required|string',
            'mode'          => 'required|in:live,test',
            'status'        => 'nullable|in:0,1',

            'api_key'       => 'nullable|string',
            'secret_key'    => 'nullable|string',
            'base_url'      => 'nullable|url',

            // Pathao specific
            'client_id'     => 'nullable|string',
            'client_secret' => 'nullable|string',
            'username'      => 'nullable|string',
            'password'      => 'nullable|string',
            'store_id'      => 'nullable|string',

            'courier_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $courier = DB::table('addon_settings')
                ->where('id', $request->id)
                ->where('settings_type', 'courier_setting')
                ->first();

            if (!$courier) {
                return back()->with('error', 'Courier not found');
            }

            // ---------- Additional Data ----------
            $additionalData = $courier->additional_data
                ? json_decode($courier->additional_data, true)
                : [];
            $additionalData['courier_title'] = $request->courier_title;

            if ($request->hasFile('courier_image')) {
                if (!empty($additionalData['courier_image'])) {
                    File::delete(public_path('storage/courier_modules/courier_image/' . $additionalData['courier_image']));
                }
                $imageName = 'courier_' . time() . '.' . $request->courier_image->getClientOriginalExtension();
                $request->courier_image->storeAs('courier_modules/courier_image', $imageName, 'public');
                $additionalData['courier_image'] = $imageName;
            }

            // ---------- Values ----------
            $liveValues = json_decode($courier->live_values, true) ?? [];
            $testValues = json_decode($courier->test_values, true) ?? [];

            // Merge all request fields dynamically (except _token, _method, courier_image, courier_title, id)
            $allFields = collect($request->except([
                '_token', '_method', 'courier_image', 'courier_title', 'id'
            ]))->toArray();

            if ($request->mode === 'live') {
                $liveValues = array_merge($liveValues, $allFields);
            } else {
                $testValues = array_merge($testValues, $allFields);
            }

            // Update DB
            DB::table('addon_settings')
                ->where('id', $request->id)
                ->update([
                    'key_name'        => $request->courier_key,
                    'mode'            => $request->mode,
                    'is_active'       => $request->status ?? 0,
                    'live_values'     => json_encode($liveValues),
                    'test_values'     => json_encode($testValues),
                    'additional_data' => json_encode($additionalData),
                    'updated_at'      => now(),
                ]);

            DB::commit();
            return back()->with('success', 'Courier updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

}
