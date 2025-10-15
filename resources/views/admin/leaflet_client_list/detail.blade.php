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
                'type' => 'datepicker',
                'field' => 'date',
                'options' => [
                    'required' => true,
                ],
                'title' => '日期'
            ])

            @row([
                'type' => 'radio',
                'title' => '檔頭',
                'field' => 'boss',
                'options' => [
                    'required' => true,
                    'default' => '寶記',
                    'value_key' => 'value',
                    'title_key' => 'title',
                    'list' => [
                        [
                            'title' => '翔順記',
                            'value' => '翔順記',
                        ],
                        [
                            'title' => '寶記',
                            'value' => '寶記',
                        ],
                    ]
                ]
            ])

            @row([
                'type' => 'textinput',
                'field' => 'tel',
                'options' => [
                    'required' => true,
                ],
                'title' => '電話'
            ])

            @row([
                'type' => 'textinput',
                'field' => 'name',
                'title' => '名'
            ])

            @row([
                'type' => 'textarea',
                'field' => 'smoke',
                'title' => '食咩煙'
            ])

            @row([
                'type' => 'textarea',
                'field' => 'recommended',
                'title' => '推薦',
            ])

            {{-- @row([
                'type' => 'textinput',
                'field' => 'referred_by',
                'title' => '來源'
            ]) --}}

            @row([
                'type' => 'radio',
                'title' => '來源',
                'field' => 'referred_by',
                'options' => [
                    'required' => true,
                    'default' => '阿鵬',
                    'value_key' => 'value',
                    'title_key' => 'title',
                    'list' => [
                        [
                            'title' => '阿鵬',
                            'value' => '阿鵬',
                        ],
                        [
                            'title' => '阿明（傳單）',
                            'value' => '阿明（傳單）',
                        ],
                        [
                            'title' => '潮',
                            'value' => '潮',
                        ],
                        [
                            'title' => 'Tao',
                            'value' => 'Tao',
                        ],
                    ]
                ]
            ])
            
            @row([
                'type' => 'textarea',
                'field' => 'remark',
                'title' => '備註'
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