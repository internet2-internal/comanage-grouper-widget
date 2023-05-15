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
        }
    },
    template: /*html*/`
        <div class="counter d-flex justify-content-start align-items-center rounded-0">
            <div class="pagination-element pagination-counter muted">
                Viewing {{first}}-{{last}} of {{total}}
            </div>
        </div>
    `
}
