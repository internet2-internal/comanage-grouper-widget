import PageCount from '../pagecount.js';
import Pagination from '../pagination.js';
import GroupsTable from '../groups-table.js';
import Members from '../members.js';
import Autocomplete from '../autocomplete.js';
import Loader from '../loader.js';

export default {
    components: {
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
          results: [],
          user: {},
          rowLoading: false,
          searched: false
      }
    },
    inject: ['api', 'txt'],
    computed: {
      preInfoTxt() {
          return '<em class="material-icons lg" aria-hidden="true">search</em><span class="ml-1">' + this.txt.search + ':</span>'
      }
    },
    methods: {
        reset() {
            this.searched = false
            // If you are in the middle of a row action we do not want to clear
            // the results because we are breaking the user experience
            if(!this.rowLoading) {
                this.results = []
            }
        },
        async removeUser(group) {
            const {name, displayExtension} = group;
            const { identifier: id, label: username, email } = this.user;
            // This will trigger the inline loader
            group.loading = true;
            this.rowLoading = true;
            const resp = await fetch(`${this.api.remove}?group=${(name)}&userId=${id}`, {
                method: "DELETE",
                headers: {
                    "Accept": "application/json"
                }
            });
            if (resp.ok) {
                this.subscribers = [];
                await this.findGroupsForManagedUser(this.user);
                generateFlash(`${username ?? email} ${this.txt.removeSubscriberSuccess} ${(displayExtension)}`, 'success');
            } else {
                this.disabled = [ ...this.disabled, id ];
                generateFlash(this.txt.removeSubscriberError, 'error');
                let errorResponse = await resp.json();
                generateFlash(`${errorResponse.message}`, 'error');
            }
            this.rowLoading = false;
        },
        async findGroupsForManagedUser(user) {
            this.user = user
            // Reset
            this.reset()
            const { identifier: id } = user;
            this.loading = !this.rowLoading && true;
            const resp = await fetch(`${this.api.managing}?memberid=${id}`, {
                headers: {
                    "Accept": "application/json",
                },
                method: "GET"
            });
            if (resp.ok) {
                this.results = await resp.json();
                generateFlash(`${id} has ${this.results.length} ${this.txt.memberships}`, 'success');
            } else {
                let errorResponse = await resp.json();
                generateFlash(`${errorResponse.message}`, 'error');
            }

            this.searched = true;
            this.loading = false;
        }
    },
    template: /*html*/`
        <autocomplete @callback="(item) => findGroupsForManagedUser(item)"
                      icon="search"
                      action="findGroupsForManagedUser"
                      :renderBtn="false"
                      :preInfo="this.preInfoTxt"
                      />
        <loader :active="loading"></loader>
        <pagination :records="results">
            <template v-slot:paginated="paginated">
                <page-count :first="paginated.start"
                            :last="paginated.end"
                            :searched="searched"
                            :total="paginated.total"></page-count>
                <groups-table
                    :groups="paginated.records"
                    :columns="['name', 'description', 'action']"
                    @remove-user="removeUser">
                </groups-table>
            </template>
        </pagination>
    `
}