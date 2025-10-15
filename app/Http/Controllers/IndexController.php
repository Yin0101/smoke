<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends BaseFrontendController
{

    public function __construct()
    {
        parent::__construct();
    }


    public function index()
    {
        $data = $this->getTemplateData();
        $data['home_page'] = \App\HomePage::withDescription()->first();
        $data['seo'] = $this->getSeo($data['home_page']);
        return view('frontend.index', $data);
    }
}
