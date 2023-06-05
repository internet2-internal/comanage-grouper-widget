import Groups from '../groups.js';
import PageCount from '../pagecount.js';
import Pagination from '../pagination.js';
import GroupsTable from '../groups-table.js';

export default {
    components: {
        Groups,
        PageCount,
        Pagination,
        GroupsTable
    },
    inject: ['api'],
    methods: {},
    template: /*html*/`
        <groups :api-path="api.optin">
            <template v-slot:searchResult="searchResult">
                <pagination :records="searchResult.groups">
                    <template v-slot:paginated="paginated">
                        <page-count :first="paginated.start" :last="paginated.end" :total="paginated.total"></page-count>
                        <groups-table
                            :groups="paginated.records"
                            :columns="['name', 'description', 'action']"
                            @join-group="searchResult.join"></groups-table>
                    </template>
                </pagination>
            </template>
        </groups>
    `
}