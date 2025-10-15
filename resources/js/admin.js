/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import './bootstrap';

import { createApp } from 'vue/dist/vue.esm-bundler';
import { markRaw } from 'vue';

import { createBootstrap, BTabs, BTab, BCard, BFormRadioGroup} from 'bootstrap-vue-next';
import Vue3TreeVue from 'vue3-tree-vue';
import 'vue3-tree-vue/dist/style.css';
import vueDropzone from 'vue2-dropzone-vue3'
import draggable from 'vuedraggable';

import 'vue-cropper/dist/index.css'
import { VueCropper }  from "vue-cropper";

import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';
import moment from 'moment';
import { Sketch } from '@ckpack/vue-color';
import VueMultiselect from 'vue-multiselect';
import 'vue-multiselect/dist/vue-multiselect.css';
import { ModelSelect } from 'vue-search-select';
import 'vue-search-select/dist/VueSearchSelect.css';
import VueAutosuggest from "vue-autosuggest";
import 'photoswipe/style.css';

import VueTimymce from '@tinymce/tinymce-vue';

import Modal from './admin/components/media-manager/src/Modal.vue';
import MediaManager from './admin/components/media-manager/MediaManager.vue';
import GalleryList from './admin/components/media-manager/src/GalleryList.vue';

import Row from './admin/components/form/Row.vue';
import Repeater from './admin/components/form/Repeater.vue';
import RepeaterRow from './admin/components/form/RepeaterRow.vue';
import RepeaterCol from './admin/components/form/RepeaterCol.vue';
import SlotWrapper from './admin/components/form/SlotWrapper.vue';
import InputWrapper from './admin/components/form/InputWrapper.vue';
import LanguagesTab from './admin/components/form/LanguagesTab.vue';
import TextInput from './admin/components/form/TextInput.vue';
import TextArea from './admin/components/form/TextArea.vue';
import Editor from './admin/components/form/Editor.vue';
import Radio from './admin/components/form/Radio.vue';
import SelectMenu from './admin/components/form/SelectMenu.vue';
import AutoComplete from './admin/components/form/AutoComplete.vue';
import MediaSelect from './admin/components/form/MediaSelect.vue';
import FileUpload from './admin/components/form/FileUpload.vue';
import * as coreui from '@coreui/coreui';
import 'simplebar';
import 'simplebar/dist/simplebar.min.css';

window.coreui = coreui;
window.moment = moment;

if(record){
    var recordStatus = {
        data: {
            status: {
                selected: record.is_show,
                options: [
                    { text: 'Online', value: '1' },
                    { text: 'Offline', value: '0' },
                ],
                datepicker: {
                    date: null,
                    options: {
                        format: 'YYYY-MM-DD HH:mm',
                        useCurrent: false,
                        showClear: true,
                        showClose: true,
                    }
                }
            },
            datepickerOptions: {
                format: 'YYYY-MM-DD',
                useCurrent: true,
                showClear: true,
                showClose: true,
            }
        }
    }
    mixins.push(recordStatus);

    _.mixin({
        'languagesValues': function(field, languages) {
            if(typeof languages == 'undefined'){
                languages = record.languages;
            }
            return _.transform(languages, function(result, item, language_code){
                result[language_code] = item[field];
            })

        }
    });
}

