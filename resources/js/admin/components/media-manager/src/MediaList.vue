<template>
    <div class="media-list-container">
        
        <modal ref="moveFilesModal" :options="modalOptions">
            <vue3-tree-vue
                ref="tree2"
                :items="movePopupFolders"
                @onSelect="folderSelect"
            >
                <template v-slot:item-prepend-icon="treeViewItem">
                    <img src="/assets/admin/images/folder.png"
                       alt="folder"
                       height="20" width="20" />
                </template>
            </vue3-tree-vue>
        </modal>
        <div v-if="showMediasOrLoading" class="mb-3">
            <div v-if="!loading">
                <div v-if="searchedQ != ''" class="d-inline-block mr-3">
                    <span class="mr-1">Search: <b>{{ searchedQ }}</b> </span>
                    <a href="javascript:void(0);" @click="resetSearch">Reset</a>
                </div>
                <div class="d-inline-block mr-3">Total: {{ medias.length }} File(s). Drop files here to upload.</div>
                <div v-if="internalSelectedMedias.length > 0" class="d-inline-block">{{ internalSelectedMedias.length }} File(s) Selected</div>
            </div>
            <div v-else>Loading...</div>
        </div>
        <div v-show="showMedias && !isSingle && medias.length > 0" class="media-list-action-row">
            <ul class="action-list" _v-show="medias.length > 0">
                <li class="checkbox-col"><input type="checkbox" @change="selectAll" :checked="selectedAll"></li>
                <li><button class="btn btn-sm btn-primary" :disabled="internalSelectedMedias.length == 0" @click="moveFilesPopup">Move</button></li>
                <li><button class="btn btn-sm btn-danger" :disabled="internalSelectedMedias.length == 0" @click="deleteFilesPopup">Delete</button></li>
            </ul>
        </div>
        <div v-show="showMedias" class="media-list">
            <media v-for="media in medias" :media="media" :searched-q="searchedQ" :key="media.id" @select="onSelectMedia" @update="onUpdateMedia" @delete="onDeleteMedia" v-model="internalSelectedMedias" :is-single="isSingle" @open-media-modal="openMediaModal"></media>
        </div>
        <div v-if="searchedQ == ''" class="media-list-placeholder">
            <div v-if="folders.length > 0 && folders[0].id == 0 && folders[0].children.length == 0">
                Create a folder to store your first file
            </div>
            <div v-else-if="selectedFolder && selectedFolder.is_root">
                Please choose a folder
            </div>
        </div>
    </div>
</template>


