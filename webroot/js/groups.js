import Loader from './loader.js';
import { getQueryParam, hasQueryParam, setQueryParam } from './params.js';

export default {
    components: {
        Loader
    },
    props: {
        apiPath: {
            type: String,
            default: ''
        }
    },
    inject: ['txt', 'api'],
    data() {
        return {
            query: getQueryParam('search'),
            loading: false,
            result: [],
            searched: hasQueryParam('search'),
        }
    },
    methods: {
        clear(event) {
            event && event.preventDefault();
            this.query = '';
            this.searched = false;
            this.loadGroups(this.apiPath, '');
        },
        search(event, q) {
            event && event.preventDefault();
            this.query = q;
            this.searched = q && q !== '';
            this.loadGroups(this.apiPath, q);
        },
        async loadGroups(apiPath, keyword, loading = true) {
            this.loading = loading;
            this.error = null;
            if (keyword) {
                apiPath = `${apiPath}?search=${keyword}`
            }
            const resp = await fetch(`${apiPath}`, {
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
            group.loading = true;
            const resp = await fetch(`${this.api.leave}?GroupName=${group.name}&GroupDisplayName=${group.displayName}`, {
                headers: {
                    "Accept": "application/json",
                    // 'Content-Type': 'application/x-www-form-urlencoded',
                },
                method: "DELETE"
            });
            if (resp.ok) {
                this.loadGroups(this.apiPath, this.query, false);
                generateFlash(`${this.txt.leaveSuccess} ${group.displayExtension}`, 'success');
            } else {
                this.error = resp;
                generateFlash(`${this.txt.leaveError} ${group.displayExtension}`, 'error');
            }
        },
        async joinGroup(group) {
            this.error = null;
            group.loading = true;
            const resp = await fetch(`${this.api.join}?GroupName=${group.name}&GroupDisplayName=${group.displayName}`, {
                headers: {
                    "Accept": "application/json",
                    // 'Content-Type': 'application/x-www-form-urlencoded',
                },
                method: "DELETE"
            });
            if (resp.ok) {
                this.loadGroups(this.apiPath, this.query, false);
                generateFlash(`${this.txt.joinSuccess} ${group.displayExtension}`, 'success');
            } else {
                this.error = resp;
                generateFlash(`${this.txt.joinError} ${group.displayExtension}`, 'error');
            }
        }
    },
    watch: {
        searched(newValue) {
            if (newValue) {
                setQueryParam('search', this.query);
            } else {
                setQueryParam('search', null, true);
            }
        }
    },
    computed: {
        keyword: () => getQueryParam('search'),
        page: () => getQueryParam('page'),
        limit: () => getQueryParam('limit')
    },
    mounted() {
        this.search(null, this.query);
    },
    template: /*html*/`
        <form class="search mb-4" id="groupmemberForm" method="post" accept-charset="utf-8" @submit="event => search(event, query)">
            <div id="search-grouper-form">
                <div class="d-flex">
                    <label class="sr-only" for="search">{{ txt.search }}</label>
                    <div class="input-group input-group-search">
                        <div class="input text">
                            <input name="search" class="form-control" v-model="query" @input="event => query = event.target.value" type="text" id="search">
                        </div>
                        <button class="btn btn-light btn-primary px-4 mx-1" type="button" @click="event => clear(event)" v-if="searched">
                            <em class="material-icons" aria-hidden="true">clear</em>
                            <span class="ml-2 text-sml sr-only">{{ txt.clear }}</span>
                        </button>
                        <button class="btn btn-grouper btn-primary px-4" type="button" @click="event => search(event, query)">
                            <em class="material-icons" aria-hidden="true">search</em>
                            <span class="ml-2 text-sml">{{ txt.searchForGroups }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <loader :active="loading"></loader>
        <slot name="searchResult" :groups="result" :leave="leaveGroup" :join="joinGroup" v-if="!loading"></slot>
    `
}