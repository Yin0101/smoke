export default {
    props: {
        title: {
            type: String,
        },
        field: {
            type: String,
            required: true
        },
        name: {
            type: String,
        },
        readonly: {
            type: Boolean,
            default: false
        },
        placeholder: String,
        value: String|Number|Array|Object,
        error: {
            type: Boolean,
            default: false
        },
        required: Boolean,
        multiLanguage: {
            type: Boolean,
            default: false
        },
        isRepeater: Boolean,
        repeaterField: String,
        repeaterIndex: Number,
        repeaterRow: Object,
        withRow: {
            type: Boolean,
            default: true
        },
        inputProps: Object,
    },
    data: function(){
        return {
            internalValue: null,
        }
    },
    computed: {
        myValue: {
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
        if(typeof this.value == 'undefined' && this.$root.record){
            this.myValue = this.multiLanguage ? _.languagesValues(this.field) : this.$root.record[this.field];
        }
    },
    methods: {
        onBlur: function(e){
            this.$emit('blur', e.target.value)
        },
        getName: function(language){
            if(this.name){
                return this.name;
            }

            if(this.isRepeater){
                if(!language){
                    return 'repeater[' + this.repeaterField + '][' + this.repeaterIndex + '][' + this.field + ']';
                }else{
                    return 'repeater[' + this.repeaterField + '][' + this.repeaterIndex + '][languages][' + language.id + '][' + this.field + ']';
                }
            }

            if(!language){
                return this.field;
            }

            return 'languages[' + language.id + '][' + this.field + ']';
        },
        getValue: function(language){
            if(!language){
                return this.myValue;
            }

            return this.myValue ? this.myValue[language.id] : '';
        },
        getId: function(language, key){
            return this.getName(language).replace(/(\[|\])/, '_') + (typeof key != 'undefined' ?  ('_' + key) : '');
        },
        getClass: function(){
            return 'form-control ' + (this.error ? 'is-invalid' : '');
        },
        onChange: function(e, language){
            var value;
            if(this.$options.name == 'editor'){
                value = e;
            }else{
                value = e.target.value
            }

            if(!language){
                this.$emit("change", value);
            }else{
                var newValue =  _.clone(this.myValue) || {};
                newValue[language.id] = value;
                this.$emit("change", newValue);

            }
        },
        onInput: function(e, language){
            var value;
            if(this.$options.name == 'editor'){
                value = e;
            }else{
                value = e.target.value
            }

            if(!language){
                this.myValue = value;
                // console.log(this.myValue)
                // this.$emit("input", value);
            }else{
                var newValue =  _.clone(this.myValue) || {};
                newValue[language.id] = value;
                this.myValue = newValue;
                // this.$emit("input", newValue);

            }
        }
    }
}