<script setup lang="ts">

</script>

<template>
    <header class="flex flex-row full-width h-25 justify-between items-center py-6 mx-14 xl:mx-36">
        <button class=" flex flex-row items-center cursor-pointer gap-2">
            <svg xmlns="http://w3.org" viewBox="0 0 100 100" width="30" height="30">
              <path d="M50 0 C50 35, 65 50, 100 50 C65 50, 50 65, 50 100 C50 65, 35 50, 0 50 C35 50, 50 35, 50 0 Z" fill="currentColor"/>
            </svg>
            <span class="font-semibold text-xl">goodhands</span>
        </button>
        <div class="hidden xl:flex xl:flex-row xl:gap-12 xl:items-center">
            <a class="cursor-pointer hover:text-primary">Services</a>
            <a class="cursor-pointer hover:text-primary">How it works</a>
            <a class="cursor-pointer hover:text-primary">Reviews</a>
            <a class="cursor-pointer hover:text-primary">About us</a>
        </div>
        <button class="cursor-pointer flex xl:hidden">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div class="hidden xl:flex xl:flex-row xl:gap-12 xl:items-center">
            <a class="cursor-pointer hover:text-primary">Log In</a>
            <button class="cursor-pointer bg-secondary text-secondary-foreground font-semibold rounded-full px-5 py-3 hover:bg-primary">
                Book a Service
            </button>
        </div>
    </header>
</template>
