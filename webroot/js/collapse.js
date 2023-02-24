export default {
    props: {
      default: {
        type: Boolean,
        default: false
      }
    },
    components: {
    },
    data() {
      return {
        collapsed: false,
      }
    },
    methods: {
      toggle () {
        this.collapsed = !this.collapsed;
      }
    },
    mounted() {
      this.collapsed = this.default;
    },
    template: /*html*/`
      <slot :toggle="toggle" :show="!collapsed"></slot>
    `
}