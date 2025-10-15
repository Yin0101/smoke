<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TranslationController extends BaseAdminController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function listing()
    {
        parent::listing();
        $data['config'] = $this->getConfig();
        $data['records'] = $this->getPosts();
        return view($this->section('listing'), $data);
    }
    
    public function postsQuery($route_params, $query){
        if($q = request('q')){
            $like_q = '%' . $q . '%';

            $query->whereHas('descriptions', function($query) use ($like_q){
                $query->where('description', 'like', $like_q);
            })
            ->orWhere('string_key', 'like', $like_q)
            ->orWhere('value', 'like', $like_q);
        }
        return $query;
    }

    public function detail($id = '')
    {
        parent::detail($id);
        $data['record'] = $this->getPost($id);
        $data['config'] = $this->getConfig();
        $data['languages'] = $this->getLanguages();
        $data['medias'] = $data['record']->getMedias();
        $data['id'] = $id;
        return view($this->section('detail'), $data);
    }

    public function arrangement($id = '')
    {
        $data['config'] = $this->getConfig();
        $data['records'] = $this->getAllPosts();
        return view($this->section('arrangement'), $data);
    }

    public function beforeSave(Request $request, $customData = []){
        function saveWithoutHTML($string){
            $string = preg_replace("/(&zwj;|&nbsp;|&rsquo;|&ldquo;)/", " ", $string);
            $string = preg_replace("/<br\s?\/?>/", " ", $string);
            $string = trim(strip_tags($string));
            $string = preg_replace('/[^A-Za-z0-9\-\s]/', '',  $string);
            $string = preg_replace('!\s+!', ' ', $string);
            return $string;
        }

        $customData['value'] = saveWithoutHTML($request->input('languages')[1]['description']);

        if(empty($request->input('string_key'))){
            $customData['string_key'] = $request->input('languages')[1]['description'];
            $customData['string_key'] = preg_replace("/(&zwj;|&nbsp;|&rsquo;|&ldquo;)/", " ", $customData['string_key']);
            $customData['string_key'] = preg_replace("/<br\s?\/?>/", " ", $customData['string_key']);
            $customData['string_key'] = trim(strip_tags($customData['string_key']));
            $customData['string_key'] = preg_replace('/[^A-Za-z0-9\-\s]/', '',  $customData['string_key']);
            $customData['string_key'] = preg_replace('!\s+!', ' ', $customData['string_key']);
        }

        return $customData;
    }

    public function afterSave(Request $request, $customData, $model){

    }

    public function afterDelete(Request $request, $model){

    }

    public function sync(){
        $views_paths = rglob(resource_path('views/*.blade.php'));
        $controller_paths = rglob(app_path('Http/Controllers/*.php'));

        $translation_keys = collect();
        $b = collect();
        foreach($views_paths as $path){
            $view = file_get_contents($path);

            preg_match_all("/@__\([\'\"](.+?)[\'\"]\)/", $view, $matches);
            $translation_keys = $translation_keys->merge($matches[1]);

            preg_match_all("/\Wlang\(['\"](.+)['|\"]\)/", $view, $matches);
            $translation_keys = $translation_keys->merge($matches[1]);
        }

        foreach($controller_paths as $path){
            $view = file_get_contents($path);

            preg_match_all("/\Wlang\(['|\"](.+)['|\"]\)/", $view, $matches);
            $translation_keys = $translation_keys->merge($matches[1]);
        }

        $translation_keys = $translation_keys->unique()->values();

        $add_count = 0;
        $translations_count = \App\Translation::count();
        \DB::beginTransaction();

        foreach($translation_keys as $string_key){
            $string_key = str_replace('\\\'', '\'', $string_key);
            $string_key = str_replace('\"', '"', $string_key);
            $translation = \App\Translation::firstOrNew(['string_key' => $string_key]);
            if(!$translation->exists){
                $add_count ++;
                $translation->arrange = $translations_count + $add_count;
                $translation->save();

                $translation->descriptions()->create([
                    'language_id' => 1,
                    'description' => $string_key
                ]);
            }
        }

        \DB::commit();

        return redirect()->back()->with(['status' => 'success', 'message' => sprintf("%d string(s) added", $add_count)]);
    }

    public function sortByProgressQuery($query, $direction){

        $query = $query->withCount(['descriptions as completed_descriptions_count' => function($query){
            $query->whereNotNull('description')->where('description', '!=', '');
        }])->orderBy('completed_descriptions_count', $direction);

        return $query;
    }

    public function export(){
        $this->authorize('view', $this->model);
        return (new \App\Exports\TranslationExport())->download('translations-' . date('Y-m-d H:i:s') . '.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    public function import(Request $request){

        $this->authorize('update', $this->model);
        
        validator()->make(
            [
                'excel'      => request()->file('excel'),
                'extension' => strtolower(request()->file('excel') ? request()->file('excel')->getClientOriginalExtension() : ''),
            ],
            [
                'excel'          => 'required',
                'extension'      => 'required|in:csv,xlsx',
            ]
        )->validate();


        $import = new \App\Imports\TranslationImport();

        Excel::import($import, request()->file('excel'));

        return redirect()->back()->with(['status' => 'success', 'message' => 'Import Successfully']);
    }

}
