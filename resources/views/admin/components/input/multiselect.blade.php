<multiselect
  v-model="{{ $name }}_selected"
  :multiple="true"
  :options="{{ $name }}_options"
  label="{{ $options['title_key'] ?? $options['label'] ?? 'title' }}"
  track-by="{{ $options['value_key'] ?? $options['key'] ?? 'id' }}"
  :hide-selected="true"
>
    <template slot="multipleLabel" slot-scope="props">
        <span class="option__desc"><span class="option__title">@{{ props.option.title }}</span></span>
    </template>

</multiselect>

<input v-for="item in {{ $name }}_selected" type="hidden" name="{{ $name }}[]" :value="item.{{ $options['value_key'] }}">

@section('js-before')
    @parent
    <script>
        mixins.push({
            data: {
                {{ $name }}_selected: [],
                {{ $name }}_options: {!! json_encode($options['list'] ?? $options['items'] ?? []) !!}
            },
            mounted: function(){
                this.{{ $name }}_selected = _.filter(this.{{ $name }}_options, function(item){
                    return {!! json_encode($options['selected'] ?? []) !!}.indexOf(item.{{ $options['value_key'] }}) >= 0;
                })
            },
            computed: {
                selectValues: function(){
                    return _.map(this.{{ $name }}_selected, function(item){
                        return item.{{ $options['value_key'] }};
                    }).join(',');
                }
            }
        })
    </script>
@endsection