<?php

namespace App\Http\Controllers\SuperAdmin\Phorest;

use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Phorest\PhorestSetting;
use App\Services\Phorest\PhorestBookingService;
use Illuminate\Http\Request;

class PhorestSettingController extends Controller
{
    public function edit()
    {
        $setting = PhorestSetting::current();
        return view('super-admin.phorest.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = PhorestSetting::current();
        $setting->fill($request->only(['base_url','business_id','branch_id','username','password']));
        $setting->enabled = $request->has('enabled') ? 1 : 0;
        $setting->fail_open = $request->has('fail_open') ? 1 : 0;
        $setting->save();
        return redirect()->route('phorest-setting.edit')->with('message', 'Phorest settings saved.');
    }

    public function test()
    {
        $service = new PhorestBookingService();
        $result = $service->testConnection();
        $setting = PhorestSetting::current();
        $setting->last_test_message = ($result['ok'] ? 'OK: ' : 'ERROR: ') . ($result['message'] ?? 'Unknown');
        $setting->last_tested_at = date('Y-m-d H:i:s');
        $setting->save();
        return redirect()->route('phorest-setting.edit')->with('message', $result['message'] ?? 'Test completed.');
    }

    public function testJson()
    {
        $service = new PhorestBookingService();
        $result = $service->testConnection();
        return response()->json([
            'connected' => !empty($result['ok']),
            'message' => $result['message'] ?? null,
            'data' => $result['data'] ?? null,
        ], !empty($result['ok']) ? 200 : 422);
    }
}
