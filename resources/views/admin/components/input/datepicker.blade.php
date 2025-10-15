@if($repeater)
    <date-picker class="{{ $errors->has($dot_name) ? 'is-invalid' : ''  }}" v-model="record.{!! $js_name !!}" :name="{{ $name }}" format="yyyy-MM-dd" :auto-apply="true" :enable-time-picker="false" autocomplete="off" position="left"></date-picker>
@else
    <date-picker class="{{ $errors->has($dot_name) ? 'is-invalid' : ''  }}" v-model="record.{!! $js_name !!}" name="{{ $name }}" format="yyyy-MM-dd" :auto-apply="true" :enable-time-picker="false" autocomplete="off" position="left"></date-picker>
@endif

