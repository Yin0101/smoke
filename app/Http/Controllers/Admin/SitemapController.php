<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class SitemapController extends BaseAdminController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {

        if(!auth()->user()->hasPermission('generate_sitemap')){
            abort(403);
        }

        \App\SystemSetting::generateSitemap();
        return redirect(url('sitemap.xml'));
    }
}
