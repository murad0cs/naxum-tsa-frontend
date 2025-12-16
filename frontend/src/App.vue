<template>
  <div class="scroll-container">
    <div class="page-section home-section">
      <HeaderNav />
      <HeroSection @open-contact="openContactModal" />
    </div>
    
    <div class="page-section">
      <CongratulationsSection />
    </div>
    
    <div class="page-section">
      <ProductsSection />
    </div>
    
    <div class="page-section">
      <InfluencerSection />
    </div>
    
    <div class="page-section last-page">
      <LearnMoreSection @open-contact="openContactModal" @open-register="openRegisterPopup" />
      <VideoSection ref="videoSectionRef" />
      <FooterSection @open-contact="openContactModal" />
    </div>
    
    <ContactModal 
      :is-open="isContactModalOpen" 
      @close="closeContactModal"
      @submitted="handleFormSubmitted"
    />
    
    <Transition name="slide-up">
      <div 
        v-if="showSuccessToast" 
        class="fixed bottom-8 right-8 bg-green-600 text-white px-6 py-4 rounded-lg shadow-xl z-50 flex items-center gap-3"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span class="font-medium">Form submitted successfully!</span>
      </div>
    </Transition>
  </div>
</template>

<script>
import { ref } from 'vue'
import HeaderNav from './components/HeaderNav.vue'
import HeroSection from './components/HeroSection.vue'
import CongratulationsSection from './components/CongratulationsSection.vue'
import ProductsSection from './components/ProductsSection.vue'
import InfluencerSection from './components/InfluencerSection.vue'
import LearnMoreSection from './components/LearnMoreSection.vue'
import VideoSection from './components/VideoSection.vue'
import FooterSection from './components/FooterSection.vue'
import ContactModal from './components/ContactModal.vue'

export default {
  name: 'App',
  components: {
    HeaderNav,
    HeroSection,
    CongratulationsSection,
    ProductsSection,
    InfluencerSection,
    LearnMoreSection,
    VideoSection,
    FooterSection,
    ContactModal
  },
  setup() {
    const isContactModalOpen = ref(false)
    const showSuccessToast = ref(false)
    const videoSectionRef = ref(null)

    const openContactModal = () => {
      isContactModalOpen.value = true
    }

    const closeContactModal = () => {
      isContactModalOpen.value = false
    }

    const openRegisterPopup = () => {
      if (videoSectionRef.value) {
        videoSectionRef.value.openForm()
      }
    }

    const handleFormSubmitted = () => {
      closeContactModal()
      showSuccessToast.value = true
      setTimeout(() => {
        showSuccessToast.value = false
      }, 4000)
    }

    return {
      isContactModalOpen,
      showSuccessToast,
      videoSectionRef,
      openContactModal,
      closeContactModal,
      openRegisterPopup,
      handleFormSubmitted
    }
  }
}
</script>
