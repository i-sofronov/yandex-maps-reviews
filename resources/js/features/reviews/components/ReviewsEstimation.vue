<script setup lang="ts">

import StarIcon from "@/core/components/ui/icons/StarIcon.vue";

defineProps({
    mark: {
        type: Number,
        required: true
    },
    totalReviews: {
        type: Number,
        required: true
    }
})
</script>

<template>
    <div class="reviews__estimation estimation-reviews">
        <div class="estimation-reviews__head">
            <div class="estimation-reviews__mark">
                {{ mark }}
            </div>
            <div class="estimation-reviews__stars">
                <StarIcon
                    v-for="i in 5"
                    :key="i"
                    :width="24"
                    :height="24"
                    :is-empty="i > parseInt(mark)"
                ></StarIcon>
            </div>
        </div>
        <div class="estimation-reviews__body">
            <div class="estimation-reviews__reviews">
                Всего отзывов: {{ totalReviews }}
            </div>
        </div>
    </div>
</template>

<style scoped lang="scss">
.estimation-reviews{
    width: 100%;
    background: #FFFFFF;
    border: 1px solid #E0E7EC;
    border-radius: 12px;
    padding: 16px 18px 47px 18px;
    max-width: 263px;
    box-shadow: 0px 1px 6px 0px #5C656F4D;

    &__head{
        display: flex;
        gap: 10px;
        align-items: center;
        padding-bottom: 9px;
        border-bottom: 2px solid #F1F4F7
    }

    &__mark{
        font-size: 40px;
        font-weight: 500;
        color:#363740;
        line-height: 1;
    }

    &__stars{
        display: flex;
        gap: 9px;
    }

    &__body{
        padding-top: 16px;
    }

    &__reviews{
        font-size: 12px;
        font-weight: 700;
        color:#363740;
        line-height: 1;
    }
}
</style>
