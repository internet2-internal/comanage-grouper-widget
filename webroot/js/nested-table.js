import Popover from './popover.js';
import Loader from './loader.js';
import Table from './table.js';
import Collapse from './collapse.js';

export default {
    components: {
        Loader,
        Collapse,
    },
    mixins: [
        Table
    ],
    props: {
        nested: {
            type: String,
            default: ''
        }
    },
    inject: ['txt', 'owner', 'grouperUrl', 'collapsed'],
    directives: {
        Popover
    },
    data() {
      
    },
    computed: {
    },
    created() {},
    template: /*html*/`
        <table class="table w-100 mb-0" v-if="groups.length > 0">
            <thead>
                <tr>
                    <th v-for="column in columns" class="group" :class="[column, { 'text-center': column === 'action' }]">{{ txt.columns[column] }}</th>
                </tr>
            </thead>
            <tbody>
                <template v-for="wggroup in groups">
                    <collapse :default="collapsed" v-slot="{toggle, show}">
                        <tr class="table-light collapse-wg-working-group-parent">
                            <td :colspan="columns.length - 2">
                                <button @click="toggle"
                                        type="button"
                                        class="btn btn-link btn-text collapse-btn fw-bold m-0"
                                        role="button" :aria-expanded="show ? 'false' : 'true'">  
                                    <span class="grpr-popover-toggle">
                                        {{ wggroup.WGShowName || "No Name" }}
                                        <em class="material-icons mt-0 ml-1 ml-1" aria-hidden="true">{{ show ? 'arrow_drop_down' : 'arrow_right' }}</em>
                                    </span>
                                </button>
                            </td>
                            <td colspan="2">
                                {{ wggroup.workingDesc || '' }}
                            </td>
                        </tr>
                        <template v-for="(group, key) in wggroup.Groups" v-if="show">
                            <tr :class="['collapse-wg-' + wggroup.WGName]" class="collapse-wg-working-group" :id="'collapse-wg-' + wggroup.WGName + '-' + key">
                                <td class="pl-3">
                                    <span v-popover data-toggle="popover" :data-content="group.name">
                                        {{ group.WGApp || "No Name" }}
                                    </span>
                                </td>
                                <td v-if="owner && columns.indexOf('role') > -1">{{ group.WGRole || txt.descrZeroState }}</td>
                                <td v-if="group.WGApp.match('@lists')">{{ txt.email }}</td>
                                <td v-else>{{ group.description || txt.descrZeroState }}</td>
                            </tr>
                        </template>
                    </collapse>
                </template>
            </tbody>
        </table>
    `
}