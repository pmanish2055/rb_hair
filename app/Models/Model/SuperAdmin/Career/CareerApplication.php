<?php

namespace App\Models\Model\SuperAdmin\Career;

use App\Models\Model\SuperAdmin\Email\EmailLog;
use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'address', 'cv_path', 'cv_original_name',
        'ip_address', 'user_agent', 'email_status', 'email_log_id',
    ];

    public function emailLog()
    {
        return $this->belongsTo(EmailLog::class, 'email_log_id');
    }

    public function getEmailStatusBadgeAttribute()
    {
        return [
            'sent' => 'badge-success',
            'failed' => 'badge-danger',
            'skipped' => 'badge-warning',
        ][$this->email_status] ?? 'badge-secondary';
    }

    public function cvUrl()
    {
        return !empty($this->cv_path) ? asset('uploads/CareerApplications/' . $this->cv_path) : null;
    }
}
