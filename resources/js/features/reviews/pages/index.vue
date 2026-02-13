<script setup lang="ts">

import MapsIcon from "@/core/components/ui/icons/MapsIcon.vue";
import ReviewItem from "@/features/reviews/components/ReviewsItem.vue";
import AppLayout from "@/core/components/layouts/AppLayout.vue";
import StarIcon from "@/core/components/ui/icons/StarIcon.vue";
import ReviewsEstimation from "@/features/reviews/components/ReviewsEstimation.vue";
import {PropType} from "vue";

interface ReviewInterface{
    id: number,
    yandex_organization_id: number,
    person_name: string,
    person_phone: string|null,
    external_id: number,
    date: string,
    estimation: number,
    text: string
}

interface PaginationInterface {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    links: Array<{ url: string | null; label: string; active: boolean }>;
}

const props = defineProps({
    reviews: {
        type: Array as PropType<ReviewInterface[]>,
        default: [] as ReviewInterface[]
    },
    pagination: {
        type: Object as PropType<PaginationInterface | null>,
        default: null,
    },
})

const goToPage = (url: string | null) => {
    if (url) {
        router.get(url, {}, { preserveState: true, preserveScroll: true });
    }
};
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
                    <div
                        v-if="reviews && reviews.length > 0"
                        class="reviews__items">
                        <ReviewItem
                            v-for="review in reviews"
                            :key="review.id"
                            :date="review.date"
                            :person-name="review.person_name"
                            :text="review.text"
                            :estimation="review.estimation"
                        ></ReviewItem>
                    </div>
                    <div
                        v-else
                        class="reviews__items --empty">
                        <p>Сейчас здесь пусто, перейдите в раздел "Настройка" и сохраните ссылку</p>
                    </div>

                    <nav v-if="pagination && pagination.last_page > 1" class="pagination">
                        <button
                            v-for="link in pagination.links"
                            :key="link.label"
                            @click="goToPage(link.url)"
                            :disabled="!link.url || link.active"
                            class="pagination__link"
                            :class="{ 'pagination__link--active': link.active }"
                            v-html="link.label"
                        />
                    </nav>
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
            width: 100%;

            &.--empty{
                font-size: 12px;
            }
        }
    }
</style>
