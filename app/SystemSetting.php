<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Sitemap\SitemapGenerator;
use Spatie\Sitemap\Tags\Url;
use Spatie\Crawler\Crawler;
use Psr\Http\Message\UriInterface;

class SystemSetting extends BasePageModel
{
    protected $table = 'system_setting';
    protected $casts = [
        'details' => 'array'
    ];

    public static function generateSitemap(){
        ini_set('max_execution_time', 9000);

        $client = new \GuzzleHttp\Client();

        $crawled_urls = [];

        SitemapGenerator::create(config('app.url'))
        ->hasCrawled(function (Url $url) {
            return $url;
        })
        ->shouldCrawl(function (UriInterface $url) use($client, &$crawled_urls) {    
            return true;
       })
        ->writeToFile(public_path('sitemap.xml'));
    }

    public static function getCmsLogoPath(){
        $system_setting = \App\SystemSetting::first();
        $cms_logo = $system_setting->getMedia('cms_logo');
        $cms_logo_path = $cms_logo->path ?? asset_admin('images/logo-ysd.svg');
        return $cms_logo_path;
    }
}
