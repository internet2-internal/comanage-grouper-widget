import PageCount from '../pagecount.js';
import Pagination from '../pagination.js';
import GroupsTable from '../groups-table.js';
import Members from '../members.js';
import Autocomplete from '../autocomplete.js';
import Loader from '../loader.js';
export default {
  components: {
    Autocomplete,
    Loader
  },
  data() {
    return {
      loading: false,
      subscribers: [],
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
        this.subscribers = []
      }
    },
    async disableActAs() {

    },
    async findUsersIManage(user) {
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
        <div v-if="!loading">
            <div v-if="error">
                <span v-if="error.status === 403">{{ txt.noaccess }}</span>
                <span v-else>{{ txt.empty }}</span>
            </div>
            <div v-else>
                <table v-if="subscribers.length > 0" class="table table-striped">
                    <tbody id="sub-body">
                        <tr v-for="subscriber in subscribers">
                            <td>
                                {{ subscriber.name }}
                            </td>
                            <td :colspan="remove ? 1 : 2">
                                {{ subscriber.id }}
                            </td>
                            <td v-if="remove">
                                <button :disabled="disabled.indexOf(subscriber.id) > -1"
                                        @click=""
                                        class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap member-del-btn">
                                   {{ txt.remove }}
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <span v-else>
                    {{ txt.empty }}
                </span>
            </div>
        </div>
    `
}