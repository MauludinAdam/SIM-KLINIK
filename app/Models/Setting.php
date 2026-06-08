<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'alamat',
        'logo',
    ];

    public function boot()
    {
        if(Schema::hasTable('settings')) {
            $setting = Setting::pluck('value', 'key')->toArray();
            Config::set('setting', $setting);
        }
    }
}
