import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
    app.component('index-product-attribute', IndexField)
    app.component('detail-product-attribute', DetailField)
    app.component('form-product-attribute', FormField)
})
