import Groups from '../groups.js';
import PageCount from '../pagecount.js';
import Pagination from '../pagination.js';
import GroupsTable from '../groups-table.js';
import Members from '../members.js';

export default {
    components: {
        Groups,
        PageCount,
        Pagination,
        GroupsTable,
        Members
    },
    inject: ['api', 'allowAddSubscribers'],
    methods: {
        showSubscribers(group) {
            this.$refs.members.show(group);
        },
    },
    template: /*html*/`
        <groups :api-path="api.owner">
            <template v-slot:searchResult="searchResult">
                <pagination :records="searchResult.groups">
                    <template v-slot:paginated="paginated">
                        <page-count :first="paginated.start" :last="paginated.end" :total="paginated.total"></page-count>
                        <groups-table
                            :groups="paginated.records"
                            :columns="['name', 'role', 'description', 'action']"
                            :members="true"
                            @show-subscribers="showSubscribers"></groups-table>
                    </template>
                </pagination>
            </template>         
        </groups>
        <members ref="members" :add="allowAddSubscribers"></members>
    `
}