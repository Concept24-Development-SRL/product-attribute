Nova.booting((Vue, router, store) => {
    Vue.component('index-product-attribute', require('./components/IndexField'))
    Vue.component('detail-product-attribute', require('./components/DetailField'))
    Vue.component('form-product-attribute', require('./components/FormField'))
})
