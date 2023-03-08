// ns.testeradmin@at.internet2.edu

export default {
    props: {
        group: String
    },
    inject: ['txt', 'api'],
    data() {
        return {
            search: '',
            test: [{
                "value": "8",
                "label": "Susan S. Singularity",
                "email": "ssingularity@another.org 1",
                "emailLabel": "Email (official): ",
                "identifier": "ssingularity@another.org",
                "identifierLabel": ""
            }, {
                "value": "4",
                "label": "Susan S. Susanity",
                "email": "ssusanity@newbie.org 1",
                "emailLabel": "Email (official): ",
                "identifier": "ssingularity@another.org",
                "identifierLabel": ""
            }]
        };
    },
    methods: {
        addUser(search) {
            this.$emit('add', search);
        }
    },
    mounted(el) {
        const input = $(this.$el).find('#add-user-input');
        input.autocomplete({
            source: `${this.api.find}?co=${this.api.co}&mode=${this.api.mode}`,
            // source: [].concat(this.test, this.test, this.test),
            minLength: 3,
            maxShowItems: 5,
            select: (event, ui) => {
                console.log(ui);
                $("#add-user-input").val(ui.item.value);
                $("#addUserbutton").prop('disabled', false).focus();
                return false;
            },
        });
    },
    template: /*html*/`
        <div class="input-group">
            <input id="add-user-input" type="text"  name="addUser" class="form-control" v-model="search" />
            <div class="input-group-append">
                <button id="addUserbutton" class=" btn btn-grouper btn-primary px-4" type="button" @click="addUser(search)">
                    <em class="material-icons lg" aria-hidden="true">add</em>
                    <span class="ml-2">{{ txt.addUser }}</span>
                </button>
            </div>
        </div>
    `
}