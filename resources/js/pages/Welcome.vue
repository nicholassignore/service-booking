
<script setup lang="ts">
    import Header from '../components/Header.vue'
</script>

<template>
    <Header />
    <main class="mx-36 mt-24">
        <div class="flex flex-row w-full items-center">
            <div class="flex flex-col w-1/2">
                <div class="inline px-3 py-2 border-1 rounded-full">
                    <p class="inline">
                        LOCAL HELP, RIGHT WHEN YOU NEED IT
                    </p>
                </div>
                <h1 class="font-bold text-8xl w-160 mt-8">Life’s easier with <span class="text-primary">good hands.</span></h1>
                <p class="text-foreground text-xl mt-8 ">Cleaning, moving, assembling, delivering, or gardening—we make everyday jobs feel effortless.</p>
                <div class="flex flex-row mt-8">
                    <button class="flex flex-row items-center cursor-pointer bg-primary text-white font-semibold rounded-full px-7 py-5 hover:bg-secondary">
                        Book your help
                        <svg class="pl-2" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m13 6 6 6-6 6" />
                        </svg>
                    </button>
                    <button class="flex flex-row items-center cursor-pointer bg-white text-black  border-none border-2 border-b-gray-400 font-semibold rounded-full ml-8 px-7 py-5 hover:bg-secondary hover:text-white">
                        Get a free quote
                    </button>
                </div>
                <div class="flex flex-row mt-8">
                    <span class="text-lg text-gray-500">✓ Vetted professionals</span>
                    <span class="ml-4 text-lg text-gray-500">◷ Book in 2min</span>

                </div>
            </div>
            <img alt="craftsman" src="../../../public/craftman_image.png" class="hidden xl:flex xl:w-1/3 xl:drop-shadow-xl xl:drop-shadow-gray-500 xl:rounded-3xl xl:ml-32"/>
        </div>
    </main>

</template>
