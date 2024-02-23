export default {
    props: {
        active: {
            type: Boolean,
            default: false,
        },
        classList: {
            type: String,
            default: "counter d-flex justify-content-start align-items-center rounded-0"
        }
    },
    template: /*html*/`
        <div v-if="active" :class="classList">
            <svg id="grouper-loader" class="fade-out-half" role="status" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 100">
                <circle r="20%" cx="15%" cy="50%" color="#000" />
                <circle r="20%" cx="50%" cy="50%" color="#000" />
                <circle r="20%" cx="85%" cy="50%" color="#000" />
            </svg>
            <p class="sr-only">Loading...</p>
        </div>
    `
}
