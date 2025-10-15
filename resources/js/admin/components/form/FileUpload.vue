<template>
    <div :class="'form-control ' + classes">
        <input v-if="!readOnly" type="file" :name="name" @change="onChange">
        <div v-if="filename && !removed" class="file-cell mt-3">
            <a target="_blank" :href="url" class="d-inline-block file-link">
                <div v-text="filename"></div>
            </a>
            <a v-if="!readOnly && canRemove" @click="remove" href="javascript:void(0);" class="d-inline-block ms-3 text-danger">Remove</a>
        </div>
        <div v-if="removed" class="mt-3">
            <input type="hidden" name="remove_files[]" :value="name">
            <a href="javascript:void(0);" @click="undoRemoved">Undo Removed</a>
        </div>
        
    </div>
</template>

<script>
    export default {
        props: {
            name: String,
            classes: String,
            filename: String,
            url: String,
            readOnly: Boolean,
            canRemove: {
                type: Boolean,
                default: true,
            },
            removeConfirm: {
                type: Boolean,
                default: false,
            },
            removeConfirmMessage: {
                type: String,
                default: 'Are you sure to remove this file?'
            },
        },
        data: function() {
            var self = this;
            return {
                file: null,
                removed: false,
            }
        },
        computed: {

        },
        mounted: function(){

        },
        methods: {
            remove: function(){
                if(this.removeConfirm){
                    if(confirm(this.removeConfirmMessage)){
                        this.confirmRemove();
                    }
                }else{
                    this.confirmRemove();
                }
            },
            confirmRemove: function(){
                this.removed = true;
                this.$emit('remove');
            },
            undoRemoved: function(){
                this.removed = false;
                this.$emit('undo-removed');
            },
            onChange: function(e){
                this.$emit('change', e.target.value);
            }
        }
    }
</script>
