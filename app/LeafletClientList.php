<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LeafletClientList extends BaseModel
{
    protected $table = 'leaflet_client_list';

    public function getDetailUrl($params = []){
        return false;
    }

}
