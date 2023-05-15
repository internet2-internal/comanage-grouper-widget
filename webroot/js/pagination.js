export default {
    props: {
        current: {
            type: Number,
            default: 1
        }
    },
    inject: ['txt'],
    data() {
      return {
        query: ''
      }
    },
    methods: {
        change() {

        }
    },
    computed: {
        numbers() {
            return 5;
        }
    },
    mounted() { },
    template: /*html*/`
        <div class="pagination">
            <div class="pagination-element d-flex align-items-center">
                <div class="pagination-first pagination-item">
                    <button class="pagination-item-btn">
                        {{ txt.first }}
                    </button>
                </div>
                <div class="pagination-prev pagination-item">
                    <button class="pagination-item-btn">
                        {{ txt.previous }}
                    </button>
                </div>
                <div class="pagination-numbers-list pagination-item pagination-item-list">
                    <div class="pagination-item" v-for="index in numbers" :key="index">
                        <button :class="{'current': index === current}" class="pagination-item-btn">
                            {{ index }}
                        </button>
                    </div>
                </div>
                <div class="pagination-next pagination-item">
                    <button class="pagination-item-btn">
                        {{ txt.next }}
                    </button>
                </div>
                <div class="pagination-last pagination-item">
                    <button class="pagination-item-btn">
                        {{ txt.last }}
                    </button>
                </div>
            </div>
        </div>
    `
}


