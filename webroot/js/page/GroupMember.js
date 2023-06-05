import Groups from '../groups.js';
import PageCount from '../pagecount.js';
import Pagination from '../pagination.js';
import GroupsTable from '../groups-table.js';
import NestedTable from '../nested-table.js';
import Members from '../members.js';
import { getQueryParam, hasQueryParam, setQueryParam } from '../params.js';

export default {
    components: {
        Groups,
        PageCount,
        Pagination,
        GroupsTable,
        Members,
        NestedTable,
    },
    inject: ['txt', 'api', 'allowAddSubscribers', 'owner'],
    data() {
        return {
            view: null,
        }
    },
    methods: {
        showSubscribers(group) {
            this.$refs.members.show(group);
        },
    },
    watch: {
        view(newValue) {
            setQueryParam('view', newValue);
        }
    },
    computed: {
        nestedColumns() {
            return this.owner ? ['name', 'role', 'description'] : ['name', 'description']
        },
        routePath() {
            return `/groupmember/co:${this.api.co}/glid:${this.api.glid}`;
        }
    },
    mounted() {
        let view = hasQueryParam('view') ? getQueryParam('view') : 'adhoc';
        if (view !== 'working' && view !== 'adhoc') {
            view = 'adhoc';
        }
        console.log(view);
        this.view = view;
    },
    template: /*html*/`
        <groups :api-path="api.memberships">
            <template v-slot:searchResult="searchResult">
                <hr />
                <div class="d-flex">
                    <button class="btn btn-grouper mr-2" :class="{'btn-primary': view === 'adhoc'}" @click="view = 'adhoc'" type="button">{{ txt.adhocHeading }}</button>
                    <button class="btn btn-grouper" :class="{'btn-primary': view === 'working'}" @click="view = 'working'" type="button">{{ txt.wgHeading }}</button>
                </div>
                <hr />
                <pagination v-if="view === 'adhoc'" :records="searchResult.groups.adhoc">
                    <template v-slot:paginated="paginated">
                        <page-count :first="paginated.start" :last="paginated.end" :total="paginated.total"></page-count>
                        <groups-table
                            :groups="paginated.records"
                            :columns="['name', 'role', 'description', 'action']"
                            :members="true"
                            @leave-group="searchResult.leave"
                            @show-subscribers="showSubscribers"></groups-table>
                    </template>
                </pagination>
                <pagination v-if="view === 'working'" :records="searchResult.groups.working">
                    <template v-slot:paginated="paginated">
                        <page-count :first="paginated.start" :last="paginated.end" :total="paginated.total"></page-count>
                        <nested-table
                            :nested="Groups"
                            :groups="paginated.records"
                            :columns="nestedColumns"
                            :members="true"
                            @leave-group="searchResult.leave"
                            @show-subscribers="showSubscribers"></nested-table>
                    </template>
                </pagination>
            </template>         
        </groups>
        <members ref="members" :add="allowAddSubscribers"></members>
    `
}