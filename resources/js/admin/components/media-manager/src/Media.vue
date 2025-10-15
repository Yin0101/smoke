<template>
    <div :class="'media-cell' + (isSingle ? ' is-single' : '')">
        <div class="media-cell-inner clearfix">
            <div class="checkbox-image-col clearfix" @click="onSelect">
                <div class="checkbox-col" v-show="!isSingle">
                    <input type="checkbox" ref="checkbox" class="checkbox" :checked="checked">
                </div>
                <div class="image-col">
                    <div v-if="media.thumbnail" class="media-img" :style="{ backgroundImage: 'url(\'' + addslashes(media.thumbnail) + '?' + thumbnailVersion + '\')' }" :title="media.name"></div>
                    <div v-else class="media-img" :title="media.name">
                        {{ media.extension }}
                    </div>
                </div>
            </div>
            <div class="detail-col">
                <div class="filename" @click="onSelect">{{ media.file_name }}</div>
                <div class="title" @click="onSelect" style="display: none;">{{ media.title }}</div>
                <div class="path" v-if="searchedQ != ''">{{ getFolderPath(media.folder_path) }}</div>
                <div class="more-action">
                    <div class="btn-group">
                        <div @click="dropdownOpened = !dropdownOpened" class="dropdown">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </div>
                        <div v-if="dropdownOpened" class="dropdown-menu dropdown-menu-end">
                            <button class="dropdown-item" @click="openMediaModal">Edit</button>
                            <button class="dropdown-item active-danger" @click="removeConfirm">Delete</button>
                        </div>
                    </div>
                </div>
                <div class="info">
                    <div class="info-left">
                        <div>{{ dateFormat(media.created_at) }}</div>
                        <div v-if="media.post_medias?.length != 0">Selected: {{ media.post_medias?.length }}</div>
                    </div>
                    <div class="info-right">{{ bytesToSize(media.size) }} </div> 
                </div>
            </div>
        </div>
        <b-modal ref="removeConfirmModal" title="Confirm to Delete" @ok="remove" ok-variant="danger" ok-title="Delete">
            <p class="my-4">Confirm to delete "<b><span v-text="media.file_name"></span></b>" ?</p>
        </b-modal>
    </div>
</template>
<script>
    import helper from '../../config/helper';
    export default {
        props: ['media', 'modelValue', 'searchedQ', 'isSingle'],
        emits: ['select', 'update', 'delete'],
        mixins: [helper],
        computed: {
            checked: function(){
                var self = this;

                return !!_.find(this.modelValue, function(o) {
                    return o.id == self.media.id;
                });
            }
        },
        data: function() {
            return {
                thumbnailVersion: 0,
                dropdownOpened: false,
            }
        },
        created: function(){

        },
        mounted: function() {
            // Add click event listener to document to handle dropdown close
            document.addEventListener('click', this.handleClickOutside);
        },
        unmounted: function() {
            // Clean up event listener
            document.removeEventListener('click', this.handleClickOutside);
        },
        methods: {
            handleClickOutside: function(event) {
                // Close dropdown if click is outside dropdown
                if (this.dropdownOpened && !event.target.closest('.dropdown')) {
                    this.dropdownOpened = false;
                }
            },
            getFolderPath: function(folder_path){
                return folder_path.replace(/^media/, '');
            },
            removeConfirm: function(){
                 this.$refs['removeConfirmModal'].show()
            },
            remove: function(){
                var self = this;
                var params = new URLSearchParams();
                params.append('id', this.media.id);
                axios.post(config.media_library.endpoints.delete_media, params)
                    .then(function (response) {
                        var data = response.data;
                        if(data.status == 'success'){
                            self.$emit('delete', self.media);
                        }
                    })
                    .catch(function (error) {
                        console.log(error);
                    })
                    .then(function () {

                    }
                );
            },
            onSelect: function(){
                this.$emit('select', this.media);
            },
            isChecked: function(){
                return this.checked;
            },
            openMediaModal: function(){
                this.$emit('open-media-modal', this.media)
            },
        }
    }
</script>
