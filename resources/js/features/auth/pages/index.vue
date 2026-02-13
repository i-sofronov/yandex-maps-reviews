<template>
    <AuthLayout>
        <section class="login">
            <div class="login__content">
                <div class="login__header">
                    <div class="login__title">
                        Авторизация
                    </div>
                </div>
                <div class="login__body">
                    <form class="login__form form" @submit.prevent="submit">
                        <InputBlock
                            :label="'Ваш логин'"
                            :inputType="'text'"
                            :inputPlaceholder="'Логин'"
                            :inputID="'login-email'"
                            :error="errors.login"
                            v-model="form.login"
                        ></InputBlock>
                        <InputBlock
                            :label="'Ваш пароль'"
                            :inputType="'password'"
                            :inputPlaceholder="'Пароль'"
                            :inputID="'login-password'"
                            :error="errors.password"
                            v-model="form.password"
                        ></InputBlock>

                        <AppButton :size="'--xl'">Подтвердить</AppButton>
                    </form>
                </div>
                <div class="login__footer"></div>
            </div>
        </section>
    </AuthLayout>
</template>

<script setup lang="ts">
import AuthLayout from "@/features/auth/components/layout/AuthLayout.vue";
import { useForm } from '@inertiajs/vue3';
import AppButton from "@/core/components/ui/form/AppButton.vue";
import InputBlock from "@/core/components/ui/form/InputBlock.vue";
import {reactive} from "vue";

const form = useForm({
    login: '',
    password: '',
});

const errors = reactive([])

const submit = () => {
    form.post('/login', {
        onFinish: () => {
            form.login = '';
            form.password = '';
        },
        onError: (err) => {
            errors = err
            console.log('Ошибки при авторизации:', err);
        },
        onSuccess: () => {
            console.log('Авторизация успешна');
        }
    });
};
</script>

<style scoped lang="scss">
.form{
}
.login{
    background-color: #fff;
    padding: 21px 34px;
    border-radius: 8px;
    max-width: 527px;
    width: 100%;
    display: flex;
    flex-direction: column;
    margin: auto;

    &__content{
    }

    &__header{
        margin-bottom: 21px;
    }

    &__title{
        font-size: 17px;
        font-weight: 550;
    }
}
</style>
