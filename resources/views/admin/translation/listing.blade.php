@extends('layouts.admin')
@section('buttons')

    @if($config['links']['listing']['back'])
    <a class="btn btn-secondary" href="{{ $config['links']['listing']['back'] }}">Back</a>
    @endif

    @can('add', $config['model'])
    <a class="btn btn-primary" href="{{ $config['links']['listing']['add'] }}">+ Add</a>
    @endcan

    <a class="btn btn-secondary" href="{{ route('admin.' . $config['section'] . '.export') }}" target="_blank">Export to Excel</a>

@endsection
@section('content')
<div class="mb-3">
    
    <form action="{{ route('admin.' . $config['section'] . '.import') }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="file" name="excel" class="d-inline-block align-middle">
        <button class="btn btn-primary" type="submit" class="d-inline-block">Import</button>
    </form>
</div>
<div class="row">
    <div class="col-lg-12">
        @include('admin.base.bulk-action-bar')
        <div class="card mb-4">
            <div class="card-header">
                List {{ $config['page_name'] }}
            </div>
            <div class="card-body px-0">
                <form action="{{ route('admin.' . $config['section'] . '.listing') }}" method="get" enctype="multipart/form-data" class="mb-3">
                    <input type="text" name="q" class="form-control me-2 d-inline-block align-middle" value="{{ request()->get('q') }}" placeholder="Search">
                    <button class="btn btn-primary d-inline-block align-middle me-2" type="submit" class="d-inline-block">Search</button>
                    <a class="btn btn-secondary d-inline-block align-middle" href="{{ route('admin.' . $config['section'] . '.listing') }}">Reset</a>
                </form>

                <form id="bulkActionForm" action="{{ route('admin.' . $config['section'] . '.bulk_action') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="action" id="bulk-action-type" value="">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="col-checkbox"><input type="checkbox" class="form-check-input checkbox-select-all"></th>
                                    <th>String Key</th>
                                    <th>Progress</th>
                                    <th>Value</th>
                                    <th class="col-time">@sortable(['field' => 'created'])</th>
                                    <th class="col-time">@sortable(['field' => 'updated'])</th>
                                    <th class="col-status">@sortable(['field' => 'post_status', 'title' => 'Status'])</th>
                                    <th class="col-edit"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($records as $key => $record)
                                <tr>
                                    <td class="col-checkbox"><input type="checkbox" class="form-check-input" name="id[]" value="{{ $record->id }}" {{ !auth()->user()->can('delete', $record) ? 'disabled' : '' }}></td>
                                    <td><a href="{{ $record->link }}">{{ $record->string_key }}</a></td>
                                    <td>{{ $record->getProgress() }}</td>
                                    <td>{{ $record->value }}</td>
                                    <td>@include('admin.base.created-at')</td>
                                    <td>@include('admin.base.updated-at')</td>
                                    <td>@include('admin.base.status-badge')</td>
                                    <td><a href="{{ $record->detail_link }}"><i class="fa fa-pencil"></i></a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
                @include('admin.base.pagination')
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection