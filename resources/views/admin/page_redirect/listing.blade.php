@extends('layouts.admin')
@section('buttons')

    @if($config['links']['listing']['back'])
    <a class="btn btn-cancel" href="{{ $config['links']['listing']['back'] }}">Back</a>
    @endif

    @if($url = $config['model']->getListingUrl(['preview' => true]))
    <a class="btn btn-secondary" href="{{ $url }}" target="_blank">Preview</a>
    @endif

    @can('add', $config['model'])
    <a class="btn btn-primary" href="{{ $config['links']['listing']['add'] }}">+ Add</a>
    @endcan

    @can('arrange', $config['model'])
    <a class="btn btn-secondary" href="{{ $config['links']['listing']['arrangement'] }}">Arrangement</a>
    @endcan

@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        @include('admin.base.bulk-action-bar')
        <div class="card mb-4">
            <div class="card-header">
                List {{ $config['page_name'] }}
            </div>
            <div class="card-body px-0">
                <form id="bulkActionForm" action="{{ route('admin.' . $config['section'] . '.bulk_action') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="action" id="bulk-action-type" value="">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="col-checkbox"><input type="checkbox" class="form-check-input checkbox-select-all"></th>
                                    <th>@sortable(['field' => 'old_url'])</th>
                                    <th>@sortable(['field' => 'new_url'])</th>
                                    <th>@sortable(['field' => 'status_code'])</th>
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
                                    <td><a href="{{ $record->link }}">{{ $record->old_url }}</a></td>
                                    <td><a href="{{ $record->link }}">{{ $record->new_url }}</a></td>
                                    <td>{{ $record->status_code }}</td>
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