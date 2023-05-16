export default {
    props: {
        title: {
            type: String,
            default: 'Tab'
        },
        name: {
            type: String,
            default: 'groupmember'
        },
    },
    inject: ['txt', 'active'],
    template: /*html*/`
        <div v-if="active === name">
            <slot></slot>
        </div>
    `
}