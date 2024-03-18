export default {
    props: {
        first: {
            type: Number,
            default: 0
        },
        last: {
            type: Number,
            default: 10
        },
        total: {
            type: Number,
            default: 100
        },
        searched: {
            type: Boolean,
            default: true
        }
    },
    inject: ['txt'],
    template: /*html*/`
        <div class="counter d-flex justify-content-start align-items-center rounded-0">
            <div v-if="searched" class="pagination-element pagination-counter muted">
                <template  v-if="total > 0">
                Viewing {{first}}-{{last}} of {{total}}
                </template>
                <template v-else>
                {{ txt.zero.records }}
                </template>
            </div>
        </div>
    `
}
