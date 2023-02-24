export default {
    mounted(el, { value }) {
      jQuery(el).popover({
        content: value,
        trigger: 'hover',
        placement: 'top',
        container: 'body'
      })
    }
}