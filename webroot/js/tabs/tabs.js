const { computed } = window.Vue;

export default {
    props: {
        defaultTab: {
            type: String,
            default: 'Tab'
        }
    },
    data () {
        return {
            selected: '',
            tabs: [],
        }
    },
    provide() {
        return {
            active: computed(() => this.selected),
        }
    },
    created () {
        const slots = this.$slots.default();
        this.titles = slots.map(t => t.props.title);
        this.tabs = slots.map(t => t.props.name);
        this.selectTab(this.defaultTab);
    },
    methods: {
        selectTab (i) {
            if (i !== this.selected) {
                this.selected = i;
                this.$emit('change', i);
            }
        }
    },
    template: /*html*/`
        <nav id="grouper-plugin-tabs" class="nav nav-tabs mb-4 justify-content-start">
            <div class="d-flex nav-tab-group">
                <div class="nav-item" v-for="(tab, index) in tabs">
                    <button @click="selectTab(tab)" type="button" class="nav-link" :class="{'active': tab === selected}">{{ titles[index] }}</button>
                </div>
            </div>
        </nav>
        <slot></slot>
    `
}

