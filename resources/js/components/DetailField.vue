<template>

    <div class="flex border-b border-40 leading-none" :field="field">
        <div class="w-1/4 py-4">
            {{ field.indexName }}
        </div>
        <div class="w-3/4">
            <div class="inline-flex">
                <div class="bg-blue-dark text-white rounded text-sm text-left bg-grey-light px-4 py-2 m-2" v-for="item in field.values_selected">{{ item }}</div>
            </div>
        </div>
    </div>


</template>

<style>
    .bg-blue{
        background-color: #3490dc;
    }
    .bg-blue-light{
        background-color: #6cb2eb;
    }
    .bg-blue-dark{
        background-color: #2779bd;
    }
    .text-white
    {
        color: #FFFFFF;
    }
</style>

<script>
export default {
    props: ['resource', 'resourceName', 'resourceId', 'field'],
}
</script>
