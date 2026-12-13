<?php

namespace App\Http\Controllers\SuperAdmin\Career;

use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Career\CareerApplication;
use App\Models\Model\SuperAdmin\Email\EmailLog;
use App\Services\Email\EmailService;
use Kamaln7\Toastr\Facades\Toastr;

class CareerApplicationController extends Controller
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function index()
    {
        $applications = CareerApplication::with(['emailLog.account'])
            ->orderByDesc('id')
            ->paginate(20);

        return view('super-admin.career.applications', compact('applications'));
    }

    public function retry($id)
    {
        $application = CareerApplication::findOrFail($id);

        $data = [
            'name' => $application->name,
            'from' => $application->email,
            'address' => $application->address,
            'email' => $application->email,
            'phone' => $application->phone,
            'cv' => $application->cv_original_name,
            'cvFile' => null,
        ];

        $routedAccount = $this->emailService->resolveAccount('career_application');
        $recipient = $routedAccount
            ? $routedAccount->email_address
            : config('mail.from.address', 'info@rbhairlounge.com.au');

        $options = [
            'subject' => 'New Career Application - ' . $application->name,
            'cc' => ['tpasu07@gmail.com'],
            'reply_to' => [$application->email, $application->name],
        ];

        if (!empty($application->cv_path) && file_exists(public_path('uploads/CareerApplications/' . $application->cv_path))) {
            $options['attachments'] = [[
                'path' => public_path('uploads/CareerApplications/' . $application->cv_path),
                'as' => $application->cv_original_name ?: $application->cv_path,
                'mime' => null,
            ]];
        }

        try {
            $emailLog = $this->emailService->send('career_application', $recipient, $data, $options);
            $application->update([
                'email_status' => ($emailLog && $emailLog->status === 'sent') ? 'sent' : 'skipped',
                'email_log_id' => $emailLog ? $emailLog->id : null,
            ]);

            Toastr::success('Notification resent successfully for ' . $application->name, 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } catch (\Throwable $e) {
            $failedLog = EmailLog::where('service_key', 'career_application')->latest('id')->first();
            $application->update([
                'email_status' => 'failed',
                'email_log_id' => $failedLog ? $failedLog->id : null,
            ]);

            Toastr::error('Retry failed: ' . $e->getMessage(), 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        }

        return back();
    }
}
