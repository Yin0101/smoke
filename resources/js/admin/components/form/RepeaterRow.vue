<template>
    <div class="repeater-row">
        <div class="repeater-content-row">
            <repeater-col v-for="subField in subFields" :key="subField.field" :config="subField" :main-field="field" :row="row" :row-index="index" :value="getValue(index, subField)" @input="onInput($event, subField)">
                
            </repeater-col>
            <div class="repeater-cell remove-col">
                <a href="javascript:void(0);" @click="removeRow(index)" class="btn-remove-row">
                    <i class="fa fa-close"></i>
                </a>
            </div>
        </div>
    </div>

</template>

<script>
    import helper from '../config/helper';
    export default {
        mixins: [helper],
        props: {
            subFields: Array,
            value: Object,
            index: Number,
            field: String,
        },
        data: function() {
            var self = this;
            return {
                internalValue: {}
            }
        },
        computed: {
            row: {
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
            getValue: function(index, subField){
                if(subField.input == 'media-select'){
                    return this.row.medias;
                }
                // not completed

                if(subField.multiLanguage){
                    return _.languagesValues(subField.field, this.row.languages);
                }

                return this.row[subField.field];
            },
            onInput: function(value, subField){
                var self = this;
                var newRow = _.cloneDeep(this.row);

                if(subField.multiLanguage){

                    newRow['languages'] = _.transform(newRow['languages'], function(result, v, k){
                        result[k] = result[k] || {};
                        result[k][subField.field] = typeof value[k] != 'undefined' ? value[k] : null;
                    }, {})

                }else{
                    if(subField.input == 'media-select'){
                        // newValue = this.row.medias;
                    }
                     newRow[subField.field] = value;
                }

                this.row = newRow;
            }
        }
    }
</script>
