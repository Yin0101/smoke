<template>
    <componment :is="withRow ? 'row' : 'slot-wrapper'" :required="required" :title="myTitle">
        <div class="repeater">
            <input type="hidden" :name="'repeater[' + field + ']'" v-if="rows.length == 0">
            <div class="repeater-header-row">
                <div v-for="subField in subFields" class="repeater-header-cell" :style="{'width': (subField.width || '50%') }" v-text="getTitle(subField)"></div>
                <div class="repeater-header-cell remove-col"></div>
            </div>
            <draggable class="mb-3" v-model="rows">
                <repeater-row v-for="(row, index) in rows" :sub-fields="subFields" :value="row" :key="row._key" :index="index" :field="field" @input="onInput($event, index)">
                   <!--  <div class="repeater-content-row">
                        <div v-for="subField in subFields" :key="subField.field" class="repeater-cell" :style="{'width': (subField.width || '50%') }">
                            <componment
                                :is="subField.input"
                                :field="subField.field"
                                :required="subField.required"
                                :title="subField.title"
                                :multi-language="subField.multiLanguage"
                                :with-row="false"
                                :is-repeater="true"
                                :repeater-row="row"
                                :repeater-field="field"
                                :repeater-index="index"
                                :value="getValue(index, subField)"
                                @input="onInput"
                            >
                            </componment>
                        </div>
                        <div class="repeater-cell remove-col">
                            <a href="javascript:void(0);" @click="removeRow(index)" class="btn-remove-row">
                                <i class="fa fa-close"></i>
                            </a>
                        </div>
                    </div> -->
                </repeater-row>
            </draggable>
            <a href="javascript:void(0);" class="btn btn-primary" @click="addRow">Add Row</a>
        </div>
    </componment>
</template>

<script>
    import helper from '../config/helper';
    export default {
        mixins: [helper],
        props: {
            title: String,
            field: String,
            subFields: Array,
            required: Boolean,
            value: Array,
            withRow: {
                type: Boolean,
                default: true
            }
        },
        data: function() {
            var self = this;
            return {
                internalValue: []
            }
        },
        computed: {
            rows: {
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
            myTitle: function(){
                return this.getTitle(this);
            }
        },
        mounted: function(){
            if(typeof value == 'undefined' && this.$root.record){
                this.rows = this.$root.record[this.field];
            }
        },
        methods: {
            getValue: function(index, subField){
                if(subField.input == 'media-select'){
                    return this.rows[index].medias;
                }

                if(subField.multiLanguage){
                    return _.languagesValues(subField.field, this.rows[index].languages);
                }

                return this.rows[index][subField.field];
            },
            addRow: function(){
                var self = this;

                var obj = {
                    _key: _.uniqueId(),
                    languages: _.map(this.$root.languages, 'id').reduce((acc,curr)=> (acc[curr]={},acc),{})
                };

                this.subFields.forEach(function(subField){
                    var value;
                    if(subField.multiLanguage){
                        _.map(self.$root.languages, 'id').forEach(function(language_id){
                            obj['languages'][language_id][subField.field] = '';
                        })
                    }else{
                        value = null;
                    }

                    obj[subField.field] = value;
                })

                this.rows.push(obj)

            },
            removeRow: function(index){
                this.rows.splice(index, 1);
            },
            onInput: function(value, index){
                var newRows = _.cloneDeep(this.rows);
                newRows[index] = value
                this.rows = newRows;
            }
        }
    }
</script>
