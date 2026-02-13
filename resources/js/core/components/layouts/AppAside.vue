<script setup lang="ts">

import SettingsIcon from "@/core/components/ui/icons/SettingsIcon.vue";
import AppLogo from "@/core/components/ui/AppLogo.vue";
import { usePage } from '@inertiajs/vue3'
import {computed} from "vue";

const page = usePage()
const currentModule = computed(() => {
    return page.props.current_module;
})

const moduleMenuItems = {
    reviews: {
        title: 'Отзывы',
        icon: SettingsIcon,
        links: [
            {
                title: 'Отызвы',
                route: '/reviews'
            },
            {
                title: 'Настройка',
                route: '/settings'
            },
        ]
    }
}

const currentPath = computed(() => page.url);

const isLinkActive = (route: string) => currentPath.value === route

const isModuleActive = (links: Array<{route: string}>) => {
    return links.some(link => isLinkActive(link))
}
</script>

<template>
    <aside class="aside">
        <div class="aside__logo logo">
            <AppLogo :height="28" :width="160"></AppLogo>
        </div>
        <p class="aside__account">
            Название аккаунта
        </p>
        <hr>
        <div class="aside__menu menu-aside">
            <div class="menu-aside__content">
                <div class="menu-aside__body">
                    <div class="menu-aside__items">
                        <div
                            v-for="(item, moduleKey) in moduleMenuItems"
                            class="menu-aside__item"
                            :class="{'--active': isModuleActive(item.links)}"
                        >
                            <div class="menu-aside__item-content">
                                <div class="menu-aside__item-head">
                                    <div class="menu-aside__item-title">
                                        <component :is="item.icon" :height="21" :width="20"></component>
                                        {{ item.title }}
                                    </div>
                                </div>
                                <div class="menu-aside__item-body">
                                    <div class="menu-aside__item-links">
                                        <a
                                            v-for="link in item.links"
                                            :key="link.route"
                                            :href="link.route"
                                            :class="{'--active': isLinkActive(link.route)}"
                                            class="menu-aside__item-link"
                                        >
                                            {{ link.title }}
                                        </a>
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

<style scoped lang="scss">
.aside {
    width: 100%;
    height: 100%;
    background-color: #fff;
    box-sizing: border-box;
    padding: 30px 15px;

    &__logo{
        margin-bottom: 14px;
        margin-left: 14px;
    }

    &__account{
        font-size: 16px;
        font-weight: 700;
        line-height: 1;
    }

    hr{
        height: 1px;
        display: block;
        background-color: #DCE4EA;
        margin-top: 40px;
        margin-bottom: 14px;
    }
}

.menu-aside{
    color:#363740;

    &__content{
        display: flex;
        flex-direction: column;
        gap: 14px
    }

    &__body{
        display: flex;
        flex-direction: column;
    }

    &__items{
        display: flex;
        flex-direction: column;
        gap:8px;
    }

    &__item{
        &-content{
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        &-head{}

        &-title{
            padding: 14px 16px;
            border-radius: 12px;
            display: flex;
            gap: 14px;
            font-size: 16px;
            font-weight: 500;
            align-items: center;
        }

        &.--active{
            .menu-aside__item-title{
                box-shadow: 0px 2px 1px 0px #00000005;
            }
        }

        &-links{
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        &-link{
            display: block;
            width: 100%;
            border-radius: 12px;
            padding: 4px 16px;
            padding-left: 49px;
            font-size: 12px;
            font-weight: 500;
            color: inherit;

            &.--active{
                box-shadow: 0px 2px 1px 0px #00000005;
            }
        }
    }
}
</style>
