<script setup lang="ts">

import MapsIcon from "@/core/components/ui/icons/MapsIcon.vue";
import StarIcon from "@/core/components/ui/icons/StarIcon.vue";

const props = defineProps({
    date: {
        type: String,
        required: true
    },
    estimation: {
        type: Number,
        required: true
    },
    personName: {
        type: String,
        required: true
    },
    personPhone: {
        type: String,
        default: null
    },
    text: {
        type: String,
        required: true
    }
})
</script>

<template>
    <div class="reviews__item item-reviews">
        <div class="item-reviews__content">
            <div class="item-reviews__head">
                <div class="item-reviews__data">
                    <div class="item-reviews__title">
                        {{ date }} Филиал 1
                    </div>
                    <div class="item-reviews__icon">
                        <MapsIcon :width="12" :height="15"></MapsIcon>
                    </div>
                </div>
                <div class="item-reviews__stars">
                    <StarIcon
                        v-for="i in 5"
                        :key="i"
                        :width="24"
                        :height="24"
                        :is-empty="i > parseInt(estimation)"
                    ></StarIcon>
                </div>
            </div>
            <div class="item-reviews__body">
                <div class="item-reviews__person">
                    <span class="item-reviews__person-name">{{ personName }}</span>
                    <span class="item-reviews__person-phone">{{ personPhone }}</span>
                </div>
                <p class="item-reviews__text">
                    {{ text }}
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped lang="scss">
.item-reviews{
    background: #FFFFFF;
    border: 1px solid #E0E7EC;
    box-shadow: 0px 3px 6px 0px #5C656F4D;
    padding: 13px 15px 30px 15px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    border-radius: 12px;
    color:#363740;

    &__content{
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    &__head{
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    &__data{
        display: flex;
        gap: 10px;
    }

    &__title{
        font-size: 12px;
        font-weight: 700;
    }

    &__stars{
        display: flex;
        gap: 3px;
    }

    &__body{
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    &__person{
        display: flex;
        align-items: center;
        gap: 12px;
        line-height: 1;

        &-name{
            font-size: 12px;
            font-weight: 700;
        }
        &-phone{
            font-size: 10px;
            font-weight: 700;
        }
    }

    &__text{
        font-size: 12px;
        font-weight: 400;
    }
}
</style>