<script>
    import Media from './Media';
    import { toRaw } from 'vue';

    export default {
        components: {
            'media': Media,
        },
        props: ['modelValue', 'medias', 'selectedFolder', 'uploadProgress', 'loading', 'searchedQ', 'folders', 'isSingle'],
        emits: ['input', 'select-media', 'update-medias', 'delete-medias', 'update-loading', 'reset-search'],

        computed: {
            internalSelectedMedias: {
                set(value){
                    this.$emit('input', value);
                },
                get(){
                    return this.modelValue;
                }
            },
            selectedAll: function(){
                return this.internalSelectedMedias.length != 0 && this.internalSelectedMedias.length == this.medias.length;
            },
            showMediasOrLoading: function(){
                return (this.selectedFolder && !this.selectedFolder.is_root) || this.searchedQ != '';
            },
            showMedias: function(){
                return this.showMediasOrLoading && !this.loading;
            }
        },
        data: function() {
            return {
                modalOptions: {
                    ok: function(){},
                    cancel: function(){}
                },
                selectedMoveFolder: null,
                dropzoneOptions: {
                    url: config.media_library.endpoints.upload,
                    thumbnailWidth: 90,
                    thumbnailHeight: 90,
                    headers: { "X-CSRF-TOKEN": config.csrf_token },
                    // dictDefaultMessage: "<i class='fa fa-cloud-upload'></i> Drop files here to upload"
                },
                cancelSource: null,
                movePopupFolders: [],
            }
        },
        created: function(){

        },
        mounted: function(){
            
        },
        methods: {
            folderSelect: function(node){
                if (!node) return;
                
                this.selectedMoveFolder = node;
                if (this.selectedMoveFolder && this.selectedFolder) {
                    this.modalOptions.okDisabled = (this.selectedMoveFolder.id == this.selectedFolder.id);
                } else {
                    this.modalOptions.okDisabled = true;
                }
            },
            selectAll: function(e){
                var medias = !this.selectedAll ? this.medias : [];
                this.$emit('select-media', medias);
            },
            getMediasInFolder: function(folder){
                var self = this;
                if(this.cancelSource){
                    this.cancelSource.cancel();
                    this.cancelSource = null;
                }

                var CancelToken = axios.CancelToken;
                var source = CancelToken.source();
                this.cancelSource = source;
                this.$emit('update-loading', true);
                axios.get(config.media_library.endpoints.medias_in_folder + '/' + folder.id, {
                    cancelToken: source.token
                }).then(function (response) {
                    var data = response.data;

                    if(data.status == 'success' && data.folder && data.folder.id == self.selectedFolder.id){
                        self.$emit('update-medias', data.medias)
                        $('.media-list').scrollTop(0);
                    }
                })
                .catch(function (error) {
                    console.log(error);
                })
                .then(function () {
                    self.cancelSource = null;
                    self.$emit('update-loading', false);
                });
            },
            deleteFilesPopup: function(){
                this.$emit('show-modal', {
                    title: 'Delete Files',
                    description: 'Confirm to delete ' + this.internalSelectedMedias.length + ' file(s)?',
                    okAction: 'delete-files'
                });
            },
            deleteFiles: function(){
                var self = this;
                var ids = _.map(this.internalSelectedMedias, 'id');
                var params = new URLSearchParams();
                params.append('id', ids);
                axios.post(config.media_library.endpoints.delete_media, params)
                    .then(function (response) {
                        var data = response.data;
                        if(data.status == 'success'){
                            var medias = _.reject(self.medias, function(media) {
                                return _.indexOf(ids, media.id) >= 0;
                            });
                            self.$emit('select-media', []);
                            self.$emit('update-medias', medias)
                        }
                    })
                    .catch(function (error) {
                        console.log(error);
                    })
                    .then(function () {

                    }
                );
            },
            moveFilesPopup: function(){
                const foldersCopy = _.cloneDeep(toRaw(this.folders));
                
                if (foldersCopy.length > 0) {
                    foldersCopy[0].disabled = true;
                }

                this.movePopupFolders = foldersCopy;
                
                this.modalOptions = {
                    title: 'Move Files',
                    description: 'Move file(s) to:',
                    okDisabled: true,
                    ok: this.moveFiles,
                    cancel: function(){}
                }
                
                this.$refs.moveFilesModal.showModal();
                
                
            },
            moveFiles: function(){
                var self = this;
                this.checkedAll = false;
                if(!this.selectedMoveFolder || this.selectedMoveFolder.id == 0){
                    return;
                }
                var folder_id = this.selectedMoveFolder.id;
                var ids = _.map(this.internalSelectedMedias, 'id');
                var deleting_medias = this.internalSelectedMedias;
                var params = new URLSearchParams();
                params.append('id', ids);
                params.append('folder_id', folder_id);
                axios.post(config.media_library.endpoints.move_media, params)
                    .then(function (response) {
                        var data = response.data;
                        if(data.status == 'success'){
                            self.$emit('delete-medias', deleting_medias);
                        }
                    })
                    .catch(function (error) {
                        console.log(error);
                    })
                    .then(function () {

                    }
                );
            },
            onSelectMedia: function(media){
                var medias = _.xorBy(this.internalSelectedMedias, [media], 'id');
                this.$emit('select-media', medias);
            },
            onUpdateMedia: function(media){
                var updated_medias = _.map(this.medias, function(a) {
                    return a.id === media.id ? media : a;
                });
                this.$emit('update-medias', updated_medias);
            },
            onDeleteMedia: function(media){
                this.$emit('delete-medias', [media]);
            },
            resetSearch: function(){
                this.$emit('reset-search');
            },
            openMediaModal: function(media){
                this.$emit('open-media-modal', media)
            }
            
        }
    }
</script>
