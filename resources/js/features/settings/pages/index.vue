<script setup lang="ts">

import InputBlock from "@/core/components/ui/form/InputBlock.vue";
import {Ref, ref} from "vue";
import AppButton from "@/core/components/ui/form/AppButton.vue";
import AppLayout from "@/core/components/layouts/AppLayout.vue";

const link: Ref<string> = ref('')
</script>

<template>
    <AppLayout>
        <div class="settings">
            <div class="settings__content">
                <div class="settings__head">
                    <div class="settings__title">
                        Подключить Яндекс
                    </div>
                </div>
                <div class="settings__body">
                    <div class="settings__form">
                        <InputBlock
                            :inputID="'yandex-link'"
                            :label="'Укажите ссылку на Яндекс, пример https://yandex.ru/maps/org/samoye_populyarnoye_kafe/1010501395/reviews/'"
                            v-model="link"
                        ></InputBlock>
                        <AppButton>Сохранить</AppButton>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped lang="scss">
    .settings{
        &__content{
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        &__title{
            font-size: 16px;
            font-weight: 600;
            color:#252733;
        }

        :deep(#yandex-link){
            width: 480px;
        }
    }
</style>
