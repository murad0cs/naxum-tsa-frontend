<template>
  <section class="influencer-section">
    <div class="influencer-container">
      <!-- Header -->
      <div class="influencer-header">
        <h2 class="influencer-title">
          WHAT'S YOUR<br class="md:hidden"> INFLUENCE?
        </h2>
        <p class="influencer-subtitle">
          Is this you? Could this be you?<br>
          Are you ready to be an influencer?
        </p>
      </div>

      <!-- Influencer Cards -->
      <div class="cards-container">
        <!-- Card 1: Grace Perez -->
        <div class="influencer-card">
          <div class="card-image-container">
            <img 
              src="https://images.unsplash.com/photo-1509967419530-da38b4704bc6?w=400&h=600&fit=crop&crop=face" 
              alt="Grace Perez" 
              class="card-image"
            />
          </div>
          <div class="card-footer">
            <div class="avatar">
              <img 
                src="https://images.unsplash.com/photo-1509967419530-da38b4704bc6?w=80&h=80&fit=crop&crop=face" 
                alt="Grace Perez avatar" 
                class="avatar-img"
              />
            </div>
            <div class="card-info">
              <p class="card-name">Grace Perez</p>
              <p class="card-handle">@graceperez</p>
            </div>
          </div>
        </div>

        <!-- Card 2: Bella Marie -->
        <div class="influencer-card">
          <div class="card-image-container">
            <img 
              src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=400&h=600&fit=crop&crop=face" 
              alt="Bella Marie" 
              class="card-image"
            />
          </div>
          <div class="card-footer">
            <div class="avatar avatar-primary">
              <img 
                src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=80&h=80&fit=crop&crop=face" 
                alt="Bella Marie avatar" 
                class="avatar-img"
              />
            </div>
            <div class="card-info">
              <p class="card-name card-name-primary">Bella Marie</p>
              <p class="card-handle">@bellamarie</p>
            </div>
          </div>
        </div>

        <!-- Card 3: Gigi Hadid -->
        <div class="influencer-card">
          <div class="card-image-container">
            <img 
              src="https://images.unsplash.com/photo-1502823403499-6ccfcf4fb453?w=400&h=600&fit=crop&crop=face" 
              alt="Gigi Hadid" 
              class="card-image"
            />
          </div>
          <div class="card-footer">
            <div class="avatar">
              <img 
                src="https://images.unsplash.com/photo-1502823403499-6ccfcf4fb453?w=80&h=80&fit=crop&crop=face" 
                alt="Gigi Hadid avatar" 
                class="avatar-img"
              />
            </div>
            <div class="card-info">
              <p class="card-name card-name-primary">Gigi Hadid</p>
              <p class="card-handle">@gigihadid</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'InfluencerSection'
}
</script>

<style scoped>
.influencer-section {
  background: #f9fafb;
  width: 100%;
  height: 100%;
  overflow-y: auto;
  padding: 2rem 0;
}

.influencer-container {
  max-width: 1300px;
  margin: 0 auto;
  padding: 0 1rem;
}

.influencer-header {
  text-align: center;
  margin-bottom: 2rem;
}

.influencer-title {
  color: #1f2937;
  font-size: clamp(1.25rem, 2.5vw, 1.875rem);
  font-weight: 500;
  letter-spacing: 0.05em;
  font-style: italic;
  margin-bottom: 0.5rem;
}

.influencer-subtitle {
  color: #6b7280;
  font-size: clamp(0.75rem, 1vw, 0.875rem);
}

/* Cards Container */
.cards-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: clamp(1rem, 2vw, 1.5rem);
  max-width: 1250px;
  margin: 0 auto;
  padding: 0 1rem;
}

/* Influencer Card - Figma specs: width: 398px, height: 675px */
.influencer-card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  overflow: hidden;
  width: 100%;
  max-width: 399px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
}

/* Card Image Container - slightly lower height */
.card-image-container {
  width: 100%;
  aspect-ratio: 399 / 520;
  overflow: hidden;
}

.card-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.influencer-card:hover .card-image {
  transform: scale(1.05);
}

/* Card Footer - slightly higher */
.card-footer {
  padding: clamp(0.875rem, 2vw, 1.25rem);
  display: flex;
  align-items: center;
  gap: clamp(0.625rem, 1vw, 0.875rem);
  background: white;
}

/* Avatar */
.avatar {
  width: clamp(40px, 4vw, 48px);
  height: clamp(40px, 4vw, 48px);
  border-radius: 50%;
  overflow: hidden;
  background: #e5e7eb;
  flex-shrink: 0;
}

.avatar-primary {
  background: #3B82F6;
}

.avatar-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Card Info */
.card-info {
  min-width: 0;
}

.card-name {
  color: #1f2937;
  font-size: clamp(0.875rem, 1.1vw, 1rem);
  font-weight: 500;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.card-name-primary {
  color: #3B82F6;
}

.card-handle {
  color: #9ca3af;
  font-size: clamp(0.7rem, 0.9vw, 0.8rem);
}

/* Responsive - Large screens (> 1400px) */
@media (min-width: 1400px) {
  .cards-container {
    gap: 2rem;
  }
}

/* Responsive - Medium-Large (1024px - 1200px) */
@media (max-width: 1200px) {
  .cards-container {
    gap: 1rem;
    padding: 0 1.5rem;
  }
}

/* Responsive - Tablet (768px - 1024px) */
@media (max-width: 1024px) {
  .cards-container {
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
  }
  
  .card-footer {
    padding: 0.75rem;
  }
  
  .avatar {
    width: 36px;
    height: 36px;
  }
  
  .card-name {
    font-size: 0.8rem;
  }
  
  .card-handle {
    font-size: 0.65rem;
  }
}

/* Responsive - Small Tablet / Large Mobile (600px - 768px) */
@media (max-width: 768px) {
  .influencer-section {
    padding: 1.5rem 0;
  }
  
  .influencer-header {
    margin-bottom: 1.5rem;
  }

  .cards-container {
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    padding: 0 1rem;
  }

  .influencer-card {
    max-width: 100%;
  }
  
  .card-footer {
    padding: 0.875rem;
  }
  
  .avatar {
    width: 38px;
    height: 38px;
  }
  
  .card-name {
    font-size: 0.85rem;
  }
  
  .card-handle {
    font-size: 0.7rem;
  }
}

/* Responsive - Mobile (< 600px) */
@media (max-width: 600px) {
  .cards-container {
    grid-template-columns: 1fr;
    gap: 1rem;
    max-width: 350px;
    margin: 0 auto;
  }

  .influencer-card {
    max-width: 100%;
  }
  
  .card-image-container {
    aspect-ratio: 399 / 480;
  }
  
  .card-footer {
    padding: 1rem;
  }
  
  .avatar {
    width: 42px;
    height: 42px;
  }
  
  .card-name {
    font-size: 0.9rem;
  }
  
  .card-handle {
    font-size: 0.75rem;
  }
}

/* Responsive - Small Mobile (< 400px) */
@media (max-width: 400px) {
  .cards-container {
    max-width: 300px;
    padding: 0 0.5rem;
  }
  
  .card-image-container {
    aspect-ratio: 399 / 450;
  }
}
</style>
