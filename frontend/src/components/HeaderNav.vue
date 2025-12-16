<template>
  <header class="absolute top-0 left-0 right-0 z-50">
    <div class="header-container flex items-center">
      <!-- Logo positioned on the left side -->
      <div class="logo-text">
        LOGO
      </div>

      <!-- Mobile menu toggle button -->
      <button 
        @click="isMobileMenuOpen = !isMobileMenuOpen"
        class="md:hidden p-2 mobile-menu-btn"
        aria-label="Toggle menu"
      >
        <svg v-if="!isMobileMenuOpen" class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg v-else class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>

      <!-- Social media icons in the top right corner -->
      <div class="social-icons flex items-center">
        <a 
          href="https://www.facebook.com" 
          target="_blank" 
          rel="noopener noreferrer"
          class="social-icon-link"
          aria-label="Facebook"
        >
          <img 
            src="@/assets/images/facebook-icon.png" 
            alt="Facebook" 
            class="social-icon-img"
          />
        </a>
        <a 
          href="https://www.linkedin.com" 
          target="_blank" 
          rel="noopener noreferrer"
          class="social-icon-link"
          aria-label="LinkedIn"
        >
          <img 
            src="@/assets/images/linkendIn-icon.png" 
            alt="LinkedIn" 
            class="social-icon-img"
          />
        </a>
        <a 
          href="https://slack.com" 
          target="_blank" 
          rel="noopener noreferrer"
          class="social-icon-link"
          aria-label="Slack"
        >
          <img 
            src="@/assets/images/slack-icon.png" 
            alt="Slack" 
            class="social-icon-img"
          />
        </a>
        <a 
          href="https://www.twitter.com" 
          target="_blank" 
          rel="noopener noreferrer"
          class="social-icon-link"
          aria-label="Twitter"
        >
          <img 
            src="@/assets/images/twitter-icon.png" 
            alt="Twitter" 
            class="social-icon-img"
          />
        </a>
      </div>

      <!-- Main navigation menu, centered on desktop -->
      <nav class="hidden md:flex items-center justify-center flex-1 space-x-6 lg:space-x-8 nav-desktop">
        <a 
          href="#home" 
          @click.prevent="scrollToSection('home')"
          :class="activeSection === 'home' ? 'text-primary font-semibold' : 'text-gray-400 hover:text-primary'"
          class="text-xs tracking-wide cursor-pointer transition-colors"
        >HOME</a>
        <a 
          href="#products" 
          @click.prevent="scrollToSection('products')"
          :class="activeSection === 'products' ? 'text-primary font-semibold' : 'text-gray-400 hover:text-primary'"
          class="text-xs tracking-wide cursor-pointer transition-colors"
        >SHOP</a>
        <a 
          href="#congratulations" 
          @click.prevent="scrollToSection('congratulations')"
          :class="activeSection === 'congratulations' ? 'text-primary font-semibold' : 'text-gray-400 hover:text-primary'"
          class="text-xs tracking-wide cursor-pointer transition-colors"
        >ABOUT US</a>
        <a 
          href="#influencer" 
          @click.prevent="scrollToSection('influencer')"
          :class="activeSection === 'influencer' ? 'text-primary font-semibold' : 'text-gray-400 hover:text-primary'"
          class="text-xs tracking-wide cursor-pointer transition-colors"
        >BE AN INFLUENCER</a>
      </nav>

    </div>

    <!-- Mobile Menu -->
    <Transition name="slide-down">
      <nav v-if="isMobileMenuOpen" class="md:hidden mt-4 pb-4 bg-white/95 rounded-lg mx-2 shadow-lg">
        <div class="flex flex-col space-y-4 p-4">
          <a 
            href="#home" 
            @click.prevent="scrollToSection('home'); isMobileMenuOpen = false"
            :class="activeSection === 'home' ? 'text-primary font-semibold' : 'text-gray-400'"
            class="text-xs tracking-wide"
          >HOME</a>
          <a 
            href="#products" 
            @click.prevent="scrollToSection('products'); isMobileMenuOpen = false"
            :class="activeSection === 'products' ? 'text-primary font-semibold' : 'text-gray-400'"
            class="text-xs tracking-wide"
          >SHOP</a>
          <a 
            href="#congratulations" 
            @click.prevent="scrollToSection('congratulations'); isMobileMenuOpen = false"
            :class="activeSection === 'congratulations' ? 'text-primary font-semibold' : 'text-gray-400'"
            class="text-xs tracking-wide"
          >ABOUT US</a>
          <a 
            href="#influencer" 
            @click.prevent="scrollToSection('influencer'); isMobileMenuOpen = false"
            :class="activeSection === 'influencer' ? 'text-primary font-semibold' : 'text-gray-400'"
            class="text-xs tracking-wide"
          >BE AN INFLUENCER</a>
        </div>
      </nav>
    </Transition>
  </header>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue'

