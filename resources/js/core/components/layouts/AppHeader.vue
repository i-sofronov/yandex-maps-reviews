<script setup lang="ts">

import AppLogo from "@/core/components/ui/AppLogo.vue";
import LogoutIcon from "@/core/components/ui/icons/LogoutIcon.vue";
</script>

<template>
<header class="header">
    <div class="header__content">
        <div class="header__body">
            <div class="header__logo logo">
                <AppLogo :height="28" :width="160"></AppLogo>
            </div>
            <div class="header__logout">
                <LogoutIcon :height="20" :width="12"></LogoutIcon>
            </div>
        </div>
    </div>
</header>
</template>

<style scoped>

</style>
