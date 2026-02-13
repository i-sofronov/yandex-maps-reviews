<template>
    <div class="wrapper">
        <div class="container">
            <div class="layout">
                <AppHeader class="layout-header"></AppHeader>
                <AppAside class="layout-aside"></AppAside>
                <main class="layout-main main">
                    <slot></slot>
                </main>
            </div>
        </div>

        <AppFlashHandler />

        <Notification
            :title="notification.title"
            :text="notification.text"
            :type="notification.type"
            :duration="notification.duration"
            :show="notification.show"
        />
    </div>
</template>

<script setup lang="ts">

import Notification from '@/core/components/ui/notification/AppNotification.vue'
import AppFlashHandler from '@/core/components/ui/notification/AppFlushHandler.vue'
import AppHeader from "@/core/components/layouts/AppHeader.vue";
import AppAside from "@/core/components/layouts/AppAside.vue";
import { useNotificationProvider } from '@/core/composables/useNotification';

const { notification } = useNotificationProvider()

</script>

<style scoped lang="scss">
.wrapper{
    width: 100%;
    height: 100%;
    min-height:100vh;
    position: relative;
    overflow: hidden;
}
.container{
    width: 100%;
    max-width: 1400px;
    padding: 0;
    margin: 0 auto;
    height: 100vh;
    min-height: 100%;
}

.layout{
    width: 100%;
    display: grid;
    grid-template-columns: 280px repeat(11, 1fr);
    grid-template-rows: 75px 1fr;
    gap: 0;
    height: calc(100vh - 20px);

    &-header {
        grid-column: 1 / -1;
        grid-row: 1;
        z-index: 1;
    }
    &-aside {
        grid-column: 1 / 2;
        grid-row: 1 / 3;
        z-index: 2;
    }
    &-main {
        grid-column: 2 / -1;
        grid-row: 2;
    }
}

.main{
    background-color: #fff;
    padding: 17px 26px;
    overflow: hidden;
    min-height: 0;
    display: flex;
    flex-direction: column;
}
</style>
