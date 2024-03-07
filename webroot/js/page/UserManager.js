import Groups from '../groups.js';
import PageCount from '../pagecount.js';
import Pagination from '../pagination.js';
import GroupsTable from '../groups-table.js';
import Members from '../members.js';
import Autocomplete from '../autocomplete.js';
import Loader from '../loader.js';

export default {
    components: {
        Groups,
        PageCount,
        Pagination,
        GroupsTable,
        Members,
        Autocomplete,
        Loader
    },
    data() {
      return {
          loading: false,
          result: [],
      }
    },
    inject: ['api', 'txt'],
    methods: {
        async findManagedUsers(user) {
            const { identifier: id, label } = user;
            this.loading = true;
            const resp = await fetch(`${this.api.managing}?memberid=${id}`, {
                headers: {
                    "Accept": "application/json",
                },
                method: "GET"
            });
            if (resp.ok) {
                this.result = await resp.json();
                console.log('result', this.result)
                generateFlash(`${id} has ${this.result.length} ${this.txt.memberships}`, 'success');
            } else {
                let errorResponse = await resp.json();
                generateFlash(`${errorResponse.message}`, 'error');
            }

            this.loading = false;
        }
    },
    template: /*html*/`
        <autocomplete @findManagedUsers="(item) => findManagedUsers(item)"
                      icon="search"
                      action="findManagedUsers"
                      :activeBtn="loading"
                      />
        <loader :active="loading"></loader>
    `
}