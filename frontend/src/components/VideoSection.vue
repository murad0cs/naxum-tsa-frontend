<template>
  <section class="video-section">
    <!-- Background section with decorative images -->
    <div class="background-container">
      <img 
        src="@/assets/images/hero-woman.png" 
        alt="Woman" 
        class="woman-bg"
      />
      
      <img 
        src="@/assets/images/feather.png" 
        alt="Feather" 
        class="feather-bg"
      />
      
      <div class="dark-overlay"></div>
    </div>
    
    <!-- Hero content displayed when registration form is closed -->
    <Transition name="fade">
      <div v-if="!showForm" class="hero-content">
        <h1 class="hero-title">
          COLLAGEN IS<br>
          THE FOUNTAIN<br>
          OF YOUTH
        </h1>
        <p class="hero-subtitle">WHAT'S YOUR INFLUENCE?</p>
        <button 
          @click="navigateToShop"
          class="shop-btn"
        >
          SHOP PRODUCTS
        </button>
      </div>
    </Transition>
    
    <!-- Registration form popup -->
    <div class="popup-container">
      <Transition name="popup">
        <div 
          v-if="showForm" 
          class="popup-card"
        >
          <div class="popup-image">
            <img 
              src="@/assets/images/person_image.png" 
              alt="Person" 
              class="w-full h-full object-cover"
            />
          </div>
          
          <!-- Registration form fields -->
          <div class="popup-form">
            <button 
              @click="closeForm"
              class="close-btn"
              type="button"
            >
              &times;
            </button>
            
            <h3 class="form-title">REGISTER TO LEARN</h3>
            <h4 class="form-title mb-5">MORE</h4>
            
            <form @submit.prevent="handleSubmit" class="space-y-4">
              <div>
                <input 
                  v-model="form.firstName"
                  type="text" 
                  placeholder="First Name"
                  class="form-input"
                  :class="{ 'border-red-500': formErrors.firstName }"
                />
                <p v-if="formErrors.firstName" class="error-text">{{ formErrors.firstName }}</p>
              </div>
              <div>
                <input 
                  v-model="form.lastName"
                  type="text" 
                  placeholder="Last Name"
                  class="form-input"
                  :class="{ 'border-red-500': formErrors.lastName }"
                />
                <p v-if="formErrors.lastName" class="error-text">{{ formErrors.lastName }}</p>
              </div>
              <div>
                <input 
                  v-model="form.phone"
                  type="tel" 
                  placeholder="Best Phone Number"
                  class="form-input"
                />
              </div>
              <div>
                <input 
                  v-model="form.email"
                  type="email" 
                  placeholder="Email"
                  class="form-input"
                  :class="{ 'border-red-500': formErrors.email }"
                />
                <p v-if="formErrors.email" class="error-text">{{ formErrors.email }}</p>
              </div>
              
              <div class="captcha-box">
                <input 
                  v-model="form.notRobot"
                  type="checkbox" 
                  id="notRobot"
                  class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-primary"
                />
                <label for="notRobot" class="text-gray-500 text-sm">I'm not a robot</label>
                <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA" class="w-10 h-10 ml-auto" />
              </div>
              
              <button 
                type="submit"
                :disabled="isSubmitting"
                class="submit-btn"
              >
                {{ isSubmitting ? 'Registering...' : 'Register Now' }}
              </button>
            </form>
            
            <p v-if="submitMessage" :class="submitSuccess ? 'text-green-600' : 'text-red-600'" class="text-sm mt-3 text-center">
              {{ submitMessage }}
            </p>
          </div>
        </div>
      </Transition>
    </div>
  </section>
</template>

<script>
import { ref, reactive, defineExpose } from 'vue'

