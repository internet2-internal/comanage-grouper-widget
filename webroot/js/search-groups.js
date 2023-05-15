export default {
    props: {
      
    },
    inject: ['txt'],
    data() {
      return {
        query: ''
      }
    },
    methods: {
        search(event, q) {
            event.preventDefault();
            this.$emit('search', q);
        }
    },
    mounted() { },
    template: /*html*/`
        <form class="search mb-4" id="groupmemberForm" method="post" accept-charset="utf-8">
            <div id="search-grouper-form">
                <div class="d-flex">
                    <label class="sr-only" for="search">{{ txt.search }}</label>
                    <div class="input-group input-group-search">
                        <div class="input text">
                            <input name="search" class="form-control" :value="query" @input="event => query = event.target.value" type="text" id="search">
                        </div>
                        <div class="input-group-append">
                            <button class="btn btn-grouper btn-primary px-4" type="submit" value="Submit" @click="event => search(event, query)">
                                <em class="material-icons" aria-hidden="true">search</em>
                                <span class="ml-2 text-sml">{{ txt.searchForGroups }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    `
}