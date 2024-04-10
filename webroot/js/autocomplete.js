// ns.testeradmin@at.internet2.edu

export default {
    props: {
        action: {
            type: String,
            default: "addUser"
        },
        icon: {
            type: String,
            default: 'add'
        },
        forceDisable: {
            type: Boolean,
            default: false
        },
        renderBtn: {
            type: Boolean,
            default: true
        },
        preInfo: {
            type: String,
            default: ''
        }
    },
    inject: ['txt', 'api', 'other'],
    data() {
        return {
            search: '',
            enableBtn: false,
            val: '',
            item: null,
            limit: 15,
            minLength: 3,
            url: ''
        };
    },
    methods: {
        performAction() {
            this.$emit('callback', this.item);
        },
        toKebabCase(str) {
            return str.replace(/([a-z])([A-Z])/g, "$1-$2").toLowerCase();
        },
        enableBtnFunc() {
            // The minimum length that i start search is 3. So we only enable the button when
            // the input text value has at least three characters
            return this.enableBtn && !this.forceDisable
        },
    },
    computed: {
        btnTxt() {
            return eval(`this.txt.${this.action}`) ?? eval(`this.txt.${this.icon}`)
        },
        autcompleteId() {
            return `autocomplete-search-container-${this.action}`
        }
    },
    mounted(el) {
        const input = $(this.$el).find(`#${this.toKebabCase(this.action)}-input`);
        const action = this.action
        this.url = `${this.api.find}?co=${this.api.co}&mode=${this.api.mode}&page=${this.page}&limit=${this.limit}`
        input.autocomplete({
            source: ( request, response ) => {
                if(this.forceDisable) {
                    return ["Not allowed"]
                }
                $(`#autocomplete-search-container-${this.action} .co-loading-mini`).show();
                $.ajax({
                    url: this.url,
                    type: 'GET',
                    dataType: "json",
                    data: {
                        // XXX Change the term key to any other query key that fit your needs.
                        term: request.term
                    },
                    success: function (data) {
                        $(`#autocomplete-search-container-${action} .co-loading-mini`).hide();
                        response( data );
                    },
                    error: function(data) {
                        $(`#autocomplete-search-container-${action} .co-loading-mini`).hide();
                        console.log('Autocomplete ajax error:', data)
                        generateFlash('Find action failed', 'error');
                    }
                });
            },
            delay: 1000,
            minLength: this.minLength,
            maxShowItems: this.limit,
            create: (event, ui) => {
                $(`#${this.toKebabCase(this.action)}-input`).focus();
            },
            // XXX We need access to the parent data object.
            //     As a result we have to use arrow function syntax (ES6)
            select: (event, ui) => {
                this.val = ui.item.identifier;
                this.item = ui.item;
                this.search = `${ui.item.label} (${ui.item.value})`;
                if(this.renderBtn) {
                    this.enableBtn = true;
                    $(`#${this.toKebabCase(this.action)}-btn`).focus();
                } else {
                    // Since we are not rendering any button, we will trigger the search
                    this.performAction()
                }
            },
        })
    },
    template: /*html*/`
        <div :id="autcompleteId" class="input-group">
            <div v-if="preInfo != ''" class="input-group-prepend">
              <span class="input-group-text" id="basic-addon1">
                <span v-html="preInfo"></span>
              </span>
            </div>
            <span class="co-loading-mini-input-container">
                <input :id="toKebabCase(action) + '-input'"
                       type="text"
                       name="display"
                       class="form-control"
                       v-model="search"
                       :disabled="this.forceDisable"
                       :placeholder="txt.peoplePickerPlaceHolder"/>
                <span class="co-loading-mini"><span></span><span></span><span></span></span>
            </span>
            <div v-if="renderBtn" class="input-group-append">
                <button :id="toKebabCase(action) + '-btn'"
                        class=" btn btn-grouper btn-primary px-4 border-0"
                        type="button"
                        @click="performAction()"
                        :disabled="!enableBtnFunc()">
                    <em v-if="icon != ''" class="material-icons lg" aria-hidden="true">{{ this.icon }}</em>
                    <span class="ml-2">{{ btnTxt }}</span>
                </button>
            </div>
        </div>
    `
}