<template>
    <div :class="'gallery' + (gallery.thumbnail ? ' is-image' : ' not-image')" :style="{ backgroundImage: (gallery.thumbnail ? 'url(\'' + addslashes(gallery.thumbnail) + '?' + thumbnailVersion + '\')' : 'none') }" :title="gallery.file_name"
        >
        <a v-if="gallery.thumbnail" :href="gallery.path" class="thumbnail-link"
                :data-pswp-width="gallery.width"
                :data-pswp-height="gallery.height">
            <img :src="gallery.thumbnail" style="display: none">
        </a>
        <div v-else class="file-name" :msg="gallery.file_name" :line="4">
            {{ gallery.file_name }}
        </div>
        <div class="btn-remove" @click="remove" title="Remove">
            <i class="fa fa-close"></i>
        </div>
        <a class="btn-open" :href="gallery.path" @click="optionNewTab($event)" target="_blank" title="Open In New Window">
            <i class="fa fa-external-link"></i>
        </a>
     
        <input type="hidden" :name="inputName" :value="gallery.id" :required="required">
    </div>
</template>

<script>
    import helper from '../../config/helper';
    import { getCurrentInstance } from 'vue';

    export default {
        mixins: [helper],
        props: {
            gallery: Object,
            type: String,
            languageId: String|Number,
            mainField: String,
            field: String,
            rIndex: String|Number,
            isImage: Boolean,
            required: Boolean,
            isRepeater: Boolean,
        },
        data: function() {
            return {
                thumbnailVersion: 0
            }
        },
        computed: {
            inputName: function(){
                if(this.isRepeater){
                    return 'repeater[' + this.mainField +  '][' + this.rIndex + '][' + this.field +  '][' + this.languageId + '][' + this.type + '][]';
                }

                return this.field + '[' + this.languageId + '][' + this.type + '][]';
            }
        },
        methods: {
            remove: function(){
                this.$emit('remove', this.gallery);
            },
            optionNewTab(e){
                e.stopPropagation();
            }
        }
    }
</script>