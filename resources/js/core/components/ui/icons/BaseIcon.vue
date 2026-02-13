<script setup lang="ts">
import {computed} from "vue";

const props = defineProps({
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
    }
})

const viewBox = computed(() => {
    return `0 0 ${props.width} ${props.height}`
})
</script>

<template>
    <svg
        :path="path"
        :fill="fill"
        :height="height"
        :width="width"
        :viewBox="viewBox"
        :style="{width: width, height: height}"
        xmlns="http://www.w3.org/2000/svg"
    >
        <slot></slot>
    </svg>
</template>

<style scoped>

</style>
