import Popover from './popover.js';

export default {
    props: {
        columns: {
            type: Array,
            default: ['name', 'role', 'description', 'status', 'action']
        },
        groups: {
            type: Array,
            default: []
        },
        members: {
            type: Boolean,
            default: false,
        },
        grouper: {
            type: Boolean,
            default: false,
        }
    },
    inject: ['txt', 'owner', 'grouperUrl'],
    directives: {
        Popover
    },
    data() {
      
    },
    methods: {
        showOptAction(group) {
            if (this.$attrs.onLeaveGroup){
                return group.optOut;
            } else {
                return this.$attrs.onJoinGroup !== null;
            }
        },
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
                <tr v-for="group in groups" class="collapse-adhoc-group-parent">
                    <td class="pl-3" v-if="columns.indexOf('name') > -1">
                        <span v-popover="group.name" class="grpr-popover-toggle">
                            {{ group.friendlyName || 'No Name' }}
                        </span>
                    </td>
                    <td v-if="columns.indexOf('role') > -1">&mdash;</td>
                    <td v-if="columns.indexOf('description') > -1">{{ group.description || txt.descrZeroState }}</td>
                    <td v-if="columns.indexOf('status') > -1">{{ group.enabled && group.enabled === 'T' ? 'Enabled' : 'Disabled' }}</td>
                    <td>
                        <span class="d-flex flex-row justify-content-center align-items-center">
                            <template v-if="showOptAction(group)">
                                <button
                                    v-if="$attrs.onJoinGroup"
                                    class="btn btn-sm btn-block text-nowrap m-1 btn-success" type="submit">
                                    {{ txt.join }}
                                    &nbsp;
                                    <em class="material-icons mt-0" aria-hidden="true">{{ person }}</em>
                                </button>
                                <button
                                    v-if="$attrs.onLeaveGroup"
                                    class="btn btn-sm btn-block text-nowrap m-1 btn-danger" type="submit">
                                    {{ txt.leave }}
                                    &nbsp;
                                    <em class="material-icons mt-0" aria-hidden="true">{{ person_off }}</em>
                                </button>
                            </template>
                            <button 
                                v-if="$attrs.onShowSubscribers"
                                class="btn btn-grouper btn-block btn-primary btn-sm m-1 text-nowrap members-btn"
                                @click="$emit('showSubscribers', group)"
                                :data-id="encodeURIComponent(group.name)"
                                :data-name="group.friendlyName">{{ txt.members }}<em class="material-icons mt-0" aria-hidden="true">group</em>
                            </button>
                            <a v-if="grouper && owner" :href="grouperUrl + group.uuid" class="btn btn-grouper btn-block btn-sm btn-success mt-0 text-nowrap" target="_blank" role="button">
                                {{ txt.grouper }} &nbsp;
                                <em class="material-icons mt-0" aria-hidden="true">link</em>
                            </a>
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    `
}

/*<template v-if="showOptAction(group)">
                                <slot name="actionform"
                                    :groupname="group.name"
                                    :groupdisplayname="group.friendlyName"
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
                            <em class="material-icons mt-0" aria-hidden="true">{{ !show ? 'arrow_right' : 'arrow_drop_down' }}</em>
                        </button>
                    </td>
                </tr>
                */