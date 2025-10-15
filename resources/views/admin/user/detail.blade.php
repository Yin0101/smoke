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
                <h6 class="col-md-12 col-form-label" for="text-input uppercase bold">Basic Information</h6>
            </div>


            @row([
                'type' => 'textinput',
                'field' => 'name',
            ])


            @row([
                'type' => 'textinput',
                'field' => 'username',
            ])

            @row([
                'type' => 'textinput',
                'field' => 'email',
                'options' => [
                    'input_type' => 'email'
                ]
            ])

            
            @if(auth()->user()->hasPermission('user', 'update'))
                @if($record->isSuperAdmin() && !auth()->user()->isSuperAdmin())
                    @row([
                        'type' => 'text',
                        'title' => 'Role',
                        'options' => [
                            'value' => $record->role->title ?? ''
                        ]
                    ])
                @else
                    @row([
                        'type' => 'select',
                        'field' => 'role_id',
                        'title' => 'Role',
                        'options' => [
                            'placeholder' => [
                                'title' => 'Please Select',
                                'value' => '' 
                            ],
                            'value_key' => 'id',
                            'list' => $roles,
                        ]
                    ])
                @endif
            @endif


            @if(!empty($id))

                <div class="row mb-3">
                    <h6 class="col-md-12 col-form-label mt-3" for="text-input uppercase bold">Reset Password</h6>
                </div>

            @endif

            <div class="row mb-3">
                <label for="text-input" class="col-md-2 col-form-label">Password</label>
                <div class="col-md-10">
                    <div class="password-group">
                        <input type="password" name="new_password" value="" autocomplete="off" class="form-control "> 
                        <div class="input-group-append">
                            <span class="input-group-text eye-slash">
                            <i class="fa fa-eye-slash" style="display: none;"></i>
                            <i class="fa fa-eye"></i>
                            </span>
                        </div>
                    </div>
                    <span class="help-block">At least 8 characters and include at least one lowercase letter, one uppercase letter, one number, and one symbol.</span>
                </div>
            </div>

            <div class="row mb-3">
                <label for="text-input" class="col-md-2 col-form-label">
                
                </label> 
                <div class="col-md-10">
                    <a href="javascript:void(0);" class="btn btn-sm btn-secondary random-password">Random Password</a>
                </div>
            </div>

            @if(!empty($id))

                @row([
                    'type' => 'textinput',
                    'field' => 'current_admin_password',
                    'options' => [
                        'input_type' => 'password',
                    ]
                ])

            @endif

            @include('admin.base.status')

        </div>
        @include('admin.base.footer')
    </div>
</form>
@endsection