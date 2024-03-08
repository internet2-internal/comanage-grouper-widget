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
        activeBtn: {
            type: Boolean,
            default: true
        }
    },
    inject: ['txt', 'api'],
    data() {
        return {
            search: '',
            val: '',
            item: null,
        };
    },
    methods: {
        performAction() {
            this.$emit('callback', this.item);
        },
        toKebabCase(str) {
            return str.replace(/([a-z])([A-Z])/g, "$1-$2").toLowerCase();
        }
    },
    computed: {
        btnTxt() {
            return eval(`this.txt.${this.action}`) ?? eval(`this.txt.${this.icon}`)
        },
        isBtnDisabled() {
            // The minimum length that i start search is 3. So we only enable the button when
            // the input text value has at least three characters
            return this.activeBtn || (this.search.length < 3)
        }
    },
    mounted(el) {
        const input = $(this.$el).find(`#${this.toKebabCase(this.action)}-input`);
        input.autocomplete({
            source: `${this.api.find}?co=${this.api.co}&mode=${this.api.mode}`,
            minLength: 3,
            maxShowItems: 15,
            focus: ( event, ui ) => {
                $("#grouper-search-container .co-loading-mini").hide();
                return false;
            },
            open: function (event, ui) {
                $("#grouper-search-container .co-loading-mini").hide();
            },
            create: (event, ui) => {
                // debugger
                $(`#${this.toKebabCase(this.action)}-input`).focus();
            },
            close: function (event, ui) {
                $("#grouper-search-container .co-loading-mini").hide();
            },
            search: function (event, ui) {
                $("#grouper-search-container .co-loading-mini").show();
            },
            // XXX We need access to the parent data object.
            //     As a result we have to use arrow function syntax (ES6)
            select: (event, ui) => {
                this.val = ui.item.identifier;
                this.item = ui.item;
                this.search = `${ui.item.label} (${ui.item.value})`;
                $(`#${this.toKebabCase(this.action)}-btn`).prop('disabled', false).focus();
                return false;
            },
        }).autocomplete( "instance" )._renderItem = formatCoPersonAutoselectItem;
    },
    template: /*html*/`
        <div id="grouper-search-container" class="input-group">
            <span class="co-loading-mini-input-container">
                <input :id="toKebabCase(action) + '-input'"
                       type="text"
                       name="display"
                       class="form-control"
                       v-model="search"
                       :placeholder="txt.peoplePickerPlaceHolder"/>
                <span class="co-loading-mini"><span></span><span></span><span></span></span>
            </span>
            <div class="input-group-append">
                <button :id="toKebabCase(action) + '-btn'"
                        class=" btn btn-grouper btn-primary px-4 border-0"
                        type="button"
                        @click="performAction()"
                        :disabled="isBtnDisabled">
                    <em class="material-icons lg" aria-hidden="true">{{ this.icon }}</em>
                    <span class="ml-2">{{ btnTxt }}</span>
                </button>
            </div>
        </div>
    `
}