<template>
    <DefaultField :field="field" :errors="errors">
        <template #field >
            <el-tag :key="tag" v-for="tag in dynamicTags" closable :disable-transitions="false" @close="handleClose(tag)">
                {{ tag }}
            </el-tag>
            <el-autocomplete class="input-new-tag mt-2" v-if="inputVisible" v-model="inputValue" ref="saveTagInput"
                size="mini" :fetch-suggestions="querySearch" :trigger-on-focus="false"
                @select="handleSelect" @keyup="handleTabExitConfirm">
            </el-autocomplete>

            <el-button v-else type="text" class="button-new-tag" size="small" @click="showInput">
                <span class="w-5 mr-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM232 344l0-64-64 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l64 0 0-64c0-13.3 10.7-24 24-24s24 10.7 24 24l0 64 64 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-64 0 0 64c0 13.3-10.7 24-24 24s-24-10.7-24-24z"/></svg>
                </span>
                {{ __('Adauga valoare') }}
            </el-button>
            <el-button v-show="inputVisible" class="button-new-tag" size="xs" @click="handleInputConfirm">
                  <span class="w-5">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                  </span>
            </el-button>

            <div v-show="inputVisible" class="text-blue help-text mt-2"><i class="fas fa-info-circle"></i> {{ __('apasa') }}
                <button class="btnbutton-new-tag" type="button" @click="handleInputConfirm">
                  <span class="w-5">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                  </span>
                </button>
                {{ __('dupa ce ai introdus valoarea') }}
            </div>

        </template>
    </DefaultField>
</template>

<script>
import { FormField, HandlesValidationErrors } from 'laravel-nova'

export default {
    mixins: [FormField, HandlesValidationErrors],

    props: ['resourceName', 'resourceId', 'field'],

    data() {
        return {
            dynamicTags: [],
            inputVisible: false,
            inputValue: '',
            links: [],
        };
    },

    methods: {
        /*
         * Set the initial, internal value for the field.
         */
        setInitialValue() {
            var arrayToString = JSON.stringify(Object.assign({}, this.field.values_selected || ''));  // convert array to string
            var stringToJsonObject = JSON.parse(arrayToString);
            this.value = JSON.stringify(stringToJsonObject);
            this.dynamicTags = this.field.values_selected;
            this.links = this.field.options;

        },

        /**
         * Fill the given FormData object with the field's internal value.
         */
        fill(formData) {
            formData.append(this.field.attribute, this.value || '')
        },

        /**
         * Update the field's internal value.
         */
        handleChange(value) {
            this.value = value
        },

        handleClose(tag) {
            this.dynamicTags.splice(this.dynamicTags.indexOf(tag), 1);
            var arrayToString = JSON.stringify(Object.assign({}, this.dynamicTags));  // convert array to string
            var stringToJsonObject = JSON.parse(arrayToString);  // convert string to json object
            this.value = JSON.stringify(stringToJsonObject);
            // this.value = this.dynamicTags;

        },

        showInput() {
            this.inputVisible = true;
            this.$nextTick(_ => {
                this.$refs.saveTagInput.$refs.input.focus();
            });
        },

        handleInputConfirm() {
            let inputValue = this.inputValue;
            if (inputValue) {
                this.dynamicTags.push(inputValue);

                var arrayToString = JSON.stringify(Object.assign({}, this.dynamicTags));  // convert array to string
                var stringToJsonObject = JSON.parse(arrayToString);  // convert string to json object
                this.value = JSON.stringify(stringToJsonObject);

                // this.value = this.dynamicTags;
            }
            this.inputVisible = false;
            this.inputValue = '';
        },
        querySearch(queryString, cb) {
            var links = this.links;
            var results = queryString ? links.filter(this.createFilter(queryString)) : links;
            // call callback function to return suggestions
            cb(results);
        },
        createFilter(queryString) {
            return (link) => {
                return (link.value.toLowerCase().indexOf(queryString.toLowerCase()) === 0);
            };
        },
        handleSelect(item) {
            let inputValue = this.inputValue;
            if (inputValue) {
                this.dynamicTags.push(inputValue);
                var arrayToString = JSON.stringify(Object.assign({}, this.dynamicTags));  // convert array to string
                var stringToJsonObject = JSON.parse(arrayToString);  // convert string to json object
                this.value = JSON.stringify(stringToJsonObject);
                // this.value = this.dynamicTags;
            }
            this.inputVisible = false;
            this.inputValue = '';
        },
        handleTabExitConfirm(e) {
            console.log(e.keyCode);
            if (e.keyCode === 9) {
                this.handleInputConfirm()
            }
        }

    }
}
</script>

<style>
.el-tag+.el-tag {
    margin-right: 10px !important;
    margin-top: 0px !important;
}

.el-tag{
    margin-right: 10px !important;
}


.button-new-tag {
    margin-left: 0px;
    height: 32px;
    line-height: 30px;
    padding-top: 0;
    padding-bottom: 0;
    margin-top: 5px;
}
.dark .button-new-tag svg{
    fill:#fff;
}

.input-new-tag {
    width: 250px;
    margin-right: 10px;
    height: 34px;
    line-height: 34px;
    vertical-align: bottom;
}

.bg-blue {
    background-color: #3490dc;
}

.bg-blue-light {
    background-color: #6cb2eb;
}

.bg-blue-dark {
    background-color: #2779bd;
}
</style>
