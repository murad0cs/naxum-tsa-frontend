<template>
  <Teleport to="body">
    <Transition name="modal">
      <div 
        v-if="isOpen" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
      >
        <!-- Backdrop -->
        <div 
          class="absolute inset-0 bg-black/60 backdrop-blur-sm"
          @click="closeModal"
        ></div>
        
        <!-- Modal content -->
        <div class="modal-content relative bg-white rounded-lg shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto">
          <!-- Close button -->
          <button 
            @click="closeModal"
            class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 transition-all duration-200 z-10 hover:rotate-90"
            aria-label="Close modal"
            type="button"
          >
            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>

          <div class="p-8">
            <h2 class="text-primary text-xl font-medium tracking-wider mb-6 text-center">
              CONNECT WITH BEN
            </h2>
            
            <form @submit.prevent="handleSubmit" class="space-y-4">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <input
                    id="firstName"
                    v-model="form.firstName"
                    type="text"
                    placeholder="First Name *"
                    class="w-full px-4 py-3 border border-gray-300 rounded text-sm focus:outline-none focus:border-primary transition-all duration-200"
                    :class="{ 'border-red-500': errors.firstName }"
                    @blur="validateField('firstName')"
                  />
                  <p v-if="errors.firstName" class="mt-1 text-xs text-red-500">{{ errors.firstName }}</p>
                </div>
                <div>
                  <input
                    id="lastName"
                    v-model="form.lastName"
                    type="text"
                    placeholder="Last Name *"
                    class="w-full px-4 py-3 border border-gray-300 rounded text-sm focus:outline-none focus:border-primary transition-all duration-200"
                    :class="{ 'border-red-500': errors.lastName }"
                    @blur="validateField('lastName')"
                  />
                  <p v-if="errors.lastName" class="mt-1 text-xs text-red-500">{{ errors.lastName }}</p>
                </div>
              </div>

              <div>
                <input
                  id="email"
                  v-model="form.email"
                  type="email"
                  placeholder="Email Address *"
                  class="w-full px-4 py-3 border border-gray-300 rounded text-sm focus:outline-none focus:border-primary transition-all duration-200"
                  :class="{ 'border-red-500': errors.email }"
                  @blur="validateField('email')"
                />
                <p v-if="errors.email" class="mt-1 text-xs text-red-500">{{ errors.email }}</p>
              </div>

              <div>
                <input
                  id="phone"
                  v-model="form.phone"
                  type="tel"
                  placeholder="Phone Number"
                  class="w-full px-4 py-3 border border-gray-300 rounded text-sm focus:outline-none focus:border-primary transition-all duration-200"
                  :class="{ 'border-red-500': errors.phone }"
                  @blur="validateField('phone')"
                />
                <p v-if="errors.phone" class="mt-1 text-xs text-red-500">{{ errors.phone }}</p>
              </div>

              <div>
                <textarea
                  id="message"
                  v-model="form.message"
                  rows="3"
                  placeholder="Message"
                  class="w-full px-4 py-3 border border-gray-300 rounded text-sm focus:outline-none focus:border-primary transition-all duration-200 resize-none"
                ></textarea>
              </div>

              <div v-if="submitError" class="p-3 bg-red-50 border border-red-200 rounded">
                <p class="text-red-600 text-sm">{{ submitError }}</p>
              </div>

              <button
                type="submit"
                :disabled="isSubmitting"
                class="w-full bg-primary hover:bg-blue-700 text-white py-3 rounded text-sm font-medium transition-all duration-300 disabled:opacity-50 flex items-center justify-center gap-2"
              >
                <svg v-if="isSubmitting" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>{{ isSubmitting ? 'Submitting...' : 'Submit' }}</span>
              </button>

              <p class="text-xs text-gray-500 text-center">
                By submitting this form, you agree to our 
                <a href="#" class="text-primary hover:underline">Privacy Policy</a> and 
                <a href="#" class="text-primary hover:underline">Terms of Service</a>.
              </p>
            </form>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script>
import { ref, reactive, watch, onMounted, onUnmounted } from 'vue'

