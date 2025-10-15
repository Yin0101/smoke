@extends('layouts.admin')
@section('buttons')

   <a class="btn btn-cancel" href="{{ $config['links']['arrangement']['back'] }}">Back</a>

    @can('update', $config['model'])
    <button class="btn btn-primary btn-save-main-form" type="button">Save</button>
    @endcan
    
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card mb-4">
            <div class="card-header">
                Drag & Drop to change arrangement.
            </div>
            <div class="card-body">
                <form id="mainForm" action="{{ route('admin.' . $config['section'] . '.save_arrangement') }}" method="post">
                    @csrf
                    <a v-if="records.length > 0" href="javascript:void(0);" class="btn btn-outline-primary mb-2" type="button" @click="records.reverse()">Reverse Order</a>
                    <draggable v-model="records" class="list-group">
                        <template #item="{element, index}">
                            <div :key="element.id" class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-arrows-alt me-2"></i>
                                    <span v-text="element.title"></span>
                                </div>
                                <input type="hidden" name="id[]" :value="element.id">
                            </div>
                        </template>
                    </draggable>
               </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection