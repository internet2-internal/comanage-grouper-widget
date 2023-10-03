export default {
    props: {
        pages: {
            type: Array,
            default: [],
        }
    },
    template: /*html*/`
        <div class="px-4 d-flex flex-column justify-content-center align-items-center">
            <a v-for="page in pages" class="btn btn-primary btn-block text-nowrap" :href="page.url">
                {{ page.label }}
            </a>
        </div>
    `
}