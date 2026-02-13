<template>
    <div class="wrapper">
        <div class="__container">
            <div class="layout">
                <main class="main">
                    <slot></slot>
                </main>
            </div>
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
</template>

<script setup lang="ts">
import Notification from '@/core/components/ui/notification/AppNotification.vue'
import AppFlashHandler from '@/core/components/ui/notification/AppFlushHandler.vue'
import { useNotificationProvider } from '@/core/composables/useNotification';

const { notification } = useNotificationProvider()
</script>

<style scoped lang="scss">
.wrapper{
    width: 100%;
    height: 100%;
    min-height:100vh;
    position: relative;
    background-color: #F0F0F0;
    overflow: hidden;
}
.__container{
    width: 100%;
    max-width: 1400px;
    padding: 10px;
    margin: 0 auto;
    height: 100vh;
    min-height: 100%;
}
.layout{
    height: 100%;
}
.main{
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
}
</style>
