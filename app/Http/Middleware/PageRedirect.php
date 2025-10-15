<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PageRedirect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        $current_path = urldecode($request->path());
        if($_SERVER['QUERY_STRING'] !=''){
            $current_path = "/".$current_path."?".$_SERVER['QUERY_STRING'];
        }

        $default_lang = \App\Language::where('id','1')->first()->code;
        if($default_lang == current_lang()->code){
            // $current_path = preg_replace("/^" . $default_lang . "/", '', $current_path);
            $current_path = str_replace($default_lang."/","",$current_path);
        }
        $url = \App\PageRedirect::where('old_url',$current_path)->online()->first();
        if($url){
            $new_url = $url->new_url;
            $status_code = $url->status_code;
            return redirect($new_url, $status_code);
        }

        return $next($request);
    }
}