export default {
  name: 'VideoSection',
  setup(props, { emit, expose }) {
    const isSubmitting = ref(false)
    const submitMessage = ref('')
    const submitSuccess = ref(false)
    const showForm = ref(false) // Start with form closed
    
    const form = reactive({
      firstName: '',
      lastName: '',
      phone: '',
      email: '',
      notRobot: false
    })
    
    const formErrors = reactive({
      firstName: '',
      lastName: '',
      email: ''
    })
    
    const openForm = () => {
      showForm.value = true
      submitMessage.value = ''
      formErrors.firstName = ''
      formErrors.lastName = ''
      formErrors.email = ''
    }
    
    const closeForm = () => {
      showForm.value = false
    }
    
    const navigateToShop = () => {
      // Scroll to shop/products section
      const scrollContainer = document.querySelector('.scroll-container')
      if (scrollContainer) {
        const sections = scrollContainer.querySelectorAll('.page-section')
        const productsSection = sections[2] // Products is the 3rd section (index 2)
        if (productsSection) {
          productsSection.scrollIntoView({ behavior: 'smooth' })
        }
      }
    }
    
    const validateForm = () => {
      let isValid = true
      
      if (!form.firstName.trim()) {
        formErrors.firstName = 'First name is required'
        isValid = false
      } else {
        formErrors.firstName = ''
      }
      
      if (!form.lastName.trim()) {
        formErrors.lastName = 'Last name is required'
        isValid = false
      } else {
        formErrors.lastName = ''
      }
      
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      if (!form.email.trim()) {
        formErrors.email = 'Email is required'
        isValid = false
      } else if (!emailRegex.test(form.email)) {
        formErrors.email = 'Please enter a valid email'
        isValid = false
      } else {
        formErrors.email = ''
      }
      
      return isValid
    }
    
    const handleSubmit = async () => {
      submitMessage.value = ''
      
      if (!validateForm()) {
        return
      }
      
      if (!form.notRobot) {
        submitMessage.value = 'Please verify you are not a robot'
        submitSuccess.value = false
        return
      }
      
      isSubmitting.value = true
      
      try {
        const response = await fetch('http://localhost:8080/contact.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            first_name: form.firstName,
            last_name: form.lastName,
            phone: form.phone,
            email: form.email,
            message: 'Registration from video section'
          })
        })
        
        const data = await response.json()
        
        if (response.ok) {
          // Check if this is a duplicate registration
          if (data.is_duplicate) {
            submitMessage.value = data.message || 'You are already registered!'
            submitSuccess.value = true
          } else {
            submitMessage.value = 'Registration successful!'
            submitSuccess.value = true
          }
          
          form.firstName = ''
          form.lastName = ''
          form.phone = ''
          form.email = ''
          form.notRobot = false
          
          // Close form after success (or duplicate notification)
          setTimeout(() => {
            closeForm()
          }, 3000) // Slightly longer for duplicate message
        } else {
          submitMessage.value = data.message || 'Registration failed'
          submitSuccess.value = false
        }
      } catch (error) {
        submitMessage.value = 'An error occurred. Please try again.'
        submitSuccess.value = false
      } finally {
        isSubmitting.value = false
      }
    }
    
    // Expose openForm method to parent
    expose({ openForm })

    return {
      form,
      formErrors,
      isSubmitting,
      submitMessage,
      submitSuccess,
      showForm,
      openForm,
      closeForm,
      navigateToShop,
      handleSubmit
    }
  }
}
</script>

