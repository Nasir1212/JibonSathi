<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class VisitorModel extends Model
{
    // টেবিল কনফিগারেশন
    protected $table = 'visitors';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    // Mass Assignment এর জন্য fillable প্রপার্টি যোগ করা হয়েছে
    protected $fillable = ['ip_address', 'visit_time', 'getbrowser', 'getdevice', 'getos'];

    /**
     * User Agent পাওয়া
     */
    private static function get_user_agent()
    {
        return request()->header('User-Agent');
    }

    /**
     * IP Address বের করা (লারাভেল স্টাইলে)
     */
    public static function get_ip()
    {
        // লারাভেলের নিজস্ব মেথড ব্যবহার করা নিরাপদ
        return request()->ip() ?? 'UNKNOWN';
    }

    /**
     * Operating System ডিটেকশন
     */
    public static function get_os()
    {
        $user_agent = self::get_user_agent();
        $os_platform = "Unknown OS Platform";
        $os_array = [
            '/windows nt 10/i'      => 'Windows 10',
            '/windows nt 11/i'      => 'Windows 11', // নতুন যোগ করা হয়েছে
            '/windows nt 6.3/i'     => 'Windows 8.1',
            '/windows nt 6.2/i'     => 'Windows 8',
            '/windows nt 6.1/i'     => 'Windows 7',
            '/macintosh|mac os x/i' => 'Mac OS X',
            '/linux/i'              => 'Linux',
            '/ubuntu/i'             => 'Ubuntu',
            '/iphone/i'             => 'iPhone',
            '/ipad/i'               => 'iPad',
            '/android/i'            => 'Android',
        ];

        foreach ($os_array as $regex => $value) {
            if (preg_match($regex, $user_agent)) {
                $os_platform = $value;
            }
        }
        return $os_platform;
    }

    /**
     * Browser ডিটেকশন
     */
    public static function get_browsers()
    {
        $user_agent = self::get_user_agent();
        $browser = "Unknown Browser";
        $browser_array = [
            '/msie/i'      => 'Internet Explorer',
            '/firefox/i'   => 'Firefox',
            '/safari/i'    => 'Safari',
            '/chrome/i'    => 'Chrome',
            '/edge/i'      => 'Edge',
            '/opera/i'     => 'Opera',
            '/ubrowser/i'  => 'UC Browser',
        ];

        foreach ($browser_array as $regex => $value) {
            if (preg_match($regex, $user_agent)) {
                $browser = $value;
            }
        }
        return $browser;
    }

    /**
     * Device ডিটেকশন
     */
    public static function get_device()
    {
        $user_agent = strtolower(self::get_user_agent());

        if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $user_agent)) {
            return 'Tablet';
        }

        if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile|mobile)/i', $user_agent)) {
            return 'Mobile';
        }

        return 'Computer';
    }
}
