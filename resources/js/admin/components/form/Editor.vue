<template>
    <input-wrapper :with-row="withRow" :multi-language="multiLanguage" :title="myTitle" :required="required" v-slot="slotProps">
        <div height="350">
            <tinymce-editor 
                :init="myEditorParams"
                :name="getName(slotProps.language)"
                :value="getValue(slotProps.language)"
                :required="required"
                @input="onInput($event, slotProps.language)"
            >
            </tinymce-editor>
        </div>
    </input-wrapper>
</template>

<script>
    import helper from '../config/helper';
    import inputMixins from '../config/inputMixins';
    export default {
        mixins: [helper, inputMixins],
        props: {
            initialValue: String,
            editorParams: Object,
        },
        data: function() {
            var self = this;
            return {

            }
        },
        computed: {
            myEditorParams: function(){
                if(!this.editorParams){
                    return this.$root.editorParams;
                }

                return this.editorParams
            },
            _key: function(){
                if(this.repeaterRow){
                    return this.repeaterRow._key;
                }

                return _.uniqueId();
            }
        },
        mounted: function(){
        },
        methods: {
           
        }
    }
</script>
