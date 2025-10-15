<template>
    <input-wrapper :with-row="withRow" :multi-language="multiLanguage" :title="myTitle" :required="required" v-slot="slotProps">
        <gallery-list 
            :is-single="!isMulti"
            :type="field"
            :main-field="repeaterField"
            :is-repeater="isRepeater"
            :language-id="slotProps.language ? slotProps.language.id : 1"
            :medias="getMedias(slotProps.language)"
            :r-index="repeaterIndex"
            :field="fieldName"
            :last-folder-id="lastFolderId"
            :is-video="type == 'video'"
            :is-file="type == 'file'"
            :button-title="buttonName"
            :required="required"
            @input="onInput"
            :key="_key"
        >
        </gallery-list>
    </input-wrapper>
</template>

<script>
    import helper from '../config/helper';
    import inputMixins from '../config/inputMixins';
    export default {
        mixins: [helper, inputMixins],
        props: {
            type: {
                type: String,
                default: 'image'
            },
            buttonName: {
                type: String,
            },
            isMulti: {
                type: Boolean,
                default: false,
            },
            lastFolderId: String|Number,
        },
        data: function() {
            var self = this;
            return {

            }
        },
        computed: {
            myButtonName: function(){
                if(typeof this.buttonName != 'undefined'){
                    return this.buttonName;
                }

                var buttonName;

                if(this.isMulti){
                    buttonName = 'Add '; 
                }else{
                    buttonName = 'Select '; 
                }

                if(this.type == 'image'){
                    return 'Select Image'
                }
            },
            fieldName: function(){
                if(this.relation){
                    return 'relation' + '[' + this.relation + ']' + '[medias]';
                }

                return 'medias';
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
            getMedias: function(language){

                var language_id = language ? language.id : 1;
                if(this.isRepeater){


                    //                     console.log(this.$root.record[this.repeaterField][this.repeaterIndex]['medias'] ? this.$root.record[this.repeaterField][this.repeaterIndex]['medias'][language_id][this.type] : []);
                    // console.log(this.value)
                    console.log(this.myValue)

                    return this.myValue ? this.myValue : [];


                    return this.myValue ? this.myValue[language_id][this.type] : [];

                    return this.$root.record[this.repeaterField][this.repeaterIndex]['medias'] ? this.$root.record[this.repeaterField][this.repeaterIndex]['medias'][language_id][this.type] : [];
                }

                return this.$root.medias[language_id] ? this.$root.medias[language_id][this.type] : [];
            },
            onInput: function(value){
                console.log(value);
                this.myValue = value;
                this.$emit('input', value)
            }
        }
    }
</script>
