<?php

namespace App\Models\Model\SuperAdmin\Email;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $table = 'email_logs';

    protected $fillable = [
        'service_key', 'email_account_id', 'recipient', 'subject', 'status',
        'error_message', 'rendered_subject', 'rendered_body', 'attempts', 'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'attempts' => 'integer',
    ];

    public function account()
    {
        return $this->belongsTo(EmailAccount::class, 'email_account_id');
    }

    public function getStatusBadgeAttribute()
    {
        return [
            'sent' => 'badge-success',
            'failed' => 'badge-danger',
            'skipped' => 'badge-warning',
        ][$this->status] ?? 'badge-secondary';
    }
}
