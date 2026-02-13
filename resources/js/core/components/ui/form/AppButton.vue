<template>
    <button @click="emits('click', $event)" :class="['btn', buttonClassList, buttonLoading, buttonSuccess, buttonError]">
        <slot></slot>

        <div class="btn__spin">
            <div class="btn__spinner"></div>
        </div>
    </button>
</template>

<script lang="ts" setup>

import { computed, defineEmits, PropType } from 'vue';

const props = defineProps({
    style: {
        type: String as PropType<'--primary'>,
        required: false,
        default: '--primary'
    },
    fill: {
        type: String as PropType<'--filled' | '--outline'>,
        default: '--filled'
    },
    size: {
        type: String as PropType<'--xxl' | '--xl' | '--md' | '--sm'>,
        default: '--md'
    },
    border:{
        type: String as PropType<'--rounded'>,
        default: null
    },
    isLoading: {
        type: Boolean,
        default: false,
    },
    isSuccess: {
        type: Boolean,
        default: false,
    },
    isError: {
        type: Boolean,
        default: false,
    }
});

const buttonClassList = computed(() => {
    return props.style + ' ' + props.fill + ' ' + props.size + ' ' + (props.border || '')
})

const buttonLoading = computed(() => {
    return props.isLoading ? '--loading' : ''
})

const buttonSuccess = computed(() => {
    return props.isSuccess ? '--success' : ''
})

const buttonError = computed(() => {
    return props.isError ? '--error' : ''
})

const emits = defineEmits(['click']);

</script>

<style scoped lang="scss">
.btn {
    outline: none;
    border: 1px solid;
    border-radius: 6px;
    padding: 4px 26px;
    display: flex;
    flex-direction: row;
    gap: 5px;
    align-items: center;
    font-size: 14px;
    font-weight: 600;
    transition: all .2s linear;
    line-height: 1;
    text-align: center;
    justify-content: center;
    position: relative;
    overflow: hidden;

    &:active{
        transform: translateY(1px);
    }

    &.--primary.--outline {
        background-color: rgba(0, 0, 0, 0);
        border-color: #339AF0;
        color: #339AF0;
    }

    &.--primary.--filled {
        background-color: #339AF0;
        border-color: #339AF0;
        color: #fff;

        &:hover{
            background-color: #2387dc;
            border-color:#2387dc;
        }
    }

    &.--xxl {
        padding: 14px 46px;
    }

    &.--xl {
        padding: 12px 32px;
        width: 100%;
    }

    &.--md {
        padding: 4px 26px;
        width: fit-content;
    }

    &.--sm {
        padding: 4px 7px;
        width: fit-content;
    }

    &.--rounded {
        border-radius: 35px;
    }

    &__spin {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #fff;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;


    }

    &__spinner {
        width: 17px;
        height: 17px;
        border: 1px solid transparent;
        border-top: 1px solid #339AF0;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    &.--primary.--filled {
        .btn__spin{
            background-color: #339AF0;
        }

        .btn__spinner{
            border-top: 2px solid #fff;
        }
    }

    &.--loading {
        pointer-events: none;

        .btn__spin {
            opacity: 1;
            visibility: visible;
        }

        :slotted(*) {
            opacity: 0;
            visibility: hidden;
        }
    }

    &.--success{
        background-color: #1DB491!important;
        color:#fff!important;
        border-color: #1DB491!important;
    }

    &.--error{
        background-color: #FF455C!important;
        color:#fff!important;
        border-color: #FF455C!important;
    }

    &.--error :slotted(svg){
        path{
            stroke: #fff!important;
        }
    }

    &.--success :slotted(svg){
        path{
            stroke: #fff!important;
        }
    }
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
</style>
