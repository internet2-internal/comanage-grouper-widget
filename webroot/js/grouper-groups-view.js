import Collapse from './collapse.js';

export default {
    props: {},
    inject: ['api', 'txt', 'tabs', 'columns', 'allowAddSubscribers'],
    data() {
        return {
            keyword: '',
            loading: false,
            error: null,
            groups: {
                adhoc: [],
                working: []
            },
            newText: '',
            tabs: [
                {
                    path: `/groupmember/co:${this.api.co}/glid:${this.api.glid}`,
                    label: this.txt.tabs.memberships
                },
                {
                    path: `/groupoptin/co:${this.api.co}/glid:${this.api.glid}`,
                    label: this.txt.tabs.optin
                },
                {
                    path: `/groupowner/co:${this.api.co}/glid:${this.api.glid}`,
                    label: this.txt.tabs.owner
                },
                {
                    path: `/usermanager/co:${this.api.co}/glid:${this.api.glid}`,
                    label: this.txt.tabs.manager
                }
            ]
        }
    },
    components: {
        Collapse
    },
    computed: {
        cols() {
            const ids = (!this.owner) ? this.tab.columns.filter(c => c.value !== 'role') : this.tab.columns;
            return this.columns.filter(c => ids.indexOf(c.value) > -1);
        },
        numColumns() {
            return this.cols.length;
        },
        collapsed() {
            return this.config.collapsed;
        },
        role() {
            return this.columns.some(c => c.value === 'role');
        },
        status() {
            return this.columns.some(c => c.value === 'status');
        },
        tab() {
            return this.tabs.find(t => t.id === this.controller);
        }
    },
    methods: {
        setPage(controller) {
            this.controller = controller;
        }
    },
    template: /*html*/`
        <nav id="grouper-plugin-tabs" class="nav nav-tabs mb-4 justify-content-start">
            <div class="d-flex nav-tab-group">
                <div class="nav-item" v-for="(tab, index) in this.tabs">
                    <router-link :to="tab.path" class="nav-link" active-class="active">{{ tab.label }}</router-link>
                </div>
            </div>
        </nav>
        <router-view></router-view>
    `
}