export default {
  name: 'ContactModal',
  props: {
    isOpen: {
      type: Boolean,
      default: false
    }
  },
  emits: ['close', 'submitted'],
  setup(props, { emit }) {
    const isSubmitting = ref(false)
    const submitError = ref('')

    const form = reactive({
      firstName: '',
      lastName: '',
      email: '',
      phone: '',
      message: ''
    })

    const errors = reactive({
      firstName: '',
      lastName: '',
      email: '',
      phone: ''
    })

    const closeModal = () => {
      emit('close')
    }

    // Handle ESC key to close modal
    const handleEscKey = (e) => {
      if (e.key === 'Escape' && props.isOpen) {
        closeModal()
      }
    }

    onMounted(() => {
      document.addEventListener('keydown', handleEscKey)
    })

    onUnmounted(() => {
      document.removeEventListener('keydown', handleEscKey)
    })

    // Reset form when modal opens
    watch(() => props.isOpen, (newVal) => {
      if (newVal) {
        form.firstName = ''
        form.lastName = ''
        form.email = ''
        form.phone = ''
        form.message = ''
        errors.firstName = ''
        errors.lastName = ''
        errors.email = ''
        errors.phone = ''
        submitError.value = ''
        document.body.style.overflow = 'hidden'
      } else {
        document.body.style.overflow = ''
      }
    })

    const validateField = (field) => {
      switch (field) {
        case 'firstName':
          if (!form.firstName.trim()) {
            errors.firstName = 'First name is required'
          } else if (form.firstName.length > 100) {
            errors.firstName = 'First name must be less than 100 characters'
          } else {
            errors.firstName = ''
          }
          break
        
        case 'lastName':
          if (!form.lastName.trim()) {
            errors.lastName = 'Last name is required'
          } else if (form.lastName.length > 100) {
            errors.lastName = 'Last name must be less than 100 characters'
          } else {
            errors.lastName = ''
          }
          break
        
        case 'email':
          const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
          if (!form.email.trim()) {
            errors.email = 'Email is required'
          } else if (!emailRegex.test(form.email)) {
            errors.email = 'Please enter a valid email address'
          } else {
            errors.email = ''
          }
          break
        
        case 'phone':
          if (form.phone && !/^[\d\s\-\+\(\)]{7,20}$/.test(form.phone)) {
            errors.phone = 'Please enter a valid phone number'
          } else {
            errors.phone = ''
          }
          break
      }
    }

    const validateForm = () => {
      validateField('firstName')
      validateField('lastName')
      validateField('email')
      validateField('phone')

      return !errors.firstName && !errors.lastName && !errors.email && !errors.phone
    }

    const handleSubmit = async () => {
      submitError.value = ''

      if (!validateForm()) {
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
            first_name: form.firstName.trim(),
            last_name: form.lastName.trim(),
            email: form.email.trim(),
            phone: form.phone.trim() || null,
            message: form.message.trim() || null
          })
        })

        const data = await response.json()

        if (!response.ok) {
          if (data.errors) {
            Object.keys(data.errors).forEach(key => {
              const camelKey = key.replace(/_([a-z])/g, (g) => g[1].toUpperCase())
              if (errors.hasOwnProperty(camelKey)) {
                errors[camelKey] = data.errors[key]
              }
            })
            throw new Error('Please fix the validation errors')
          }
          throw new Error(data.message || 'Something went wrong')
        }

        // Handle duplicate submissions (successful but already exists)
        if (data.is_duplicate) {
          // Show success message for duplicate (user already submitted recently)
          submitError.value = ''
          // Still emit submitted to show success toast
          emit('submitted')
          return
        }

        emit('submitted')

      } catch (error) {
        submitError.value = error.message || 'Failed to submit form. Please try again.'
      } finally {
        isSubmitting.value = false
      }
    }

    return {
      form,
      errors,
      isSubmitting,
      submitError,
      closeModal,
      validateField,
      handleSubmit
    }
  }
}
</script>

<style scoped>
.modal-enter-active {
  transition: opacity 0.3s ease;
}

.modal-leave-active {
  transition: opacity 0.2s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-active .modal-content {
  animation: modal-in 0.3s ease-out;
}

.modal-leave-active .modal-content {
  animation: modal-out 0.2s ease-in forwards;
}

@keyframes modal-in {
  0% {
    opacity: 0;
    transform: scale(0.95) translateY(-20px);
  }
  100% {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
}

@keyframes modal-out {
  0% {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
  100% {
    opacity: 0;
    transform: scale(0.95) translateY(10px);
  }
}
</style>
