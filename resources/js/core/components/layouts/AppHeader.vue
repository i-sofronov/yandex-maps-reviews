<script setup lang="ts">

import AppLogo from "@/core/components/ui/AppLogo.vue";
import LogoutIcon from "@/core/components/ui/icons/LogoutIcon.vue";
</script>

<template>
<header class="header">
    <div class="header__content">
        <div class="header__body">
            <div class="header__logout">
                <LogoutIcon :height="20" :width="19"></LogoutIcon>
            </div>
        </div>
    </div>
</header>
</template>

<style scoped>
.header{
    width: 100%;
    padding: 10px 21px;
    overflow: hidden;
    display: flex;
    align-items: center;
    flex-direction: row-reverse;
    justify-content: space-between;
    background-color: #fff;
    grid-row: span 1;
    grid-column: 1 / -1;
    height: 75px;
    border-bottom: 1px solid #DCE4EA;
}
</style>
