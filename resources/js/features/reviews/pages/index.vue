<script setup lang="ts">

import MapsIcon from "@/core/components/ui/icons/MapsIcon.vue";
import ReviewItem from "@/features/reviews/components/ReviewsItem.vue";
import AppLayout from "@/core/components/layouts/AppLayout.vue";
import StarIcon from "@/core/components/ui/icons/StarIcon.vue";
import ReviewsEstimation from "@/features/reviews/components/ReviewsEstimation.vue";
</script>

<template>
    <AppLayout>
        <div class="reviews">
            <div class="reviews__content">
                <div class="reviews__head">
                    <div class="reviews__title">
                        <MapsIcon :width="13" :height="16">
                        </MapsIcon>

                        Яндекс Карты
                    </div>
                </div>

                <div class="reviews__body">
                    <div class="reviews__items">
                        <ReviewItem></ReviewItem>
                    </div>
                    <ReviewsEstimation :totalReviews="1145" :mark="4.7"></ReviewsEstimation>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped lang="scss">
    .reviews{
        &__content{
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        &__title{
            border: 1px solid #DCE4EA;
            border-radius: 8px;
            padding: 5px;
            padding-left: 6px;
            gap: 5px;
            width: fit-content;
            display: flex;
            align-items: center;
            font-size: 12px;
            font-weight: 500;
            color:#363740;
        }

        &__body{
            display: flex;
            gap: 21px;
        }

        &__items{
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
    }
</style>
