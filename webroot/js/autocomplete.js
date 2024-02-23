// ns.testeradmin@at.internet2.edu

export default {
    props: {
        group: {
            type: String,
            default: ""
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
        addUser() {
            this.$emit('add', this.item);
        }
    },
    mounted(el) {
        const input = $(this.$el).find('#add-user-input');
        input.autocomplete({
            source: `${this.api.find}?co=${this.api.co}&mode=${this.api.mode}`,
            minLength: 3,
            maxShowItems: 15,
            focus: ( event, ui ) => {
                $("#grouper-add-member-search-container .co-loading-mini").hide();
                return false;
            },
            open: function (event, ui) {
                $("#grouper-add-member-search-container .co-loading-mini").hide();
            },
            create: function (event, ui) {
                $("#add-user-input").focus();
            },
            close: function (event, ui) {
                $("#grouper-add-member-search-container .co-loading-mini").hide();
            },
            search: function (event, ui) {
                $("#grouper-add-member-search-container .co-loading-mini").show();
            },
            // XXX We need access to the parent data object.
            //     As a result we have to use arrow function syntax (ES6)
            select: (event, ui) => {
                this.val = ui.item.identifier;
                this.item = ui.item;
                this.search = `${ui.item.label} (${ui.item.value})`;
                $("#addUserbutton").prop('disabled', false).focus();
                return false;
            },
        }).autocomplete( "instance" )._renderItem = formatCoPersonAutoselectItem;
    },
    template: /*html*/`
        <div id="grouper-add-member-search-container" class="input-group">
            <span class="co-loading-mini-input-container">
                <input id="add-user-input"
                       type="text"
                       name="display"
                       class="form-control"
                       v-model="search"
                       :placeholder="txt.peoplePickerPlaceHolder"/>
                <span class="co-loading-mini"><span></span><span></span><span></span></span>
            </span>
            <div class="input-group-append">
                <button id="addUserbutton"
                        class=" btn btn-grouper btn-primary px-4 border-0"
                        type="button"
                        @click="addUser()"
                        :disabled="true">
                    <em class="material-icons lg" aria-hidden="true">add</em>
                    <span class="ml-2">{{ txt.addUser }}</span>
                </button>
            </div>
        </div>
    `
}