export default {
  name: 'HeaderNav',
  setup() {
    const isMobileMenuOpen = ref(false)
    const activeSection = ref('home')
    
    const scrollToSection = (sectionId) => {
      const sectionIndex = {
        'home': 0,
        'congratulations': 1,
        'products': 2,
        'influencer': 3,
        'contact': 4
      }
      
      const scrollContainer = document.querySelector('.scroll-container')
      if (scrollContainer) {
        const sections = scrollContainer.querySelectorAll('.page-section')
        const targetSection = sections[sectionIndex[sectionId]]
        
        if (targetSection) {
          targetSection.scrollIntoView({ behavior: 'smooth' })
          activeSection.value = sectionId
        }
      }
    }
    
    const handleScroll = () => {
      const scrollContainer = document.querySelector('.scroll-container')
      if (scrollContainer) {
        const sections = scrollContainer.querySelectorAll('.page-section')
        const scrollTop = scrollContainer.scrollTop
        const windowHeight = window.innerHeight
        
        sections.forEach((section, index) => {
          const sectionTop = section.offsetTop
          if (scrollTop >= sectionTop - windowHeight / 2) {
            const sectionNames = ['home', 'congratulations', 'products', 'influencer', 'contact']
            activeSection.value = sectionNames[index] || 'home'
          }
        })
      }
    }
    
    onMounted(() => {
      const scrollContainer = document.querySelector('.scroll-container')
      if (scrollContainer) {
        scrollContainer.addEventListener('scroll', handleScroll)
      }
    })
    
    onUnmounted(() => {
      const scrollContainer = document.querySelector('.scroll-container')
      if (scrollContainer) {
        scrollContainer.removeEventListener('scroll', handleScroll)
      }
    })
    
    return { 
      isMobileMenuOpen,
      activeSection,
      scrollToSection
    }
  }
}
</script>

<style scoped>
/* Header container - Desktop */
.header-container {
  padding-top: 20px;
  padding-left: 62px;
  padding-right: 48px;
}

/* Logo */
.logo-text {
  display: flex;
  align-items: center;
  font-weight: bold;
  font-size: 1.5rem;
  letter-spacing: 0.1em;
  color: #1a1a1a;
}

/* Social icons */
.social-icon-link {
  width: clamp(20px, 1.7vw, 27px); /* Responsive: min 20px, max 27px */
  height: clamp(20px, 1.7vw, 27px); /* Responsive: min 20px, max 27px */
  background: transparent;
  border-radius: 99px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  transition: opacity 0.2s;
  overflow: hidden;
  opacity: 1;
  margin-top: 6px; /* top: 6px */
}

.social-icon-link:hover {
  opacity: 0.8;
}

.social-icon-img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  padding: 0;
}

/* Mobile menu button */
.mobile-menu-btn {
  order: -1;
  margin-right: auto;
}

/* Social icons container positioning */
.social-icons {
  margin-left: auto;
  gap: clamp(6px, 0.8vw, 10px); /* Reduced spacing, responsive */
}

/* Desktop navigation positioning */
.nav-desktop {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
}

.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.3s ease;
}
.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

/* Mobile responsive */
@media (max-width: 767px) {
  .header-container {
    padding-top: 16px;
    padding-left: 16px;
    padding-right: 16px;
    flex-wrap: nowrap;
    justify-content: space-between;
    align-items: center;
  }
  
  .logo-text {
    font-size: 1.1rem;
    order: 0;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
  }
  
  .mobile-menu-btn {
    order: -1;
    margin-right: 0;
    flex-shrink: 0;
  }
  
  .social-icons {
    order: 1;
    margin-left: auto;
    flex-shrink: 0;
  }
  
  .social-icon-link {
    width: clamp(18px, 4vw, 24px); /* Responsive for mobile */
    height: clamp(18px, 4vw, 24px); /* Responsive for mobile */
    margin-top: 4px; /* Slightly less top margin on mobile */
  }
  
  .social-icon-img {
    padding: 0;
  }
  
  .social-icons {
    gap: clamp(4px, 1vw, 8px); /* Smaller gap on mobile */
  }
}
</style>
