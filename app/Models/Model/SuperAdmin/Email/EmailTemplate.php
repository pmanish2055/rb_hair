<?php

namespace App\Models\Model\SuperAdmin\Email;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $table = 'email_templates';

    protected $fillable = ['service_key', 'subject', 'body', 'is_enabled'];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    public static function serviceOptions()
    {
        $options = [];
        foreach ((array) config('email_services.services', []) as $key => $service) {
            $options[$key] = $service['label'] ?? ucwords(str_replace('_', ' ', $key));
        }

        return $options;
    }

    public function getServiceLabelAttribute()
    {
        $options = self::serviceOptions();

        return $options[$this->service_key] ?? ucwords(str_replace('_', ' ', (string) $this->service_key));
    }
}
