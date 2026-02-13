<script setup lang="ts">
    import BaseIcon from "@/core/components/ui/icons/BaseIcon.vue";

    defineProps({
        height: {
            type: Number,
            required: true,
        },
        width: {
            type: Number,
            required: true,
        },
        fill: {
            type: String,
            default: '#FBBC04'
        },
        viewBox: {
            type: String,
            default: '0 0 24 24'
        },
        isEmpty: {
            type: Boolean,
            default: false
        }
    })
</script>

<template>
    <BaseIcon v-bind="$props">
        <path v-if="!isEmpty" d="M12 0C12.1116 0 12.1852 0.205256 12.1852 0.205256L15.7078 7.76988L24 9.04698L18 15.249L19.4165 24L12 19.865L4.58351 24L6 15.249L0 9.04658L8.29215 7.76947L11.8116 0.211305C11.8116 0.211305 11.8884 0 12 0Z" :fill="fill"/>
        <path v-else fill="#fff" d="M15.4814 7.875L15.5381 7.99707L15.6699 8.0166L23.4834 9.21973L17.8203 15.0752L17.7334 15.165L17.7529 15.2891L19.0869 23.5293L12.1221 19.6465L12 19.5791L11.8779 19.6465L4.91211 23.5293L6.24707 15.2891L6.2666 15.165L6.17969 15.0752L0.515625 9.21973L8.33008 8.0166L8.46191 7.99609L8.51855 7.875L11.999 0.397461L15.4814 7.875Z" stroke="#6C757D" stroke-width="0.5"/>
    </BaseIcon>
</template>

<style scoped>


</style>
