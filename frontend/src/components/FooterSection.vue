<template>
  <footer class="bg-gray-700 py-4">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full">
      <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <span class="text-gray-300 text-xs">Copyright &copy; {{ currentYear }}</span>
          <span class="text-gray-500">|</span>
          <span class="font-bold text-red-500 text-sm">LOGO</span>
        </div>
        
        <nav class="flex items-center gap-6">
          <a 
            href="#privacy-policy" 
            @click.prevent="handleLinkClick('privacy-policy')"
            class="text-gray-300 hover:text-white text-xs transition-colors"
          >
            Privacy Policy
          </a>
          <a 
            href="#terms-condition" 
            @click.prevent="handleLinkClick('terms-condition')"
            class="text-gray-300 hover:text-white text-xs transition-colors"
          >
            Terms & Condition
          </a>
          <a 
            href="#contact" 
            @click.prevent="$emit('open-contact')"
            class="text-gray-300 hover:text-white text-xs transition-colors"
          >
            Contact Us
          </a>
          <a 
            href="#faqs" 
            @click.prevent="handleLinkClick('faqs')"
            class="text-gray-300 hover:text-white text-xs transition-colors"
          >
            FAQs
          </a>
        </nav>
      </div>
    </div>
  </footer>
</template>

<script>
import { computed } from 'vue'

export default {
  name: 'FooterSection',
  emits: ['open-contact'],
  setup(props, { emit }) {
    const currentYear = computed(() => new Date().getFullYear())
    
    const handleLinkClick = (sectionId) => {
      const element = document.getElementById(sectionId)
      if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' })
      } else {
        // If section doesn't exist yet, open contact modal as fallback
        // This can be updated when Privacy Policy, Terms, and FAQs sections are added
        emit('open-contact')
      }
    }
    
    return { 
      currentYear,
      handleLinkClick
    }
  }
}
</script>
