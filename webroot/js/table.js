import Popover from './popover.js';
import Loader from './loader.js';

export default {
    components: {
        Loader
    },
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
    methods: {
        showOptAction(group) {
            if (this.$attrs.onLeaveGroup){
                return group.optOut;
            } else {
                return this.$attrs.onJoinGroup !== null;
            }
        },
    },
}