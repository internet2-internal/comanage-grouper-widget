import Collapse from './collapse.js';
import Popover from './popover.js';
import Members from './members.js';
import Search from './search-groups.js';
import PageCount from './pagecount.js';
import Pagination from './pagination.js';

export default {
    directives: {
        Popover
    },
    props: {
      config: Object,
      action: {
        type: String,
        default: 'leavegroup'
      },
      url: String,
      owner: Boolean,
      grouper: String,
    },
    inject: ['txt', 'tabs', 'columns'],
    data() {
        return {
            active: 'memberships',
            keyword: '',
            loading: false,
            error: null,
            groups: {
                adhoc: [],
                working: []
            }
        }
    },
    components: {
        Collapse,
        Members,
        Search,
        PageCount,
        Pagination
    },
    computed: {
        cols() {
            const ids = (!this.owner) ? this.tab.columns.filter(c => c.value !== 'role') : this.tab.columns;
            return this.columns.filter(c => ids.indexOf(c.value) > -1);
        },
        numColumns() {
            return this.cols.length;
        },
        collapsed() {
            return this.config.collapsed;
        },
        role() {
            return this.columns.some(c => c.value === 'role');
        },
        status() {
            return this.columns.some(c => c.value === 'status');
        },
        tab() {
            return this.tabs.find(t => t.id === this.active);
        }
    },
    watch: {
        active(newActive) {
            const { api } = this.tabs.find(t => t.id === newActive);
            this.loadGroups(api);
        }
    },
    methods: {
        search(query) {
            this.keyword = query;
        },
        showSubscribers(group) {
            this.$refs.members.show(group);
        },
        showOptAction(group) {
            if (this.tab.action === 'leavegroup'){
                return group.optOut;
            } else {
                return this.tab.action && this.tab.action !== 'none';
            }
        },
        async loadGroups(api, keyword) {
            this.loading = true;
            this.error = null;
            const resp = await fetch(`${api}?keyword=${keyword}`, {
                headers: {
                    "Accept": "application/json",
                    // 'Content-Type': 'application/x-www-form-urlencoded',
                },
                method: "GET"
            });
            if (resp.ok) {
                this.groups = await resp.json();
            } else {
                this.error = resp;
            }
            this.loading = false;
        }
    },
    mounted() {
        this.loadGroups(this.tab.api);
    },
    template: /*html*/`
        <nav id="grouper-plugin-tabs" class="nav nav-tabs mb-4 justify-content-start">
            <div class="d-flex nav-tab-group">
                <div class="nav-item" v-for="tab in this.tabs">
                    <button @click="active = tab.id" type="button" class="nav-link" :class="{'active': tab.id === active}">{{ tab.label }}</button>
                </div>
            </div>
        </nav>
        <search @search="search"></search>
        <members ref="members" :add="config.add"></members>
        <page-count :first="1" :last="20" :total="200"></page-count>
        <table class="table w-100 mb-0">
            <thead>
                <tr>
                    <th v-for="column in this.cols" class="group" :class="[column.value, { 'text-center': column.value === 'action' }]">{{ column.label }}</th>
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
                            <td class="pl-3" v-if="tab.columns.indexOf('name') > -1">
                                <span v-popover="group.name" class="grpr-popover-toggle">
                                    {{ group.friendlyName || 'No Name' }}
                                </span>
                            </td>
                            <td v-if="tab.columns.indexOf('role') > -1">&mdash;</td>
                            <td v-if="tab.columns.indexOf('description') > -1">{{ group.description || txt.descrZeroState }}</td>
                            <td v-if="tab.columns.indexOf('status') > -1">{{ group.enabled && group.enabled === 'T' ? 'Enabled' : 'Disabled' }}</td>
                            <td>
                                <span class="d-flex flex-row justify-content-center align-items-center">
                                    <template v-if="showOptAction(group)">
                                        <slot name="actionform"
                                            :groupname="group.name"
                                            :groupdisplayname="group.friendlyName"
                                            :txt="txt"
                                            :actionlabel="tab.action === 'leavegroup' ? txt.leave : txt.join"
                                            :actionicon="tab.action === 'leavegroup' ? 'person_off' : 'person'"
                                            :actiontype="tab.action === 'leavegroup' ? 'btn-danger' : 'btn-success'"></slot>
                                    </template>
                                    <button 
                                        v-if="config.members"
                                        class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap members-btn"
                                        @click="showSubscribers(group)"
                                        :data-id="encodeURIComponent(group.name)"
                                        :data-name="group.friendlyName">{{ txt.members }}<em class="material-icons mt-0" aria-hidden="true">group</em>
                                    </button>
                                    <a v-if="grouper && owner" :href="grouper + group.uuid" class="btn btn-grouper btn-block btn-sm btn-success mt-0 text-nowrap" target="_blank" role="button">
                                        {{ txt.grouper }} &nbsp;
                                        <em class="material-icons mt-0" aria-hidden="true">link</em>
                                    </a>
                                </span>
                            </td>
                        </tr>
                    </template>
                </collapse>
            </tbody>
            <tbody v-if="groups?.working?.length">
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
                    <tr v-if="!groups?.working?.length" :class="collapsed ? 'collapse' : 'show'" class="table-light collapse-wg-working-group-parent">
                        <td :colspan="numColumns" class="text-center">None</td>
                    </tr>
                    <template v-for="wggroup in groups?.working" v-if="show">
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
        <pagination></pagination>
    `
  }