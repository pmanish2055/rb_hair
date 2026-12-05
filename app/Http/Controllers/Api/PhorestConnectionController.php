<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Phorest\PhorestBookingService;
use Illuminate\Http\Request;

class PhorestConnectionController extends Controller
{
    /**
     * Test Phorest API connection.
     *
     * Auth: send X-Phorest-Test-Token header matching PHOREST_TEST_TOKEN env,
     * or be an authenticated super-admin session.
     */
    public function test(Request $request)
    {
        $token = env('PHOREST_TEST_TOKEN');
        $header = $request->header('X-Phorest-Test-Token');
        $queryToken = $request->query('token');
        $authorized = false;

        if (!empty($token) && !empty($header) && hash_equals((string) $token, (string) $header)) {
            $authorized = true;
        }
        if (!$authorized && !empty($token) && !empty($queryToken) && hash_equals((string) $token, (string) $queryToken)) {
            $authorized = true;
        }

        if (!$authorized && auth()->check()) {
            $user = auth()->user();
            if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
                $authorized = true;
            }
        }

        if (!$authorized) {
            return response()->json([
                'connected' => false,
                'message' => 'Unauthorized. Provide X-Phorest-Test-Token header.',
            ], 401);
        }

        $service = new PhorestBookingService();
        $result = $service->testConnection();

        return response()->json([
            'connected' => !empty($result['ok']),
            'message' => $result['message'] ?? null,
            'business_id' => config('phorest.business_id') ? 'configured' : 'missing',
            'branch_id' => config('phorest.branch_id') ? 'configured' : 'missing',
            'checked_at' => date('c'),
            'details' => $result['data'] ?? null,
        ], !empty($result['ok']) ? 200 : 422);
    }
}
