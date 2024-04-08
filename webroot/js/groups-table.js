
import Table from './table.js';

export default {
    mixins: [
        Table
    ],
    data() {},
    methods: {
        groupStatus(status) {
            return status === 'T' ? 'Enabled' : 'Disabled'
        }
    },
    inject: ['txt', 'api', 'other'],
    created() {},
    template: /*html*/`
        <table class="table w-100 mb-0" v-if="groups.length > 0">
            <thead>
                <tr>
                    <th v-for="column in columns" class="group" :class="[column, { 'text-center': column === 'action' }]">{{ txt.columns[column] }}</th>
                </tr>
            </thead>
            <tbody v-if="!nested">
                <tr v-for="group in groups" class="collapse-adhoc-group-parent">
                    <td class="pl-3" v-if="columns.indexOf('name') > -1">
                        <span v-popover="group.name" class="grpr-popover-toggle">
                            {{ group.displayExtension || 'No Name' }}
                        </span>
                    </td>
                    <td v-if="columns.indexOf('role') > -1">&mdash;</td>
                    <td v-if="columns.indexOf('description') > -1">{{ group.description || txt.descrZeroState }}</td>
                    <td v-if="columns.indexOf('status') > -1">{{ groupStatus(group?.enabled) }}</td>
                    <td>
                        <span v-if="!group.loading"
                              class="d-flex flex-row justify-content-center align-items-center">
                            <!-- My memberships view(Join or leave Group) -->
                            <template v-if="showOptAction(group)">
                                <button
                                    v-if="$attrs.onJoinGroup"
                                    @click="$emit('joinGroup', group)"
                                    class="btn btn-sm btn-block text-nowrap m-1 btn-success" type="button"
                                    :disabled="group.loading || this.other.hasActAs">
                                    {{ txt.join }}
                                    &nbsp;
                                    <em class="material-icons mt-0 ml-1" aria-hidden="true">{{ person }}</em>
                                </button>
                                <button
                                    v-if="$attrs.onLeaveGroup"
                                    @click="$emit('leaveGroup', group)"
                                    class="btn btn-sm btn-block text-nowrap m-1 btn-danger" type="button"
                                    :disabled="group.loading || this.other.hasActAs">
                                    {{ txt.leave }}<em class="material-icons mt-0 ml-1" aria-hidden="true">{{ person_off }}</em>
                                </button>
                            </template>
                            <!-- Show group members -->
                            <button 
                                v-if="$attrs.onShowSubscribers"
                                class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap members-btn"
                                @click="$emit('showSubscribers', group)"
                                :data-id="encodeURIComponent(group.name)"
                                :disabled="this.other.hasActAs"
                                :data-name="group.displayExtension">{{ txt.members }}<em class="material-icons mt-0 ml-1" aria-hidden="true">group</em>
                            </button>
                            <!-- Remove from Group i manage -->
                            <button 
                                v-if="$attrs.onRemoveUser"
                                class="btn btn-sm btn-block text-nowrap m-1 btn-danger" type="button"
                                @click="$emit('removeUser', group)"
                                :disabled="group.loading || this.other.hasActAs"
                                :data-id="encodeURIComponent(group.name)"
                                :data-name="group.displayExtension">
                                    {{ txt.remove }}<em class="material-icons mt-0 ml-1" aria-hidden="true">{{ person_off }}</em>
                            </button>
                            <!-- -->
                            <a v-if="grouper && owner" :href="grouperUrl + group.uuid"
                                                       target="_blank"
                                                       class="btn btn-grouper btn-block btn-sm btn-success mt-0 text-nowrap"
                                                       role="button">
                                {{ txt.grouper }} &nbsp;
                                <em class="material-icons mt-0 ml-1" aria-hidden="true">link</em>
                            </a>
                        </span>
                        <span v-else>
                            <loader :active="group.loading" style="max-height: 20px"></loader>
                        </span>
                    </td>
                </tr>
            </tbody>
            <tbody v-if="nested">
                <tr class="table-secondary">
                    <td :colspan="numColumns">
                        <button type="button" 
                            @click="toggle"
                            class="btn btn-link btn-text collapse-btn fw-bold m-0 work-group-heading-btn"
                            role="button"
                            :aria-expanded="!show ? 'false' : 'true'">
                            {{ config.wgHeading || 'Working groups' }}
                            <em class="material-icons mt-0 ml-1" aria-hidden="true">{{ !show ? 'arrow_right' : 'arrow_drop_down'}}</em>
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
                                        <em class="material-icons mt-0 ml-1" aria-hidden="true">{{ show ? 'arrow_drop_down' : 'arrow_right' }}</em>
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
            </tbody>
        </table>
    `
}

/*<template v-if="showOptAction(group)">
                                <slot name="actionform"
                                    :groupname="group.name"
                                    :groupdisplayname="group.displayExtension"
                                    :txt="txt"
                                    :actionlabel="action === 'leavegroup' ? txt.leave : txt.join"
                                    :actionicon="action === 'leavegroup' ? 'person_off' : 'person'"
                                    :actiontype="action === 'leavegroup' ? 'btn-danger' : 'btn-success'"></slot>
                            </template>*/


/*
<tr class="table-secondary">
                    <td :colspan="columns.length">
                        <button type="button"
                            class="btn btn-link btn-text collapse-btn fw-bold m-0"
                            @click="toggle"
                            role="button"
                            :aria-expanded="[!show ? 'false' : 'true']">
                            {{ txt.adhocHeading }}
                            <em class="material-icons mt-0 ml-1" aria-hidden="true">{{ !show ? 'arrow_right' : 'arrow_drop_down' }}</em>
                        </button>
                    </td>
                </tr>
                */