var editorParams = {
    computed: {
        editorParams: function(){
            var self = this;
            return {
                content_css: [
                    'assets/frontend/common/css/website.css',
                ],
                plugins: [
                  "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                  "searchreplace wordcount visualblocks visualchars code fullscreen",
                  "insertdatetime media nonbreaking save table directionality",
                  "emoticons template paste"
                ],
                toolbar1: "undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
                toolbar2: "print preview media | forecolor backcolor emoticons fontselect fontsizeselect charmap",
                image_advtab: true,
                image_title: true,
                image_alt: true,
                image_description: false,
                height : 350,
                relative_urls: true,
                document_base_url: this.config.base_url,
                fontsize_formats: "8px 10px 11px 12px 13px 14px 15px 16px 17px 18px 19px 20px 21px 22px 24px 26px 28px 30px 32px 34px 36px 40px",
                color_map: [
                    "007883", "",
                    "ec008c", "",
                    "29abe2", "",
                    "ca63ff", "",
                    "272727", "",
                    "71d2d0", "",
                    "ffcb6e", "",
                    "004ebc", "",
                    "e72ada", "",
                    "ec1d24", "",
                    "ef6d00", "",
                    "68b6ce", "",
                    "000000", "",
                    "ffffff", "",
                ],
                templates: [

                ],
                file_picker_types: 'image',
                file_picker_callback: function (cb, value, meta) {
                    self.openMediaManager(cb, true);
                },
                init_instance_callback: function(){
                    tinyMCE.triggerSave();
                    window.initialMainFormState = getMainFormSerialize();
                },
                setup: function(editor) {
                    editor.on('init', function(e) {
                        self.inited_editor_count ++;
                        if(self.inited_editor_count >= tinymce.editors.length){
                            $('.button-row').removeAttr('disabled');
                        }
                    });

                    editor.on('change', function(e) {
                        tinyMCE.triggerSave();
                    });
                }
            }
        }
    }
}

mixins.push(editorParams);

const app = createApp({
    mixins: mixins,
    data() {
        return {
            record: record,
            records: records,
            languages: languages,
            medias: medias,
            config: config,
            mediaManagerShown: false,
            mediaManagerIsSingle: false,
            r_index: -1,
            selected_bulk_action: '',
            inited_editor_count: 0,
        }
    },
    mounted() {        
        setTimeout(function(){
            if(tinymce.editors.length == 0){
                $('.button-row').removeAttr('disabled');
            }
        }, 100)
    },
    methods: {
        openMediaManager: function(caller, isSingle = false, lastGallery = false, folderId = false){
            this.$refs.manager.open(caller, isSingle, lastGallery, folderId);
        },
        currentDateTime: function(){
            return moment().format('YYYY-MM-DD HH:mm');
        },
        JsonStringify: function(string){
            return JSON.stringify(string);
        },
        changeBulkAction: function(e){
            this.selected_bulk_action = e.target.value;
        },
        submitBulkAction: function(){
            document.getElementById('deleteForm').submit();
        },
        stringLength: function(str) {
            var s = str.length;
            for (var i=str.length-1; i>=0; i--) {
                var code = str.charCodeAt(i);
                if (code > 0x7f && code <= 0x7ff) s++;
                else if (code > 0x7ff && code <= 0xffff) s+=1;
                if (code >= 0xDC00 && code <= 0xDFFF) i--; //trail surrogate
            }
            return s;
        }
    }
});

// // Use plugins
app.use(createBootstrap());
app.use(VueAutosuggest);
app.use(Vue3TreeVue);


// // Register components
app.component('b-tabs', BTabs);
app.component('b-tab', BTab);
app.component('b-card', BCard);
app.component('b-form-radio-group', BFormRadioGroup);

app.component('tinymce-editor', VueTimymce);
app.component('draggable', draggable);
app.component('vue-dropzone', vueDropzone);
app.component('modal', markRaw(Modal));
app.component('media-manager', MediaManager);
app.component('gallery-list', markRaw(GalleryList));
app.component('sketch-picker', markRaw(Sketch));
app.component('multiselect', markRaw(VueMultiselect));
app.component('searchselect', markRaw(ModelSelect));
app.component('date-picker', markRaw(VueDatePicker));

app.component('row', markRaw(Row));
app.component('repeater', markRaw(Repeater));
app.component('repeater-row', markRaw(RepeaterRow));
app.component('repeater-col', markRaw(RepeaterCol));
app.component('slot-wrapper', markRaw(SlotWrapper));
app.component('input-wrapper', markRaw(InputWrapper));
app.component('languages-tab', markRaw(LanguagesTab));
app.component('text-input', markRaw(TextInput));
app.component('text-area', markRaw(TextArea));
app.component('editor', markRaw(Editor));
app.component('radio', markRaw(Radio));
app.component('select-menu', markRaw(SelectMenu));
app.component('auto-complete', markRaw(AutoComplete));
app.component('media-select', markRaw(MediaSelect));
app.component('file-upload', markRaw(FileUpload));

app.component('vue-cropper', VueCropper);
// // Mount app
window.app = app.mount('#app');



