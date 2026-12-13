<?php

namespace App\Http\Controllers\SuperAdmin\Email;

use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Email\EmailLog;
use App\Services\Email\EmailService;
use Illuminate\Http\Request;
use Kamaln7\Toastr\Facades\Toastr;

class EmailLogController extends Controller
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function index(Request $request)
    {
        $status = trim((string) $request->input('status', ''));

        $logs = EmailLog::with('account')
            ->when(in_array($status, ['sent', 'failed', 'skipped', 'pending'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->appends(['status' => $status]);

        return view('super-admin.email.logs.index', compact('logs', 'status'));
    }

    public function retry($id)
    {
        $log = EmailLog::findOrFail($id);

        if ($this->emailService->retryLog($log)) {
            Toastr::success('Email resent successfully to ' . $log->recipient, 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } else {
            Toastr::error('Retry failed: ' . ($log->fresh()->error_message ?: 'Unknown error'), 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        }

        return back();
    }
}
