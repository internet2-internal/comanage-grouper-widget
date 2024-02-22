// ns.testeradmin@at.internet2.edu

export default {
    props: {
        group: String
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
        addUser(search) {
            this.$emit('add', this.item);
        }
    },
    mounted(el) {
        const input = $(this.$el).find('#add-user-input');
        input.autocomplete({
            source: `${this.api.find}?co=${this.api.co}&mode=${this.api.mode}`,
            minLength: 3,
            maxShowItems: 10,
            focus: function( event, ui ) {
                $("#grouper-add-member-search-container .co-loading-mini").hide();
                console.log('ui item', ui.item)
                this.search = `${ui.item.label} (${ui.item.value})`;
                this.val = ui.item.identifier;
                this.item = ui.item;
                return false;
            },
            open: function (event, ui) {
                $("#grouper-add-member-search-container .co-loading-mini").hide();
            },
            close: function (event, ui) {
                $("#grouper-add-member-search-container .co-loading-mini").hide();
            },
            search: function (event, ui) {
                $("#grouper-add-member-search-container .co-loading-mini").show();
            },
            select: function (event, ui) {
                this.val = ui.item.identifier;
                this.search = `${ui.item.label} (${ui.item.value})`;
                this.item = ui.item;
                $("#addUserbutton").prop('disabled', false).focus();
                return false;
            },
        }).autocomplete( "instance" )._renderItem = formatCoPersonAutoselectItem;
    },
    template: /*html*/`
        <div id="grouper-add-member-search-container" class="input-group">
            <input id="add-user-value" type="hidden"  name="addUser" class="form-control" v-model="val" />
            <span class="co-loading-mini-input-container">
                <input id="add-user-input"
                       type="text"
                       name="display"
                       class="form-control" 
                       v-model="search"
                       :placeholder="[[ txt.peoplePickerPlaceHolder ]]"
                       autofocus/>
                <span class="co-loading-mini"><span></span><span></span><span></span></span>
            </span>
            <div class="input-group-append">
                <button id="addUserbutton" class="btn btn-grouper btn-primary px-4 border-0" type="button" @click="addUser(val)" :disabled="!uten">
                    <em class="material-icons lg" aria-hidden="true">add</em>
                    <span class="ml-2">{{ txt.addUser }}</span>
                </button>
            </div>
        </div>
    `
}