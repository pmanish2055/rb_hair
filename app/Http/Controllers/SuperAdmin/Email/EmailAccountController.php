<?php

namespace App\Http\Controllers\SuperAdmin\Email;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\Email\EmailAccountRequest;
use App\Models\Model\SuperAdmin\Email\EmailAccount;
use App\Services\Email\EmailService;
use Illuminate\Http\Request;
use Kamaln7\Toastr\Facades\Toastr;

class EmailAccountController extends Controller
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function index()
    {
        $accounts = EmailAccount::orderByDesc('is_default')->orderBy('id')->paginate(20);
        $show_search = 'yes';

        return view('super-admin.email.accounts.index', compact('accounts', 'show_search'));
    }

    public function create()
    {
        return view('super-admin.email.accounts.create');
    }

    public function store(EmailAccountRequest $request)
    {
        $data = $request->only([
            'label', 'email_address', 'sender_name', 'smtp_host', 'smtp_port',
            'smtp_username', 'smtp_password', 'encryption', 'is_default', 'status',
        ]);

        $account = EmailAccount::create($data);

        if ($account && !empty($data['is_default'])) {
            $this->clearOtherDefaults($account->id);
        }

        if ($account) {
            Toastr::success('Email account created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('email-account.index');
        }

        Toastr::error('Problem in creating email account', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        return back()->withInput();
    }

    public function edit($id)
    {
        $account = EmailAccount::findOrFail($id);

        return view('super-admin.email.accounts.edit', compact('account'));
    }

    public function update(EmailAccountRequest $request, $id)
    {
        $account = EmailAccount::findOrFail($id);
        $data = $request->only([
            'label', 'email_address', 'sender_name', 'smtp_host', 'smtp_port',
            'smtp_username', 'encryption', 'is_default', 'status',
        ]);

        if (!empty($request->input('smtp_password'))) {
            $data['smtp_password'] = $request->input('smtp_password');
        }

        $updated = $account->update($data);

        if ($updated && !empty($data['is_default'])) {
            $this->clearOtherDefaults($account->id);
        }

        if ($updated) {
            Toastr::success('Email account updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } else {
            Toastr::error('Problem in updating email account', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        }

        return redirect()->route('email-account.index');
    }

    public function destroy($id)
    {
        $account = EmailAccount::findOrFail($id);
        $account->delete();

        Toastr::success('Email account deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('email-account.index');
    }

    public function test(Request $request, $id)
    {
        $account = EmailAccount::findOrFail($id);
        $recipient = trim((string) $request->input('recipient')) ?: $account->email_address;

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            Toastr::error('Please enter a valid recipient email address for the test.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return back();
        }

        try {
            $this->emailService->testAccount($account, $recipient);
            Toastr::success('Test email sent to ' . $recipient, 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } catch (\Throwable $e) {
            Toastr::error('Test email failed: ' . $e->getMessage(), 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        }

        return back();
    }

    public function search()
    {
        $key = trim((string) request('key', ''));
        $accounts = EmailAccount::where('label', 'LIKE', '%' . $key . '%')
            ->orWhere('email_address', 'LIKE', '%' . $key . '%')
            ->orderByDesc('is_default')
            ->paginate(20);
        $show_search = 'yes';

        return view('super-admin.email.accounts.index', compact('accounts', 'show_search'));
    }

    protected function clearOtherDefaults($exceptId)
    {
        EmailAccount::where('id', '!=', $exceptId)->update(['is_default' => 0]);
    }
}
