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
        <div class="card-body" id="app-main">


            <div class="row mb-3">
                <h6 class="col-md-12 col-form-label" for="text-input uppercase bold">General Setting</h6>
            </div>

            @row([
                'type' => 'image-upload',
                'field' => 'cms_logo',
                'title' => 'CMS Logo',
            ])

            @row([
                'type' => 'textinput',
                'field' => 'page_title',
                'title' => 'Site Page Title',
                'has_language' => true
            ])

            @row([
                'type' => 'textarea',
                'field' => 'page_description',
                'title' => 'Page Default Description',
                'has_language' => true
            ])

            @row([
                'type' => 'image-upload',
                'field' => 'og_image',
                'title' => 'Base OG Image',
                'remark' => 'If you want to the OG image successfully displayed in WhatsApp during sharing, please make sure the image size below 300KB.'
            ])

            @row([
                'type' => 'textarea',
                'placeholder' => 'For insert GA / Google Tag Manager script on all of the page of the website',
                'field' => 'head',
            ])

            <div class="row mb-3">
                <h6 class="col-md-12 col-form-label" for="text-input uppercase bold">Image Upload</h6>
            </div>

            @row([
                'type' => 'radio',
                'field_base' => 'details',
                'field' => 'enable_max_img_size',
                'title' => 'Enable Max Image Size',
                'options' => [
                    'list' => [
                        [
                            'title' => 'Yes',
                            'value' => 1,
                            'checked' => $record->details['enable_max_img_size'] ?? false
                        ],
                        [
                            'title' => 'No',
                            'value' => 0,
                            'checked' => !($record->details['enable_max_img_size'] ?? false)
                        ]
                    ]
                ]
            ])

            @row([
                'type' => 'textinput',
                'field_base' => 'details',
                'field' => 'img_max_width',
                'title' => 'Max Width',
                'options' => [
                    'input_type' => 'number'
                ]
            ])

            @row([
                'type' => 'textinput',
                'field_base' => 'details',
                'field' => 'img_max_height',
                'title' => 'Max Height',
                'options' => [
                    'input_type' => 'number'
                ]
            ])

            @row([
                'type' => 'textinput',
                'field_base' => 'details',
                'field' => 'jpg_quality',
                'title' => 'JPG Quality',
                'remark' => 'Type in %, only for jpg',
                'options' => [
                    'input_type' => 'number'
                ]
            ])

        </div>
        @include('admin.base.footer') 
    </div>
</form>
@endsection
@section('js')
@endsection