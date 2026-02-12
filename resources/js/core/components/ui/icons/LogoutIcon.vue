<script setup lang="ts">
import {computed} from "vue";
import BaseIcon from "@/core/components/ui/icons/BaseIcon.vue";

defineProps({
    width: {
        type: Number,
        required: true,
    },
    height:{
        type: Number,
        required: true
    },
    fill: {
        type: String,
        default: '#909AB4'
    },
    path: {
        type: String,
        default: '#909AB4'
    },
})

</script>

<template>
    <BaseIcon v-bind="$props">
        <path d="M2.2 17.7778H11V20H2.2C0.99 20 0 19 0 17.7778V2.2222C0 1 0.99 0 2.2 0H11V2.2222H2.2V17.7778Z" :fill="fill"/>
        <path d="M13.1 5L12.113 6.0071L15.319 9.2857H8V10.7143H15.319L12.106 13.9929L13.1 15L18 10L13.1 5Z" :fill="fill" :stroke="path"/>
    </BaseIcon>
</template>

<style scoped>

</style>
