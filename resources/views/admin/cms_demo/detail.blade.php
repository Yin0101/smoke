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
        <div class="card-header">Example</div>
        <div class="card-body">

            @row([
                'type' => 'textinput',
                'has_language' => true,
                'field' => 'title',
                'options' => [
                    'required' => true,
                ],
                'remark' => 'Remark here'
            ])

            @row([
                'type' => 'datepicker',
                'field' => 'date',
            ])

            @row([
                'type' => 'textarea',
                'has_language' => true,
                'field' => 'description',
            ])

            @row([
                'type' => 'editor',
                'field' => 'editor',
                'has_language' => true,
            ])

            @row([
                'type' => 'colorpicker',
                'field' => 'color',
            ])

            @row([
                'type' => 'image-upload',
                'field' => 'image',
            ])

            @row([
                'type' => 'image-upload',
                'field' => 'file',
                'options' => [
                    'is_file' => true
                ]
            ])

            @row([
                'type' => 'image-upload',
                'field' => 'images',
                'options' => [
                    'is_single' => false
                ]
            ])

            @row([
                'type' => 'radio',
                'field' => 'my_radio',
                'options' => [
                    'default' => 0,
                    'value_key' => 'value',
                    'title_key' => 'title',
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

            @row([
                'type' => 'select',
                'field' => 'my_select',
                'options' => [
                    'placeholder' => [
                        'title' => 'Please Select'
                    ],
                    'value_key' => 'id',
                    'title_key' => 'title',
                    'list' => [
                        [
                            'title' => 'Title 1',
                            'id' => 1,
                        ],
                        [
                            'title' => 'Title 2',
                            'id' => 2,
                        ],
                    ]
                ]
            ])

            @row([
                'type' => 'searchselect',
                'field' => 'tag_id',
                'title' => 'Search Select',
                'options' => [
                    'value_key' => 'id',
                    'title_key' => 'title',
                    'list' =>  $tags->toArray()
                ]
            ])

            @row([
                'type' => 'checkbox',
                'field' => 'Checkbox',
                'options' => [
                    'value_key' => 'id',
                    'title_key' => 'title',
                    'checked' => $record->tags->pluck('id')->toArray(),
                    'list' =>  $tags->toArray()
                ]
            ])

            @row([
                'type' => 'multiselect',
                'field' => 'tags',
                'title' => 'Multi Select',
                'options' => [
                    'value_key' => 'url_slug',
                    'title_key' => 'title',
                    'selected' => $record->tags->pluck('id')->toArray(),
                    'items' => $tags->toArray()
                ]
            ])

            @row([
                'type' => 'map',
                'field' => 'address',
                'has_language' => true,
            ])

            <div class="row mb-3">
                <label for="text-input" class="col-md-2 col-form-label">Row</label>
                <div class="col-md-10">
                    Custom Content
                </div>
            </div>

            @repeater([
                'field' => 'logos',
                'show_title' => true,
                'sub_fields' =>
                [
                    [
                        'type' => 'image-upload',
                        'field' => 'image',
                        'options' => [
                            'width' => '20%'
                        ]
                    ],
                    [
                        'type' => 'textarea',
                        'field' => 'title',
                        'has_language' => true,
                        'options' => [
                            'width' => '20%'
                        ]
                    ],
                    [
                        'type' => 'editor',
                        'field' => 'description',
                        'has_language' => true,
                        'options' => [
                            'width' => '60%'
                        ]
                    ],
                ]
            ])

        </div>
    </div>
    {{-- <div class="card mb-4">
        <div class="card-header">Vue Components</div>
        <div class="card-body">
            @row([
                'type' => 'image-upload',
                'field' => 'image',
            ])
            <text-input
                :required="true"
                field="title"
                :multi-language="true"
                :input-props='{"test": "test2"}'

                v-model="titles"
            >
                
            </text-input>

            <repeater
                field="rows"
                :sub-fields="[
                    {
                        input: 'editor',
                        field: 'title',
                    },

                    {
                        input: 'media-select',
                        field: 'image',
                    },
                ]"
            >
            </repeater>

            <radio
                :required="true"
                field="my_radio"
                title-key="title"
                value-key="id"
                :items="[
                    {
                        id: 1,
                        title: 'test1'
                    },
                    {
                        id: 2,
                        title: 'test2'
                    },
                ]"
            ></radio>

            <select-menu
                :required="true"
                field="my_select"
                title-key="title"
                value-key="id"
                :items="[
                    {
                        id: 1,
                        title: 'test1'
                    },
                    {
                        id: 2,
                        title: 'test2'
                    },
                ]"
            ></select-menu>

            <auto-complete
                :required="true"
                field="autocomplete"
                :items="['test1', 'test2']"
            ></auto-complete>

            <editor
                :required="false"
                field="editor"
                :multi-language="true"
                :editor-params="editorParams"
                v-model="editor"
            >
                
            </editor>


            <row title="Test Row">
                <text-input
                    field="title2"
                    :multi-language="true"
                    :with-row="false"
                >
                
                </text-input>
                <text-input
                    field="title3"
                    :with-row="false"
                >
                
                </text-input>
            </row>
        </div>
    </div> --}}

</form>
@endsection
@section('js-before')
@parent
<script>
    mixins.push({
        data: function(){
            return {
                titles: _.languagesValues('title'),
                radio: 2,
                editor: _.languagesValues('editor'),
            }
        }
    })
</script>
@endsection