<template>
    <div :class="'media-manager' + (isSingle ? ' is-single' : '' ) + ((this.showDropzone && !this.selectedRootFolder) ? ' opened-dropzone' : '')" :data-uploading="uploading" ref="manager">
        <modal ref="modal" :options="modalOptions"></modal>
        <media-detail-modal v-if="modalMedia" ref="mediaModal" :media="modalMedia" @update="onUpdateModalMedia"></media-detail-modal>
        <div class="media-manager-inner justify-content-center">
            <div class="card card-default">
                <div class="card-header d-flex justify-content-between">
                    <div class=""><h5 class="mb-0 fw-normal">Media Manager</h5></div>
                    <a href="javascript:void(0);" @click="close">
                        <i class="fa fa-close"></i>
                    </a>
                </div>
                <div class="media-manager-body card-body">
                    <div class="upload-progress-bar" :data-progress="uploadProgress" :style="{'width': (uploadProgress + '%'), 'opacity': uploadProgressOpacity}"></div>
                    <div class="media-manager-body-top">
                        <ul class="action-list">
                            <li><button class="btn btn-sm btn-primary" :disabled="selectedRootFolder" @click="switchDropzone">Upload</button></li>
                            <li><button class="btn btn-sm btn-secondary" @click="addFolderPopup">Add Folder</button></li>
                            <li><button class="btn btn-sm btn-secondary" :disabled="selectedFirstFolder" @click="renameFolderPopup">Rename Folder</button></li>
                            <li><button class="btn btn-sm btn-outline-danger" :disabled="selectedFirstFolder" @click="deleteFolderPopup">Delete Folder</button></li>
                        </ul>
                        <div class="media-search-col">
                            <div class="media-search-col-inner">
                                <i class="fa fa-search"></i>
                                <input type="search" name="q" v-model="q" @keyup.enter="search" @search="search" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="upload-file-container clearfix">
                        <div class="float-right" v-if="watermark">
                            <label for="input-watermark">
                                <input id="input-watermark" type="checkbox" name="watermark" v-model="addWatermark">
                                Add Watermark
                            </label>
                        </div>
                        <div class="clearfix"></div>
                        <vue-dropzone ref="dropzone" id="dropzone" :options="dropzoneOptions" @vdropzone-sending="dropzoneSending" @vdropzone-success="dropzoneUploadSuccess" @vdropzone-drop="dropzoneDrop" @vdropzone-total-upload-progress="onUploadProgress" @vdropzone-complete-multiple="onCompleteMultiple"></vue-dropzone>
                    </div>

                    <div class="media-manager-conten-container">

                        <splitpanes class="media-manager-content clearfix">
                            <pane class="tree-col" size="17">
                                <div v-if="fetchingFolders">Loading...</div>
                                <vue3-tree-vue
                                    ref="tree"
                                    :items="folders"
                                    @onSelect="folderSelect"
                                >
                                    <template v-slot:item-prepend-icon="treeViewItem">
                                        <img src="/assets/admin/images/folder.png"
                                           alt="folder"
                                           height="20" width="20" />
                                    </template>
                                </vue3-tree-vue>
                            </pane>
                            <pane class="mediaList-col">
                                <div class="mediaList-col-inner" :data-is-drag-over="isDragOver" @dragenter="dragEnterHander" @dragover="dragOverHandler" @dragleave="dragLeaveHandler" @drop="dropFile">
                                    <media-list
                                        v-if="!isDragOver"
                                        :medias="medias"
                                        :selected-folder="selectedFolder"
                                        :upload-progress="uploadProgress"
                                        :loading="loading"
                                        :searched-q="searchedQ"
                                        :is-single="isSingle"
                                        :folders="folders"
                                        ref="mediaList"
                                        v-model="selectedMedias"
                                        @select-media="onSelectMedia"
                                        @update-medias="onUpdateMedias"
                                        @delete-medias="onDeleteMedias"
                                        @update-loading="onUpdateLoading"
                                        @reset-search="resetSearch"
                                        @show-modal="handleShowModal"
                                        @open-media-modal="openMediaModal"
                                    >
                                            
                                    </media-list>
                                   
                                    <div v-if="isDragOver" class="media-list-dropzone">
                                        <div>Drop files here to upload</div>
                                    </div>

                                </div>
                            </pane>    
                        </splitpanes>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="">
                        <ul class="breadcrumb media-breadcrumb">
                            <li v-for="folder in getSelectedFolderTree()" class="breadcrumb-item">
                                <a href="#" @click="clickBreadcrumb(folder)" v-text="folder.name"></a>
                            </li>
                        </ul>
                    </div>
                    <div class="manager-footer-right" v-if="caller && !isSingle">
                        <div class="d-inline-block me-2">Selected {{ selectedMedias.length }} File(s) </div>
                        <a href="javascript:void(0);" class="btn btn-primary" @click="selectFilesToGallery">
                            Select
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import helper from '../config/helper';
    import MediaList from './src/MediaList';
    import MediaDetailModal from './src/MediaDetailModal';
    import { onMounted, getCurrentInstance, useTemplateRef } from 'vue';
    import { Splitpanes, Pane } from 'splitpanes'
    import 'splitpanes/dist/splitpanes.css'
    export default {
        components: {
            'media-list': MediaList,
            Splitpanes,
            Pane,
            'media-detail-modal': MediaDetailModal,
        },
        mixins: [helper],
        props: ["allowBulkSelect", "watermark", 'rootId', 'lastBrowseFolderId'],

        data: function() {
            var self = this;
           return {
                folders: [],
                dropzoneOptions: {
                    url: config.media_library.endpoints.upload,
                    // thumbnailWidth: 90,
                    // thumbnailHeight: 90,
                    headers: { "X-CSRF-TOKEN": config.csrf_token },
                    dictDefaultMessage: "<i class='fa fa-cloud-upload'></i> Drop files here to upload",
                    acceptedFiles: "image/*,application/*,video/*,audio/*,text/*",
                    addRemoveLinks: true,
                    timeout: 300000,
                    // autoProcessQueue: false
                },
                showDropzone: false,
                modalOptions: {
                    textInputModel: '',
                    ok: function(){},
                    cancel: function(){}
                },
                selectedRootFolder: this.rootId == 0,
                isSingle: false,
                selectedMedias: [],
                caller: null,
                addWatermark: true,
                initFolderSelected: false,
                selectedFirstFolder: true,
                isDragOver: false,
                medias: [],
                selectedFolder: {
                    is_root: this.rootId == 0,
                },
                uploadProgress: 0,
                uploadProgressOpacity: 0,
                q: '',
                searchedQ: '',
                loading: false,
                fetchingFolders: true,
                lastGallery: null,
                openFolderId: null,
                modalAction: null,
                modalMedia: null,
           }
        },
        computed: {
            newFolderName: function(){
                return this.modalOptions.textInputModel;
            },
            uploading: function(){
                return this.uploadProgress != 0 && this.uploadProgress != 100;
            }
        },
        created: function(){
        },
        mounted: function(){
            this.selectedFolder = this.folders[0];
            this.loadFolders();
        },
        methods: {
            handleShowModal(options) {
                this.modalOptions = {
                    title: options.title,
                    description: options.description,
                    ok: () => {
                        if (options.okAction === 'delete-files') {
                            this.$refs.mediaList.deleteFiles();
                        }
                    },
                    cancel: function(){}
                };
                this.$refs.modal.showModal();
            },
            loadFolders: function(){
                var self = this;
                axios.get(config.media_library.endpoints.folders)
                .then(function(response){

                    var folders = [{
                        name: "Media Library",
                        expanded: true,
                        id: String(self.rootId),
                        opened: true,
                        is_root: self.rootId == 0,
                        icon: config.media_library.dir.icon,
                        children: response.data
                    }]
                    
                    self.folders = folders;
                    self.fetchingFolders = false;
                    self.openLastFolder();
                })
            },
            switchDropzone: function() {
                this.showDropzone = !this.showDropzone;
            },
            dragEnterHander: function(e){
                console.log(this.selectedRootFolder)
                if(this.selectedRootFolder){
                    return;
                }
                e.stopPropagation();
                e.preventDefault();

                this.isDragOver = true;
            },
            dragOverHandler: function(e){
                if(this.selectedRootFolder){
                    return;
                }
                e.stopPropagation();
                e.preventDefault();
            },
            dragLeaveHandler: function(e){
                if(this.selectedRootFolder){
                    return;
                }
                e.stopPropagation();
                e.preventDefault();
                this.isDragOver = false;
            },
            dropFile: function(e){
                if(this.selectedRootFolder){
                    return;
                }
                e.stopPropagation();
                e.preventDefault();
                var self = this;
                this.isDragOver = false;
                this.$nextTick(function(){
                    var eventClone = new event.constructor(e.type, {
                        dataTransfer: e.dataTransfer
                    }) 
                    self.$refs.dropzone.dropzone.element.dispatchEvent(eventClone);
                })
            },
            clickBreadcrumb: function(folder){
                if(folder.disabled){
                    return;
                }
                this.selectFolder(folder.id);
            },
            search: function(e){
                if(this.loading){
                    return;
                }
                var self = this;

                this.selectedMedias = [];

                if(this.q == ''){
                    this.resetSearch();
                    return;
                }

                this.loading = true;
                self.searchedQ = self.q;

                axios.get(config.media_library.endpoints.search, {
                    params: {
                        q: this.q,
                    }
                })
                .then(function (response) {
                    var data = response.data;
                    if(data.status == 'success'){
                        self.medias = data.medias;
                    }
                })
                .catch(function (error) {
                    console.log(error);
                })
                .then(function () {
                    self.loading = false;
                });
            },
            resetSearch: function(){
                this.selectedMedias = [];
                this.q = '';
                this.searchedQ = '';
                this.$refs.mediaList.getMediasInFolder(this.getSelectedFolder());
            },
            clearAllSelected(nodes) {
                if (!nodes) return;
                nodes.forEach(node => {
                    node.selected = false;
                    if (node.children && node.children.length > 0) {
                        this.clearAllSelected(node.children);
                    }
                });
            },
            folderSelect: function(item) {
                // 先清除所有 selected
                this.clearAllSelected(this.folders);

                if(this.getSelectedFolder().id == item.id){
                    // return;
                }
                this.q = '';
                this.searchedQ = '';
                this.uploadProgressOpacity = 0;
                this.uploadProgress = 0;
                this.selectedMedias = [];
                this.selectedFolder = item;
                this.selectedFolder.selected = true;
                this.selectedFolder.expanded = true;
                this.selectedRootFolder = this.getSelectedFolder().is_root;
                this.selectedFirstFolder = (this.getSelectedFolder().id == this.rootId);
                this.$refs.mediaList.getMediasInFolder(this.getSelectedFolder());
            },
            getSelectedFolder: function(){
                if(!this.selectedFolder){
                    this.selectedFolder = this.folders[0];
                }
                return this.selectedFolder;
            },
            getSelectedFolderTree: function(){
                // Always start with "Media Library"
                const root = {
                    id: this.folders[0]?.id,
                    name: this.folders[0]?.name,
                };

                if(this.searchedQ != ''){
                    return [
                        root,
                        {
                            id: 'search',
                            name: 'Search: ' + this.searchedQ,
                            disabled: true,
                        }
                    ];
                }

                if(!this.selectedFolder){
                    return [root];
                }

                var folder = this.selectedFolder;
                var tree = this.getFolderPath(folder, this.folders);

                // Remove root if already included, then prepend our hardcoded root
                if (tree.length && tree[0].id === root.id) {
                    tree.shift();
                }
                return [root, ...tree];
            },
            findNodeById(nodes, targetId) {
              for (const node of nodes) {
                if (node.id == targetId) {
                  return node;
                }
                if (node.children && node.children.length > 0) {
                  const found = this.findNodeById(node.children, targetId);
                  if (found) return found;
                }
              }
              return null;
            },

            getFolderPath(selectedFolder, folders) {
              const path = [selectedFolder];
              let current = selectedFolder;
              while (true) {
                const parentId = current.parent_id;
                if (parentId == null) break; 
                const parentNode = this.findNodeById(folders, parentId);
                if (!parentNode) break;
                path.unshift(parentNode);
                current = parentNode;
              }
              
              return path;
            },
            
            dropzoneDrop: function(event){
                this.uploadProgress = 0;
                this.uploadProgressOpacity = 1;
            },
            dropzoneSending: function(file, xhr, formData){
                this.updatingFolder = this.getSelectedFolder();
                formData.append("watermark", this.addWatermark);
                if(file.fullPath){
                    formData.append("fullPath", file.fullPath);
                }
                formData.append('folder_id', this.getSelectedFolder().id);
                formData.append("id", config.id);
            },
            dropzoneUploadSuccess: function(file, response){
                var self = this;
                if(response.status == 'success'){
                    this.$refs.dropzone.removeFile(file);
                    if(response.uploaded_file.folder_id == this.updatingFolder.id){
                        this.medias.unshift(response.uploaded_file);
                        if(!this.isSingle){
                            this.selectedMedias.unshift(response.uploaded_file)
                        }
                    }
                    this.updatingFolder.children = response.folder_tree;
                    this.updatingFolder.opened = true;
                }
            },
            onUploadProgress: function(totalUploadProgress, totalBytes, totalBytesSent){
                if(totalUploadProgress > this.uploadProgress){
                    this.uploadProgress = totalUploadProgress;
                }
            },
            onCompleteMultiple: function(){
                console.log('onCompleteMultiple')
            },
            addFolderPopup: function(){

                this.modalOptions = {
                    title: 'Add Folder',
                    description: 'Enter the folder name:',
                    textInput: true,
                    textInputModel: '',
                    ok: this.addFolder,
                    cancel: function(){}
                }
                this.$refs.modal.showModal();
            },
            renameFolderPopup: function(){
                this.modalOptions = {
                    title: 'Rename Folder',
                    description: 'Enter the new folder name:',
                    textInput: true,
                    textInputModel: this.getSelectedFolder().name,
                    ok: this.renameFolder,
                    cancel: function(){}
                }
                this.$refs.modal.showModal();
            },
            deleteFolderPopup: function(){
                this.modalOptions = {
                    title: 'Delete Folder',
                    description: 'Confirm to delete folder \'' + this.getSelectedFolder().name + '\' ? All sub folders and files will be deleted (Irreversible)',
                    ok: this.deleteFolder,
                    cancel: function(){}
                }
                this.$refs.modal.showModal();
            },
            addFolder: function(){
                var self = this;
                this.updatingFolder = this.getSelectedFolder();
                var params = new URLSearchParams();
                params.append('parent_folder_id', this.selectedFolder.id);
                params.append('new_folder_name', this.newFolderName);
                
                axios.post(config.media_library.endpoints.create_folder, params)
                    .then(function (response) {
                        var data = response.data;
                        if(data.status == 'success'){
                            self.modalOptions.textInputModel = '';
                            if(data.folder.is_new){
                                if (!self.updatingFolder.children) {
                                    self.updatingFolder.children = [];
                                }
                                
                                self.updatingFolder.children.push({
                                    id: data.folder.id,
                                    name: data.folder.name,
                                    icon: config.media_library.dir.icon,
                                    children: []
                                });
                                
                                self.folders = [...self.folders];

                                self.$nextTick(function(){
                                    self.selectFolder(data.folder.id, false);
                                });
                            } else {
                                alert('Folder "' + data.folder.name + '" already exists');
                            }
                        }
                    })
                    .catch(function (error) {
                        console.log(error);
                    })
                    .then(function () {

                    }
                );
            },
            renameFolder: function(){
                var self = this;
                this.updatingFolder = this.getSelectedFolder();
                var params = new URLSearchParams();
                params.append('folder_id', this.selectedFolder.id);
                params.append('new_folder_name', this.newFolderName);
                
                axios.post(config.media_library.endpoints.rename_folder, params)
                    .then(function (response) {
                        var data = response.data;
                        if(data.status == 'success'){
                            self.modalOptions.textInputModel = '';
                            self.updatingFolder.name = data.folder.name;
                        }
                    })
                    .catch(function (error) {
                        console.log(error);
                    })
                    .then(function () {

                    }
                );
            },
            moveFolderBefore: function(node, item, draggedItem, e){
                this.movingFolder = draggedItem;
            },
            moveFolder: function(node, item, e){
                var self = this;
                var params = new URLSearchParams();
                params.append('folder_id', this.movingFolder.id);
                params.append('destination_folder_id', item.id);
                
                axios.post(config.media_library.endpoints.move_folder, params)
                    .then(function (response) {
                        var data = response.data;
                        if(data.status == 'success'){
                            self.movingFolder.name = data.folder.name;
                        }
                    })
                    .catch(function (error) {
                        console.log(error);
                    })
                    .then(function () {
                        self.movingFolder = null;
                    }
                );
                
            },
            deleteFolder: function(){
                var self = this;
                this.updatingFolderNode = this.selectedFolder;

                var params = new URLSearchParams();
                params.append('folder_id', this.selectedFolder.id);
                
                axios.post(config.media_library.endpoints.delete_folder, params)
                    .then(function (response) {
                        var data = response.data;
                        if(data.status == 'success'){
                            // Find and remove the folder from its parent's children array
                            const removeFromParent = (folders, targetId) => {
                                for (const folder of folders) {
                                    if (folder.children && folder.children.length > 0) {
                                        const index = folder.children.findIndex(child => child.id === targetId);
                                        if (index !== -1) {
                                            folder.children.splice(index, 1);
                                            return true;
                                        }
                                        if (removeFromParent(folder.children, targetId)) {
                                            return true;
                                        }
                                    }
                                }
                                return false;
                            };
                            
                            // Remove the folder from the folders tree
                            removeFromParent(self.folders, self.updatingFolderNode.id);
                            
                            // Force reactivity update
                            self.folders = [...self.folders];
                            
                            // Select the parent folder
                            const parentId = self.updatingFolderNode.parent_id || self.rootId;
                            self.selectFolder(parentId);
                        } else {
                            if(data.message){
                                alert(data.message)
                            }
                        }
                    })
                    .catch(function (error) {
                        console.log(error);
                    })
                    .then(function () {

                    }
                );
            },
            open: function(caller, isSingle = false, lastGallery = false, folderId = false){
                var self = this;
                this.caller = caller;
                this.isSingle = isSingle;
                this.selectedMedias = []
                this.$parent.mediaManagerShown = true;
                if(this.initFolderSelected){
                    return;
                }

                if(!folderId){
                    folderId = this.lastBrowseFolderId || this.rootId;
                }

                this.lastGallery = lastGallery;
                this.openFolderId = folderId;

                if(!this.fetchingFolders){
                    this.openLastFolder();
                }

            },
            openLastFolder: function(){
                var self = this;
                if(this.lastGallery || this.openFolderId){
                    this.initFolderSelected = true;
                    var folderId = null;
                    
                    // Prioritize lastGallery's folder
                    if(this.lastGallery && this.lastGallery.folder_id){
                        folderId = this.lastGallery.folder_id;
                    } else if(this.openFolderId) {
                        folderId = this.openFolderId;
                    } else {
                        folderId = this.rootId;
                    }

                    this.$nextTick(function(){
                        self.selectFolder(folderId, true)
                    })
                }
            },
            selectFolder: function(folder_id, openParentFolders){
                // Find the node by ID using updated method for Vue 3
                this.targetFolder = null;
                const findAndSelectNode = (nodes, targetId) => {
                    for (const node of nodes) {
                        if (node.id == targetId) {
                            this.targetFolder = node;
                            return true;
                        }
                        if (node.children && node.children.length > 0) {
                            // If target is in children, and we need to open parent folders
                            const foundInChildren = findAndSelectNode(node.children, targetId);
                            if (foundInChildren && openParentFolders) {
                                node.opened = true;
                                node.expanded = true;
                            }
                            if (foundInChildren) return true;
                        }
                    }
                    return false;
                };

                findAndSelectNode(this.folders, folder_id);

                if(this.targetFolder) {
                    // Update selected folder and trigger folder selection
                    this.folderSelect(this.targetFolder);
                }
            },
            close: function() {
                this.$parent.mediaManagerShown = false;
            },
            selectFilesToGallery: function(){
                if(typeof this.caller == 'function'){
                    var media = this.selectedMedias[0];
                    this.caller(media.path, {title: media.title});
                }else{
                    if(this.isSingle){
                        this.caller.galleries = this.selectedMedias;
                    }else{
                        this.caller.galleries =  _.unionBy(this.caller.galleries, this.selectedMedias, 'id');
                    }
                }
                this.close();
            },
            onSelectMedia: function(medias){
                this.selectedMedias = medias;

                if(this.caller && this.isSingle){
                    return this.selectFilesToGallery();
                }
            },
            onUpdateMedias: function(medias){
                this.medias = medias;
            },
            onDeleteMedias: function(medias){

                var ids = _.map(medias, 'id');

                var updated_medias = _.reject(this.medias, function(a) {
                    return ids.indexOf(a.id) != -1;
                });

                this.medias = updated_medias;

                var selected_medias = _.reject(this.selectedMedias, function(a) {
                    return ids.indexOf(a.id) != -1;
                });

                this.selectedMedias = selected_medias;
            },
            onUpdateLoading: function(loading){
                this.loading = loading;
            },
            openMediaModal: function(media){
                var self = this;
                this.modalMedia = media;
                requestAnimationFrame(() => {
                    self.$refs.mediaModal.showModal();
                })
            },
            onUpdateModalMedia: function(media){
            },
        }
    }
</script>
