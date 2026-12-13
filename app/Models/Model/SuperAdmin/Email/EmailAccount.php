<?php

namespace App\Models\Model\SuperAdmin\Email;

use Illuminate\Database\Eloquent\Model;

class EmailAccount extends Model
{
    protected $table = 'email_accounts';

    protected $fillable = [
        'label', 'email_address', 'sender_name', 'smtp_host', 'smtp_port',
        'smtp_username', 'smtp_password', 'encryption', 'is_default', 'status',
    ];

    protected $hidden = ['smtp_password'];

    protected $casts = [
        'smtp_password' => 'encrypted',
        'is_default' => 'boolean',
        'smtp_port' => 'integer',
    ];

    public static function encryptionOptions()
    {
        return [
            'ssl' => 'SSL (port 465)',
            'tls' => 'TLS (port 587)',
            'starttls' => 'STARTTLS (port 587)',
        ];
    }

    public function routes()
    {
        return $this->hasMany(EmailServiceRoute::class, 'email_account_id');
    }

    public function getStatusTextAttribute()
    {
        return ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function getDisplayNameAttribute()
    {
        return $this->label ?: $this->email_address;
    }
}
