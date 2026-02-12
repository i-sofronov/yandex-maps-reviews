<script setup lang="ts">

import MapsIcon from "@/core/components/ui/icons/MapsIcon.vue";
import ReviewItem from "@/features/reviews/components/ReviewItem.vue";
</script>

<template>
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
                <div class="reviews__estimation">
                    <div class="reviews__estimation-head">
                        <div class="reviews__estimation-mark">
                            4.7
                        </div>
                        <div class="reviews__estimation-stars">
                            <div class="reviews__estimation-star"></div>
                            <div class="reviews__estimation-star"></div>
                            <div class="reviews__estimation-star"></div>
                            <div class="reviews__estimation-star"></div>
                            <div class="reviews__estimation-star"></div>
                        </div>
                    </div>
                    <div class="reviews__estimation-body">
                        <div class="reviews__estimation-reviews">
                            Всего отзывов: 1 145
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped lang="scss">

</style>
