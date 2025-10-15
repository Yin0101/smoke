<template>
    <div class="repeater-cell" :style="{'width': (config.width || '50%') }">
        <componment
            :is="config.input"
            :field="config.field"
            :required="config.required"
            :title="config.title"
            :multi-language="config.multiLanguage"
            :with-row="false"
            :is-repeater="true"
            :repeater-row="row"
            :repeater-field="mainField"
            :repeater-index="rowIndex"
            :value="myValue"
            @input="onInput"
        >
        </componment>
    </div>
</template>

<script>
    import helper from '../config/helper';
    export default {
        mixins: [helper],
        props: {
            config: Object,
            value: Object|String|Number,
            mainField: String,
            rowIndex: Number,
            row: Object,
        },
        data: function() {
            var self = this;
            return {
                internalValue: null
            }
        },
        computed: {
            myValue: {
                get: function() {
                    if(typeof this.value == 'undefined'){
                        return this.internalValue;
                    }
                    return this.value;
                },
                set: function(value) {
                    if(typeof this.value == 'undefined'){
                        this.internalValue = value;
                    }
                    this.$emit("input", value);
                    
                }
            },
        },
        mounted: function(){
       
        },
        methods: {
            // getValue: function(index, config){
            //     if(config.input == 'media-select'){
            //         return this.row.medias;
            //     }

            //     if(config.multiLanguage){
            //         return _.languagesValues(config.field, this.languages);
            //     }

            //     return this.row[config.field];
            // },
            onInput: function(value){
                // console.log(value)
                this.myValue = value;
                // this.$emit('input', value)
            }
        }
    }
</script>
