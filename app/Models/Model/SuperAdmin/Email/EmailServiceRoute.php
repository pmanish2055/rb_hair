<?php

namespace App\Models\Model\SuperAdmin\Email;

use Illuminate\Database\Eloquent\Model;

class EmailServiceRoute extends Model
{
    protected $table = 'email_service_routes';

    protected $fillable = ['service_key', 'email_account_id'];

    public function account()
    {
        return $this->belongsTo(EmailAccount::class, 'email_account_id');
    }
}
