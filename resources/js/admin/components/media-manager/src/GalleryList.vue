<template>
    <div class="gallery-container">
        <input type="hidden" :name="inputName" :value="galleries.length > 0 ? 0 : ''" v-if="!isRepeater" :required="required">
        <div :id="getId()">
            <draggable v-if="galleries.length > 0" v-model="galleries" item-key="id" class="gallery-list clearfix">
                <template #item="{element, index}">
                    <gallery
                        :gallery="element"
                        :key="element.id"
                        :main-field="mainField"
                        :field="field"
                        :is-image="isImage"
                        :is-repeater="isRepeater"
                        :language-id="languageId"
                        :r-index="rIndex"
                        :type="type"
                        @remove="onGalleryRemove"
                    ></gallery>
                </template>
            </draggable>
        </div>
        <a class="btn btn-outline-primary" href="javascript:void(0);" @click="openMediaManager">{{ getButtonTitle() }}</a>
        <a v-if="!isSingle && galleries.length > 0" class="btn btn-outline-danger" href="javascript:void(0);" @click="removeAll">Remove All</a>
        <div class="gallery-list-remark" v-if="!isSingle">Drag & Drop to change arrangement</div>
    </div>
</template>
<script>
    import Gallery from './Gallery';
    import PhotoSwipeLightbox from 'photoswipe/lightbox';
    export default {
        components: {
            'gallery': Gallery,
        },
        props: {
            medias: {
                type: Array,
                default: function(){
                    return [];
                }
            },
            isSingle: Boolean,
            type: String,
            languageId: String|Number,
            field: String,
            lastFolderId: String|Number,
            buttonTitle: String,
            isVideo: Boolean|Number,
            isFile: Boolean|Number,
            isRepeater: Boolean,
            mainField: String,
            rIndex: String|Number,
            required: Boolean,
        },
        data: function() {
            return {
                mediasData: [],
                id: null,
            }
        },
        created: function(){
            this.mediasData = this.medias || [];
            this.lastGallery = _.last(this.galleries);
        },
        mounted() {
            if (!this.lightbox) {
                this.lightbox = new PhotoSwipeLightbox({
                    gallery: '#' + this.getId(),
                    children: '.gallery.is-image',
                    thumbSelector: '.thumbnail-link',
                    pswpModule: () => import('photoswipe'),
                });
                
                this.lightbox.on('uiRegister', function() {
                    this.ui.registerElement({
                        name: 'close-on-scroll',
                        order: 9,
                        isButton: false,
                        appendTo: 'root',
                        onInit: (el, pswp) => {
                            window.addEventListener('wheel', (e) => {
                                if (pswp.currSlide.currZoomLevel <= 1) {
                                    pswp.close();
                                }
                            });
                        }
                    });
                });
                
                
                this.lightbox.init();
            }
        },
        unmounted() {
            if (this.lightbox) {
              this.lightbox.destroy();
              this.lightbox = null;
            }
        },
        computed: {
            galleries: {
                get: function(){
                    return this.mediasData;
                },
                set: function(value){
                    this.mediasData = value;
                    this.$emit('input', value);
                }
            },
            isImage: function(){
                return !this.isVideo && !this.isFile;
            },
            inputName: function(){
                if(this.isRepeater){
                    return 'repeater[' + this.mainField +  '][' + this.rIndex + '][' + this.field +  '][' + this.languageId + '][' + this.type + '][]';
                }

                return this.field + '[' + this.languageId + '][' + this.type + '][]';
            }
        },
        methods: {
            getId(){
                if(!this.id){
                    this.id = _.uniqueId();
                }

                return 'gallery-list-' + this.id;
            },
            openMediaManager: function(){
                this.$root.openMediaManager(this, this.isSingle, this.lastGallery, this.lastFolderId);
            },
            arrangement: function(){

            },
            getButtonTitle: function(){
                if(this.buttonTitle && this.buttonTitle != ''){
                    return this.buttonTitle;
                }

                if(this.isVideo){
                    return this.isSingle ? 'Select Video' : 'Add Videos';
                }

                if(this.isFile){
                    return this.isSingle ? 'Select File' : 'Add Files';
                }

                return this.isSingle ? 'Select Image' : 'Add Images';
            },
            removeAll: function(){
                this.galleries = [];
            },
            onGalleryRemove: function(gallery){
                 _.remove(this.galleries, {
                    id: gallery.id
                });

                this.galleries = [
                   ...this.galleries
                ]
            }
        }
    }
</script>