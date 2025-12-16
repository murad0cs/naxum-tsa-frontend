<template>
  <section class="hero-section">
    <!-- Title -->
    <h1 class="hero-title">
      COLLAGEN IS<br>
      THE FOUNTAIN<br>
      OF YOUTH
    </h1>
    
    <!-- Subtitle -->
    <p class="hero-subtitle">
      WHAT'S YOUR INFLUENCE?
    </p>
    
    <!-- Button -->
    <button 
      @click="$emit('open-contact')"
      class="hero-btn"
    >
      <img 
        src="@/assets/images/ben-profile.png" 
        alt="Ben" 
        class="hero-btn-img"
      />
      Connect with Ben
    </button>
    
    <!-- Feather image -->
    <img 
      src="@/assets/images/feather.png" 
      alt="Decorative feather" 
      class="feather-img"
    />
    
    <!-- Woman image - spans full height, overlaps header -->
    <img 
      src="@/assets/images/hero-woman.png" 
      alt="Beautiful woman with radiant skin" 
      class="woman-img"
    />
  </section>
</template>

<script>
export default {
  name: 'HeroSection',
  emits: ['open-contact']
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;1,300;1,400&display=swap');

.hero-section {
  width: 100%;
  height: 100%;
  background: white;
  overflow: hidden;
  position: relative;
}

/* Title - left side, vertically centered area */
.hero-title {
  position: absolute;
  top: 35%;
  left: 12%;
  transform: translateY(-50%);
  color: #3B82F6;
  font-family: 'Gotham', 'Montserrat', sans-serif;
  font-weight: 400;
  font-size: clamp(28px, 4.5vw, 65px); /* Responsive: min 28px, max 65px */
  line-height: 100%;
  letter-spacing: 0.02em; /* 2% */
  text-transform: uppercase;
  margin: 0;
  z-index: 10;
}

/* Subtitle */
.hero-subtitle {
  position: absolute;
  top: 52%;
  left: 12%;
  color: #6B7280;
  font-family: 'Montserrat', sans-serif;
  font-size: clamp(0.7rem, 1vw, 0.9rem);
  font-weight: 500;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  margin: 0;
  z-index: 10;
}

/* Button - Figma Typography: font-family: Gotham, font-weight: 450/Black, font-size: 22px, line-height: 100%, letter-spacing: 0% */
.hero-btn {
  position: absolute;
  top: 62%;
  left: 12%;
  display: flex;
  align-items: center;
  gap: clamp(0.5rem, 1vw, 0.75rem);
  background: #4a5568;
  color: white;
  padding: clamp(0.3rem, 0.5vw, 0.5rem) clamp(1rem, 1.5vw, 1.5rem) clamp(0.3rem, 0.5vw, 0.5rem) clamp(0.3rem, 0.5vw, 0.5rem);
  border-radius: 9999px;
  font-family: 'Gotham', 'Montserrat', sans-serif;
  font-size: clamp(14px, 1.5vw, 22px); /* Responsive font size */
  font-weight: 900; /* Black weight */
  line-height: 100%;
  letter-spacing: 0;
  transition: background 0.2s;
  border: none;
  cursor: pointer;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  z-index: 10;
}

.hero-btn:hover {
  background: #3d4654;
}

.hero-btn-img {
  width: clamp(32px, 3vw, 44px);
  height: clamp(32px, 3vw, 44px);
  border-radius: 50%;
  object-fit: cover;
  flex-shrink: 0;
}

/* Feather - bottom left */
.feather-img {
  position: absolute;
  width: clamp(300px, 40vw, 550px);
  height: auto;
  bottom: 0;
  left: 0;
  object-fit: contain;
  pointer-events: none;
  z-index: 5;
}

/* Woman - right side, full height, wider */
.woman-img {
  position: absolute;
  top: 80px; /* Gap after header */
  right: 0; /* Flush to right edge of viewport */
  height: calc(100% - 80px); /* Full height minus top gap */
  /*width: 50%; /* Make it wider */
  object-fit: contain; /* Show full image without cropping */
  z-index: 1;
}

/* Responsive - Tablet */
@media (max-width: 1200px) {
  .hero-title {
    left: 8%;
  }
  
  .hero-subtitle {
    left: 8%;
  }
  
  .hero-btn {
    left: 8%;
    font-size: clamp(14px, 1.5vw, 22px);
  }
  
  .woman-img {
    width: 45%;
  }
  
  .feather-img {
    width: clamp(250px, 40vw, 500px);
  }
}

@media (max-width: 768px) {
  .hero-section {
    height: 100vh;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    padding-top: 70px; /* Space for header */
  }
  
  .hero-title {
    position: relative;
    top: auto;
    left: auto;
    transform: none;
    padding: 30px 24px 0;
    font-size: 26px;
    line-height: 1.15;
    text-align: left;
    z-index: 10;
  }
  
  .hero-subtitle {
    position: relative;
    top: auto;
    left: auto;
    padding: 16px 24px 0;
    font-size: 10px;
    letter-spacing: 0.1em;
    z-index: 10;
  }
  
  .hero-btn {
    position: relative;
    top: auto;
    left: auto;
    margin: 24px;
    font-size: 14px;
    padding: 6px 16px 6px 6px;
    gap: 8px;
    z-index: 10;
  }
  
  .hero-btn-img {
    width: 32px;
    height: 32px;
  }
  
  .woman-img {
    position: absolute;
    top: 50px;
    right: -5%;
    width: 50%;
    height: auto;
    max-height: 75%;
    object-fit: contain;
    object-position: top right;
    opacity: 0.35;
    z-index: 0;
  }
  
  .feather-img {
    display: none;
  }
}
</style>
