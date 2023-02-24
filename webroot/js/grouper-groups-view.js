import Collapse from './collapse.js';
import Popover from './popover.js';

export default {
    props: {
      groups: Object,
      columns: Object,
      config: Object,
      action: {
        type: String,
        default: 'leave'
      },
      url: String,
      owner: Boolean,
      txt: Object,
    },
    components: {
        Collapse
    },
    computed: {
        numColumns() {
            return this.columns.length;
        },
        collapsed() {
            return this.config.collapsed;
        }
    },
    directives: {
      Popover
    },
    template: /*html*/`
      <table class="table w-100 mb-0">
            <thead>
                <tr>
                    <th v-for="column in this.columns" class="group" :class="[column.value, { 'text-center': column.value === 'action' }]">{{ column.label }}</th>
                </tr>
            </thead>
            <tbody>
            <collapse :default="config.collapsed" v-slot="{toggle, show}">
                <tr class="table-secondary">
                    <td :colspan="numColumns">
                        <button type="button"
                            class="btn btn-link btn-text collapse-btn fw-bold m-0"
                            @click="toggle"
                            role="button"
                            :aria-expanded="[!show ? 'false' : 'true']">
                            {{ config.adhocHeading }}
                            <em class="material-icons mt-0" aria-hidden="true">{{ !show ? 'arrow_right' : 'arrow_drop_down' }}</em>
                        </button>
                    </td>
                </tr>
                <template v-if="show">
                    <tr v-for="group in this.groups.adhoc" class="collapse-adhoc-group-parent">
                        <td class="pl-3">
                            <span v-popover="group.name" class="grpr-popover-toggle">
                                {{ group.friendlyName || 'No Name' }}
                            </span>
                        </td>
                        <td v-if="owner">&mdash;</td>
                        <td>{{ group.description || txt.descrZeroState }}</td>
                        <td>
                            <span class="d-flex flex-row justify-content-center align-items-center">
                                <template v-if="group.optOut">
                                <slot name="actionform" :groupname="group.name" :groupdisplayname="group.friendlyName"></slot>
                                </template>
                                    
                                <button class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap members-btn"
                                    :data-id="encodeURIComponent(group.name)"
                                    :data-name="group.friendlyName">{{ txt.members }}<em class="material-icons mt-0" aria-hidden="true">group</em>
                                </button>
                            </span>
                        </td>
                    </tr>
                </template>
            </collapse>
            </tbody>
            <tbody>
            <collapse :default="config.collapsed" v-slot="{toggle, show}">
                <tr class="table-secondary">
                    <td :colspan="numColumns">
                        <button type="button" 
                            @click="toggle"
                            class="btn btn-link btn-text collapse-btn fw-bold m-0 work-group-heading-btn"
                            role="button"
                            :aria-expanded="!show ? 'false' : 'true'">
                            {{ config.wgHeading || 'Working groups' }}
                            <em class="material-icons mt-0" aria-hidden="true">{{ !show ? 'arrow_right' : 'arrow_drop_down'}}</em>
                        </button>
                    </td>
                </tr>
                <tr v-if="!groups.working.length" :class="collapsed ? 'collapse' : 'show'" class="table-light collapse-wg-working-group-parent">
                    <td :colspan="numColumns" class="text-center">None</td>
                </tr>
                <template v-for="wggroup in groups.working" v-if="show">
                    <collapse :default="config.collapsed" v-slot="{toggle, show}">
                        <tr class="table-light collapse-wg-working-group-parent">
                            <td :colspan="numColumns - 2">
                                <button @click="toggle" type="button" class="btn btn-link btn-text collapse-btn fw-bold m-0" role="button" :aria-expanded="show ? 'false' : 'true'">  
                                    <span class="grpr-popover-toggle">
                                        {{ wggroup.WGShowName || "No Name" }}
                                        <em class="material-icons mt-0" aria-hidden="true">{{ show ? 'arrow_drop_down' : 'arrow_right' }}</em>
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
                                    <span class="grpr-popover-toggle" v-popover="group.name">
                                        {{ group.WGApp || "No Name" }}
                                    </span>
                                </td>
                                <td v-if="owner">{{ group.WGRole || txt.descrZeroState }}</td>
                                <td v-if="group.WGApp.match('@lists')">{{ txt.email }}</td>
                                <td v-else>{{ group.description || txt.descrZeroState }}</td>
                            </tr>
                        </template>
                    </collapse>
                </template>
                </collapse>
            </tbody>
      </table>
    `
  }