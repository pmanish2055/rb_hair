<?php

namespace App\Http\Controllers\SuperAdmin\Email;

use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Email\EmailAccount;
use App\Models\Model\SuperAdmin\Email\EmailServiceRoute;
use App\Models\Model\SuperAdmin\Email\EmailTemplate;
use Illuminate\Http\Request;
use Kamaln7\Toastr\Facades\Toastr;

class EmailRoutingController extends Controller
{
    public function index()
    {
        $services = (array) config('email_services.services', []);
        $routes = EmailServiceRoute::pluck('email_account_id', 'service_key')->all();
        $templates = EmailTemplate::pluck('is_enabled', 'service_key')->all();
        $accounts = EmailAccount::orderByDesc('is_default')->orderBy('label')->get();

        return view('super-admin.email.routing.index', compact('services', 'routes', 'templates', 'accounts'));
    }

    public function update(Request $request)
    {
        $services = (array) config('email_services.services', []);
        $submitted = (array) $request->input('routes', []);

        $validatorRules = [];
        foreach (array_keys($services) as $serviceKey) {
            $validatorRules['routes.' . $serviceKey] = 'nullable|exists:email_accounts,id';
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $validatorRules);
        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        foreach (array_keys($services) as $serviceKey) {
            $accountId = $submitted[$serviceKey] ?? null;

            EmailServiceRoute::updateOrCreate(
                ['service_key' => $serviceKey],
                ['email_account_id' => !empty($accountId) ? (int) $accountId : null]
            );
        }

        Toastr::success('Email routing updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('email-routing.index');
    }
}
