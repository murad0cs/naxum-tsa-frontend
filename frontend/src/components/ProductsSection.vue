<template>
  <section class="bg-gray-50 w-full h-full overflow-y-auto py-6">
    <div class="max-w-5xl mx-auto px-6 lg:px-12">
      <div class="bg-white border border-gray-200 rounded-lg p-6 lg:p-10">
        
        <!-- Product 1: Collagen Peptide Exfoliating Gel -->
        <div class="grid lg:grid-cols-2 gap-8 items-center mb-12 pb-12 border-b border-gray-100">
          <div>
            <h3 class="text-primary text-xl lg:text-2xl font-medium tracking-wide mb-4">
              COLLAGEN PEPTIDE<br>EXFOLIATING GEL
            </h3>
            <div class="product-sidebar pl-4 space-y-1">
              <p class="text-gray-500 text-sm">Instant results with visible remove of dead cells.</p>
              <p class="text-gray-500 text-sm">Clinically proven to activate the skin repair process.</p>
              <p class="text-gray-500 text-sm">Smooths wrinkles, improves tone & elasticity.</p>
            </div>
          </div>
          <div class="flex justify-center lg:justify-end">
            <img 
              src="@/assets/images/COLLAGEN PEPTIDE.png" 
              alt="Collagen Peptide Exfoliating Gel" 
              class="w-full max-w-xs h-auto object-contain"
            />
          </div>
        </div>

        <!-- Product 2: Bella Collagen Elixir -->
        <div class="grid lg:grid-cols-2 gap-8 items-center mb-12 pb-12 border-b border-gray-100">
          <div class="order-2 lg:order-1 flex justify-center lg:justify-start">
            <img 
              src="@/assets/images/BELLA COLLAGEN.png" 
              alt="Bella Collagen Elixir" 
              class="w-full max-w-[250px] h-auto object-contain"
            />
          </div>
          <div class="order-1 lg:order-2">
            <h3 class="text-primary text-xl lg:text-2xl font-medium tracking-wide mb-1">
              BELLA COLLAGEN<br>ELIXIR
            </h3>
            <p class="text-gray-400 text-sm italic mb-4">Beauty from the Inside Out</p>
            <div class="product-sidebar pl-4 space-y-1">
              <p class="text-gray-500 text-sm">Helps the body product more collagen.</p>
              <p class="text-gray-500 text-sm">Backed by double blind clinical studies.</p>
              <p class="text-gray-500 text-sm">Healthier skin, hair, nails, joints & more.</p>
            </div>
          </div>
        </div>

        <!-- Product 3: Hydrating Lip Plumping Oil -->
        <div class="grid lg:grid-cols-2 gap-8 items-center">
          <div>
            <h3 class="text-primary text-xl lg:text-2xl font-medium tracking-wide mb-4">
              HYDRATING LIP<br>PLUMPING OIL
            </h3>
            <div class="product-sidebar pl-4 space-y-1">
              <p class="text-gray-500 text-sm">Ultimate softness, hydration, & comfort.</p>
              <p class="text-gray-500 text-sm">A smooth and naturally-plump look.</p>
              <p class="text-gray-500 text-sm">Shine of a gloss with the benefits of a balm.</p>
            </div>
          </div>
          <div class="flex justify-center lg:justify-end">
            <img 
              src="@/assets/images/HYDRATING LIP.png" 
              alt="Hydrating Lip Plumping Oil" 
              class="w-full max-w-xs h-auto object-contain"
            />
          </div>
        </div>

      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'ProductsSection'
}
</script>

<style scoped>
.product-sidebar {
  border-left: 2px solid #788995BF;
}
</style>