<style scoped>
.video-section {
  flex: 1;
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Background - Dark like popup state */
.background-container {
  position: absolute;
  inset: 0;
  background: #e8e8e8;
}

.woman-bg {
  position: absolute;
  top: 0;
  right: 0;
  height: 100%;
  width: auto;
  max-width: 55%;
  object-fit: cover;
  object-position: top center;
  opacity: 0.4;
}

.feather-bg {
  position: absolute;
  bottom: -10%;
  left: -5%;
  width: 35%;
  height: auto;
  object-fit: contain;
  opacity: 0.3;
  mix-blend-mode: multiply; /* Removes white background */
}

.dark-overlay {
  position: absolute;
  inset: 0;
  background: rgba(55, 55, 55, 0.75); /* Dark overlay like popup */
}

/* Hero content when popup is closed - Same styling as homepage */
.hero-content {
  position: absolute;
  top: 40%; /* Moved slightly lower */
  left: 12%;
  transform: translateY(-50%);
  z-index: 10;
  text-align: left;
  max-width: 700px;
}

.hero-title {
  font-family: 'Gotham', 'Montserrat', sans-serif;
  font-size: clamp(28px, 4.5vw, 65px);
  font-weight: 400;
  color: #4a4a4a; /* Dark grey visible on dark background */
  line-height: 100%;
  letter-spacing: 0.02em;
  text-transform: uppercase;
  margin-bottom: 1.5rem;
}

.hero-subtitle {
  font-family: 'Montserrat', sans-serif;
  font-size: clamp(0.7rem, 1vw, 0.9rem);
  font-weight: 500;
  color: #666666; /* Grey visible on dark background */
  letter-spacing: 0.15em;
  text-transform: uppercase;
  margin-bottom: 2rem;
}

.shop-btn {
  background: #4a5568; /* Same as Connect with Ben */
  color: white;
  padding: 1.25rem 4rem;
  border-radius: 8px;
  font-family: 'Gotham', 'Montserrat', sans-serif;
  font-size: clamp(0.875rem, 1.2vw, 1rem);
  font-weight: 600;
  letter-spacing: 0.05em;
  transition: all 0.3s ease;
  border: none;
  cursor: pointer;
}

.shop-btn:hover {
  background: #3d4654; /* Slightly darker on hover */
  transform: translateY(-2px);
}

/* Popup container */
.popup-container {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  z-index: 20;
  pointer-events: none;
}

.popup-card {
  display: flex;
  align-items: stretch;
  max-width: 42rem;
  width: 100%;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  border-radius: 0.5rem;
  overflow: hidden;
  pointer-events: auto;
}

.popup-image {
  display: none;
  width: 45%;
}

@media (min-width: 768px) {
  .popup-image {
    display: block;
  }
}

.popup-form {
  background: white;
  padding: 1.5rem 2rem;
  flex: 1;
  position: relative;
}

.close-btn {
  position: absolute;
  top: 1rem;
  right: 1rem;
  color: #9ca3af;
  font-size: 1.5rem;
  line-height: 1;
  width: 2rem;
  height: 2rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  border: none;
  background: transparent;
  cursor: pointer;
  transition: all 0.2s;
}

.close-btn:hover {
  color: #4b5563;
  background: #f3f4f6;
  transform: rotate(90deg);
}

.form-title {
  color: #3B82F6;
  font-size: 0.875rem;
  font-weight: 600;
  letter-spacing: 0.05em;
}

.form-input {
  width: 100%;
  padding: 0.5rem 0;
  border: none;
  border-bottom: 1px solid #d1d5db;
  font-size: 0.875rem;
  background: transparent;
  transition: border-color 0.2s;
}

.form-input:focus {
  outline: none;
  border-bottom-color: #3B82F6;
}

.form-input::placeholder {
  color: #9ca3af;
}

.error-text {
  margin-top: 0.25rem;
  font-size: 0.75rem;
  color: #ef4444;
}

.captcha-box {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  border: 1px solid #e5e7eb;
  border-radius: 0.25rem;
  margin-top: 1rem;
}

.submit-btn {
  width: 100%;
  background: #3B82F6;
  color: white;
  padding: 0.75rem;
  border-radius: 0.25rem;
  font-size: 0.875rem;
  font-weight: 500;
  border: none;
  cursor: pointer;
  transition: all 0.3s;
  margin-top: 0.5rem;
}

.submit-btn:hover {
  background: #2563eb;
}

.submit-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* Popup transition */
.popup-enter-active {
  transition: all 0.3s ease-out;
}

.popup-leave-active {
  transition: all 0.2s ease-in;
}

.popup-enter-from {
  opacity: 0;
  transform: scale(0.95) translateY(20px);
}

.popup-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(-10px);
}

/* Fade transition */
.fade-enter-active {
  transition: all 0.3s ease-out;
}

.fade-leave-active {
  transition: all 0.2s ease-in;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Responsive */
@media (max-width: 768px) {
  .hero-content {
    margin-left: 0;
    text-align: center;
    padding: 1.5rem;
  }
  
  .shop-btn {
    padding: 1rem 2.5rem;
  }
  
  .popup-form {
    padding: 1.5rem;
  }
}
</style>
