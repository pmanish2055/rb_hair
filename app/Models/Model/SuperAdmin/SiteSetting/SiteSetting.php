<?php

namespace App\Models\Model\SuperAdmin\SiteSetting;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use Sluggable;
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
    protected $fillable=['title','slug','email','email_2','secondary_address','tel_no','tel_no_2','mobile_no','mobile_no_2','fax','address','address_2','open_hours','tel_no','facebook','instagram','twitter','google_plus','skype','linkedin','youtube','brochure','cert_title','footer_title','footer_content','contact_title','contact_content','subscribe_title','subscribe_content','image','header_logo','fav_icon','seo_title','seo_keywords','seo_description'];
}
