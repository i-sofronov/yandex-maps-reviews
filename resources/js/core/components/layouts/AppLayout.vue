<template>
    <div class="wrapper">
        <div class="container">
            <div class="layout">
                <AppHeader></AppHeader>
                <AppAside></AppAside>
                <main class="main">
                    <slot></slot>
                </main>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">

import AppHeader from "@/core/components/layouts/AppHeader.vue";
import AppAside from "@/core/components/layouts/AppAside.vue";

</script>

<style scoped lang="scss">

</style>
