<template>
  <section class="bg-gray-200 py-10 lg:py-14">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <h2 
          @click="$emit('open-register')"
          class="text-gray-800 text-2xl lg:text-3xl font-medium text-center md:text-left leading-tight cursor-pointer hover:text-primary transition-colors"
        >
          WOULD YOU LIKE TO<br>LEARN MORE?
        </h2>
        <button 
          @click="$emit('open-contact')"
          class="bg-gray-700 hover:bg-gray-800 text-white px-8 py-3 rounded-full flex items-center gap-3 text-sm font-medium transition-colors"
        >
          <img 
            src="@/assets/images/ben-profile.png" 
            alt="Ben" 
            class="w-8 h-8 rounded-full object-cover"
          />
          Connect with Ben
        </button>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'LearnMoreSection',
  emits: ['open-contact', 'open-register']
}
</script>
