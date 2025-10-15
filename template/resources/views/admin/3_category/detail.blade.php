@extends('layouts.admin')
@section('buttons')

    @can('back', $record)
    <a class="btn btn-cancel" href="{{ $config['links']['detail']['back'] }}">Back</a>
    @endcan  
    
    @if($id && $url = $record->getDetailUrl(['preview' => true]))
    <a class="btn btn-secondary" href="{{ $url }}" target="_blank">Preview</a>
    @endif

     @can($id ? 'update' : 'add', $record)
    <button class="btn btn-primary btn-save-main-form" type="button">Save</button>
    @endcan

    @can('delete', $record)
    @include('admin.base.detail-delete-button')
    @endcan  
@endsection
@section('content')
<form id="deleteForm" action="{{ route('admin.' . $config['section'] . '.delete') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $id }}">
</form>
<form id="mainForm" action="{{ route('admin.' . $config['section'] . '.save') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $id }}">
    <div class="card mb-4">
        <div class="card-header">{{ $config['page_name'] }}</div>
        <div class="card-body">

            @row([
                'type' => 'radio',
                'title' => 'Has Child Category',
                'field' => 'has_child_category',
                'options' => [
                    'list' => [
                        [
                            'title' => 'Yes',
                            'value' => 1,
                        ],
                        [
                            'title' => 'No',
                            'value' => 0,
                        ],
                    ]
                ]
            ])

            <div class="row mb-3">
                <label class="col-md-2 col-form-label" for="text-input">Category</label>
                <div class="col-md-10">
                    <select class="form-control" id="parent_id" name="parent_id">
                        <option value="0" data-level="0" {{ $record->parent_id === 0 ? "selected='selected'" : "" }}>Main Category</option>
                        {!! $table_tree_html !!}
                    </select>
                </div>
            </div>

            @row([
                'type' => 'textinput',
                'has_language' => true,
                'field' => 'title',
            ])

            @row([
                'type' => 'textinput',
                'field' => 'url',
            ])

            @row([
                'type' => 'editor',
                'field' => 'description',
                'has_language' => true,
            ])

            @row([
                'type' => 'image-upload',
                'field' => 'image',
            ])

            @row([
                'type' => 'image-upload',
                'field' => 'image_list',
                'options' => [
                    'is_single' => false
                ]
            ])

            @include('admin.base.status')
        </div>
        @include('admin.base.footer')
    </div>
    @include('admin.base.seo')
</form>
@endsection
@section('js')
@endsection