<script setup lang="ts">

import InputBlock from "@/core/components/ui/form/InputBlock.vue";
import {PropType, Ref, ref} from "vue";
import AppButton from "@/core/components/ui/form/AppButton.vue";
import AppLayout from "@/core/components/layouts/AppLayout.vue";
import {useForm} from "@inertiajs/vue3";

interface OrganizationInterface{
    id: number,
    user_id: number,
    link: string,
    lastUploadedAt: string
}

const props = defineProps({
    organization: {
        type: Object as PropType<OrganizationInterface>,
        default: null,
    },
});

const form = useForm({
    link: props.organization?.link || '',
});

const submit = () => {
    form.post('/settings');
};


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
                            v-model="form.link"
                            :error="form.errors.link"
                        ></InputBlock>
                        <AppButton
                            @click="submit"
                            :is-loading="form.processing"
                        >Сохранить</AppButton>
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
