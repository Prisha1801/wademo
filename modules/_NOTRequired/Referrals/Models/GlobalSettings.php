<?php

namespace Modules\Referrals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GlobalSettings extends Model
{
    use HasFactory;

    protected $table = 'referrals_global_settings';
    protected $guarded = [];

    public static function getConfig($key){
        $setting = GlobalSettings::where('key', $key)->first();
        return $setting ? $setting['value'] : null;
    }

    public static function setConfig($key, $value){
        $global = GlobalSettings::where('key', $key)->first();
        if($global === null){
            $global = GlobalSettings::create(['key' => $key, 'value' => $value]);
        }else{
            $global->update(['value' => $value]);
        }
        return $global->value;
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Referrals\Database\Factories\GlobalSettings::new();
    }
}
