<script setup lang="ts">

import SettingsIcon from "@/core/components/ui/icons/SettingsIcon.vue";
</script>

<template>
    <aside class="aside">
        <p class="aside__account">
            Название аккаунта
        </p>
        <hr>
        <div class="aside__menu menu-aside">
            <div class="menu-aside__content">
                <div class="menu-aside__body">
                    <div class="menu-aside__items">
                        <div class="menu-aside__item">
                            <div class="menu-aside__item-content">
                                <div class="menu-aside__item-head">
                                    <div class="menu-aside__item-title">
                                        <SettingsIcon :width="21" :height="20"></SettingsIcon>
                                        Отзывы
                                    </div>
                                </div>
                                <div class="menu-aside__item-body">
                                    <div class="menu-aside__item-links">
                                        <a href="#" class="menu-aside__item-link">Отзывы</a>
                                        <a href="#" class="menu-aside__item-link">Настройка</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</template>

<style scoped>

</style>
