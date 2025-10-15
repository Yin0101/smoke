<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class {controller}Category extends BaseCategoryModel
{
    protected $table = '{class}_category';

    public function getDetailUrl($params = []){
        return false;
    }

}
