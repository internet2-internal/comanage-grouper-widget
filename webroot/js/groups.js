import Loader from './loader.js';

export default {
    components: {
        Loader
    },
    props: {
        api: {
            type: String,
            default: ''
        }
    },
    inject: ['txt'],
    data() {
        return {
            query: '',
            loading: false,
            result: []
        }
    },
    methods: {
        search(event, q) {
            event && event.preventDefault();
            this.loadGroups(this.api, q)
        },
        async loadGroups(api, keyword) {
            this.loading = true;
            this.error = null;
            if (keyword) {
                api = `${api}?search=${keyword}`
            }
            const resp = await fetch(`${api}`, {
                headers: {
                    "Accept": "application/json",
                    // 'Content-Type': 'application/x-www-form-urlencoded',
                },
                method: "GET"
            });
            if (resp.ok) {
                this.result = await resp.json();
            } else {
                this.error = resp;
            }
            this.loading = false;
        },
        async leaveGroup(group) {
            this.error = null;
            if (keyword) {
                api = `${api}?search=${keyword}`
            }
            const resp = await fetch(`${api}`, {
                headers: {
                    "Accept": "application/json",
                    // 'Content-Type': 'application/x-www-form-urlencoded',
                },
                method: "DELETE"
            });
            if (resp.ok) {
                this.result = await resp.json();
            } else {
                this.error = resp;
            }
        },
        async joinGroup(group) {
            this.error = null;
            if (keyword) {
                api = `${api}?search=${keyword}`
            }
            const resp = await fetch(`${api}`, {
                headers: {
                    "Accept": "application/json",
                    // 'Content-Type': 'application/x-www-form-urlencoded',
                },
                method: "DELETE"
            });
            if (resp.ok) {
                this.result = await resp.json();
            } else {
                this.error = resp;
            }
        }
    },
    mounted() {
        this.search(null, this.query);
    },
    template: /*html*/`
        <form class="search mb-4" id="groupmemberForm" method="post" accept-charset="utf-8">
            <div id="search-grouper-form">
                <div class="d-flex">
                    <label class="sr-only" for="search">{{ txt.search }}</label>
                    <div class="input-group input-group-search">
                        <div class="input text">
                            <input name="search" class="form-control" :value="query" @input="event => query = event.target.value" type="text" id="search">
                        </div>
                        <div class="input-group-append">
                            <button class="btn btn-grouper btn-primary px-4" type="submit" value="Submit" @click="event => search(event, query)">
                                <em class="material-icons" aria-hidden="true">search</em>
                                <span class="ml-2 text-sml">{{ txt.searchForGroups }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <loader :active="loading"></loader>
        <slot name="searchResult" :groups="result" :leave="leaveGroup" :join="joinGroup" v-if="!loading"></slot>
    `
}