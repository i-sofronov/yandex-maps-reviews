<script setup lang="ts">

import MapsIcon from "@/core/components/ui/icons/MapsIcon.vue";
</script>

<template>
    <div class="reviews__item item-reviews">
        <div class="item-reviews__content">
            <div class="item-reviews__head">
                <div class="item-reviews__data">
                    <div class="item-reviews__title">
                        12.09.2022 14:22   Филиал 1
                    </div>
                    <div class="item-reviews__icon">
                        <MapsIcon :width="12" :height="15"></MapsIcon>
                    </div>
                </div>
            </div>
            <div class="item-reviews__body">
                <div class="item-reviews__person">
                    <span class="item-reviews__person-name">Наталья</span> <span class="item-reviews__person-phone">+7 900 000 00 00</span>
                </div>
                <p class="item-reviews__text">
                    Так, с чего начать... Разнообразная алкогольная продукция, множество закусок и обычных блюд. Кухня вкусная и
                    Разнообразная, от супа и салатов до мясных продуктов. Персонал молодые девушки, общительная и доброжелательные,
                    всегда подскажут, вовремя принесут и вызовут такси. Отдыхали на летней веранде, свежо и тепло, в общем самое то в
                    жаркую погоду. Сами залы не сильно рассмотрел, но видел что они удобные и просторные.
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped lang="scss">

</style>
