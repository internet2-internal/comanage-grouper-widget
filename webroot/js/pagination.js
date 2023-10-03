import { getQueryParam, hasQueryParam, setQueryParam } from "./params.js";

export default {
    props: {
        perPageOptions: {
            type: Array,
            default: [10, 20, 50, 'all']
        },
        defaultPerPage: {
            type: Number,
            default: 10
        },
        page: {
            type: Number,
            default: 1
        },
        records: {
            type: Array,
            default: [],
        }
    },
    inject: ['txt'],
    data() {
        return {
            currentPage: hasQueryParam('page') ? getQueryParam('page') : 1,
            perPage: hasQueryParam('limit') ? getQueryParam('limit') : 10,
        }
    },
    watch: {
        currentPage(newValue) {
            setQueryParam('page', newValue);
        },
        perPage(newValue) {
            setQueryParam('limit', newValue);
            if (newValue === 'all') {
                this.currentPage = 1;
            }
        },
        records(newValue) {
            if (this.numbers <= 1) {
                this.currentPage = 1;
            }
        }
    },
    computed: {
        size() {
            let max = this.perPage;
            if (this.perPage === 'all') {
                max = this.records.length;
            }
            return max;
        },
        start() {
            return (this.currentPage - 1) * this.size;
        },
        end() {
            const last = (this.start + this.size);
            return last >= this.records.length ? this.records.length : last;
        },
        numbers() {
            return Math.ceil(this.records.length / this.size);
        },
        currentList() {
            return this.records.slice(this.start, this.end);
        },
        first() {
            return 1;
        },
        last() {
            return this.numbers;
        }
    },
    mounted() {
        this.currentPage = this.page;
    },
    template: /*html*/`
        <slot name="paginated"
            :records="currentList"
            :current="currentPage"
            :start="start + 1"
            :end="end"
            :total="records.length"></slot>
        <div class="pagination" v-if="end > 0">
            <div class="pagination-element d-flex align-items-center" v-if="numbers > 1">
                <div class="pagination-first pagination-item">
                    <button class="pagination-item-btn" @click="currentPage = first">
                        {{ txt.first }}
                    </button>
                </div>
                <div class="pagination-prev pagination-item">
                    <button class="pagination-item-btn" @click="currentPage = (currentPage > first) ? currentPage - 1 : first">
                        {{ txt.previous }}
                    </button>
                </div>
                <div class="pagination-numbers-list pagination-item pagination-item-list">
                    <div class="pagination-item" v-for="index in numbers" :key="index">
                        <button :class="{'current': index === currentPage}" class="pagination-item-btn" @click="currentPage = index">
                            {{ index }}
                        </button>
                    </div>
                </div>
                <div class="pagination-next pagination-item">
                    <button class="pagination-item-btn" @click="currentPage = (currentPage < last) ? currentPage + 1 : last">
                        {{ txt.next }}
                    </button>
                </div>
                <div class="pagination-last pagination-item">
                    <button class="pagination-item-btn" @click="currentPage = last">
                        {{ txt.last }}
                    </button>
                </div>
            </div>
            <div class="pagination-element">
                <form id="limit-page" class="pagination-form pagination-element pagination-limit d-flex align-items-center" method="get">
                    <label for="pageLimit">{{ txt.display }}</label>&nbsp;
                    <select name="pageLimit" id="pageLimit" v-model="perPage">
                        <option v-for="num in perPageOptions" :value="num">{{ num }}</option>
                    </select>&nbsp;
                    <span class="">{{ txt.records }}</span>
                </form>
            </div>
        </div>
    `
}


