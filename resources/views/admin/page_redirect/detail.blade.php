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

            @row([
                'type' => 'textinput',
                'field' => 'old_url',
                'placeholder' => 'eg. about',
            ])

            @row([
                'type' => 'textinput',
                'field' => 'new_url',
                'placeholder' => 'eg. about-us',
            ])


            @row([
                'type' => 'radio',
                'field' => 'status_code',
                'options' => [
                    'default' => '301',
                    'value_key' => 'value',
                    'title_key' => 'title',
                    'list' => [
                        [
                            'title' => '301',
                            'value' => '301',
                        ],
                        [
                            'title' => '302',
                            'value' => '302',
                        ],
                    ]
                ]
            ])
            <div class="row mb-3">
                <label for="text-input" class="col-md-2 col-form-label"></label>
                    <div class="col-md-10">
                        301 is permanently redirect, search engine will update the link in record.<br>
                        302 is temporary redirect, search engine will not update the link in record.
                    </div>
            </div>
            @include('admin.base.status')

        </div>
        @include('admin.base.footer') 
    </div>
</form>
@endsection
@section('js')
@endsection