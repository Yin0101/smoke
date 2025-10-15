<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminMenuController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public static function getMenus()
    {
        return 
        [
            [
                'name' => '傳單',
                'sections' => [
                    'leaflet_client_list' => '傳單客人',
                ]
            ],
            // [
            //     'name' => 'Home Page',
            //     'sections' => [
            //         'home_page' => 'Page Contents',
            //     ]
            // ],
        ];
    }
    
}
