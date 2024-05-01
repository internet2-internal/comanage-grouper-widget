export default {
    mounted(el) {
      jQuery(el).popover({
        trigger: 'hover',
        placement: 'top',
        container: 'body'
      })
    }
}