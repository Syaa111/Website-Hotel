<template>
  <div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-white">
    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-xl shadow-lg sticky top-0 z-50 transition-all duration-300" :class="{ 'shadow-xl': scrolled }">
      <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
          <NuxtLink to="/tamu" class="flex items-center gap-3 group">
            <div class="w-10 h-10 bg-gradient-to-br from-rose-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-rose-500/50 transition-all duration-300 group-hover:scale-105">
              <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
            <span class="text-2xl font-bold bg-gradient-to-r from-rose-600 to-pink-800 bg-clip-text text-transparent">Rosé Haven Hotel</span>
          </NuxtLink>
          
          <nav class="hidden md:flex space-x-8">
            <NuxtLink to="/tamu" class="text-rose-700 hover:text-rose-600 font-medium transition-all duration-300 relative group">
              Beranda
              <span class="absolute bottom-0 left-0 w-full h-0.5 bg-rose-600"></span>
            </NuxtLink>
            <NuxtLink to="/tamu/kamar" class="text-gray-700 hover:text-rose-600 font-medium transition-all duration-300 relative group">
              Kamar
              <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-rose-600 transition-all duration-300 group-hover:w-full"></span>
            </NuxtLink>
            <NuxtLink to="/tamu/pesananku" class="text-gray-700 hover:text-rose-600 font-medium transition-all duration-300 relative group">
              Pesananku
              <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-rose-600 transition-all duration-300 group-hover:w-full"></span>
            </NuxtLink>
            <NuxtLink to="/tamu/cek-pesanan" class="text-gray-700 hover:text-rose-600 font-medium transition-all duration-300 relative group">
              Cek Pesanan
              <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-rose-600 transition-all duration-300 group-hover:w-full"></span>
            </NuxtLink>
          </nav>
          
          <div class="relative">
            <button @click="showDropdown = !showDropdown" class="flex items-center gap-3 bg-gradient-to-r from-rose-50 to-pink-100 hover:from-rose-100 hover:to-pink-200 px-4 py-2.5 rounded-xl transition-all duration-300 shadow-sm hover:shadow-md border border-rose-200">
              <img :src="getFotoUrl(user.foto_profil)" class="h-9 w-9 rounded-full object-cover border-2 border-white shadow-sm" />
              <span class="text-sm font-semibold text-rose-800">{{ user.name }}</span>
              <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            
            <div v-if="showDropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-rose-100 z-50 overflow-hidden animate-fade-in">
              <NuxtLink to="/tamu/profile" class="block px-4 py-3 text-sm text-gray-700 hover:bg-rose-50 hover:text-rose-600 transition-all duration-200" @click="showDropdown = false">
                <div class="flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  Profil Saya
                </div>
              </NuxtLink>
              <button @click="logout" class="block w-full text-left px-4 py-3 text-sm text-rose-600 hover:bg-rose-50 transition-all duration-200">
                <div class="flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                  </svg>
                  Logout
                </div>
              </button>
            </div>
          </div>
        </div>
      </div>
    </header>
    
    <!-- Main Content -->
    <main>
      <!-- Hero Section -->
      <section class="relative bg-gradient-to-br from-rose-700 via-rose-700 to-pink-800 text-white py-32 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
          <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-32 h-32 bg-rose-400/20 rounded-full blur-2xl animate-pulse delay-1000"></div>
        
        <div class="container mx-auto px-4 relative z-10">
          <div class="max-w-3xl">
            <div class="inline-block mb-6 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold border border-white/30">
              🌹 Pengalaman Menginap Terbaik
            </div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
              Selamat Datang di <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-rose-200">Rosé Haven Hotel</span>
            </h1>
            <p class="text-xl mb-10 text-rose-100 leading-relaxed">
              Pengalaman menginap yang tak terlupakan dengan kenyamanan, kemewahan, dan pelayanan terbaik di jantung kota
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
              <NuxtLink to="/tamu/kamar" class="bg-white text-rose-600 px-8 py-4 rounded-xl font-bold hover:bg-rose-50 transition-all duration-300 shadow-xl hover:shadow-2xl hover:scale-105 text-center">
                🌸 Pesan Kamar Sekarang
              </NuxtLink>
              <a href="#tentang" class="border-2 border-white/50 backdrop-blur-sm text-white px-8 py-4 rounded-xl font-bold hover:bg-white hover:text-rose-600 transition-all duration-300 text-center">
                Pelajari Lebih
              </a>
            </div>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-rose-50 to-transparent"></div>
      </section>

      <!-- Tentang Hotel -->
      <section id="tentang" class="py-20 bg-white">
        <div class="container mx-auto px-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <!-- Text Content - Left Side -->
            <div>
              <div class="inline-block mb-4 px-4 py-2 bg-rose-100 text-rose-700 rounded-full text-sm font-semibold">
                Tentang Kami
              </div>
              <h2 class="text-4xl font-bold text-rose-800 mb-6 leading-tight">Tentang Rosé Haven Hotel</h2>
              <p class="text-gray-600 mb-4 leading-relaxed text-lg">
                Rosé Haven Hotel adalah hotel berbintang yang menawarkan pengalaman menginap istimewa dengan kombinasi sempurna antara kenyamanan modern dan keramahan tradisional Indonesia.
              </p>
              <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                Terletak di lokasi strategis, hotel kami dilengkapi dengan fasilitas lengkap dan pelayanan profesional untuk memastikan setiap momen menginap Anda menjadi pengalaman yang berkesan.
              </p>
              <div class="grid grid-cols-3 gap-6">
                <div class="text-center p-4 bg-gradient-to-br from-rose-50 to-pink-100 rounded-2xl hover:shadow-lg transition-all duration-300 hover:scale-105">
                  <div class="text-3xl font-bold text-rose-600 mb-2">50+</div>
                  <div class="text-sm text-gray-600 font-medium">Kamar Mewah</div>
                </div>
                <div class="text-center p-4 bg-gradient-to-br from-rose-50 to-pink-100 rounded-2xl hover:shadow-lg transition-all duration-300 hover:scale-105">
                  <div class="text-3xl font-bold text-rose-600 mb-2">15+</div>
                  <div class="text-sm text-gray-600 font-medium">Tahun Pengalaman</div>
                </div>
                <div class="text-center p-4 bg-gradient-to-br from-rose-50 to-pink-100 rounded-2xl hover:shadow-lg transition-all duration-300 hover:scale-105">
                  <div class="text-3xl font-bold text-rose-600 mb-2">10k+</div>
                  <div class="text-sm text-gray-600 font-medium">Tamu Puas</div>
                </div>
              </div>
            </div>
            
            <!-- Images - Right Side -->
            <div class="grid grid-cols-2 gap-4">
              <div class="space-y-4">
                <div class="overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500">
                  <img src="/hotel.jpg" alt="Hotel Interior" class="h-48 w-full object-cover hover:scale-110 transition duration-500" />
                </div>
                <div class="overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500">
                  <img src="/hotel2.jpg" alt="Hotel Room" class="h-64 w-full object-cover hover:scale-110 transition duration-500" />
                </div>
              </div>
              <div class="space-y-4 pt-8">
                <div class="overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500">
                  <img src="/hotel3.jpg" alt="Hotel Facility" class="h-56 w-full object-cover hover:scale-110 transition duration-500" />
                </div>
                <div class="overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500">
                  <img src="/hotel4.jpg" alt="Hotel Lobby" class="h-52 w-full object-cover hover:scale-110 transition duration-500" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Fasilitas -->
      <section class="py-20 bg-gradient-to-br from-rose-50 via-pink-50 to-white">
        <div class="container mx-auto px-4">
          <div class="text-center mb-16">
            <div class="inline-block mb-4 px-4 py-2 bg-rose-100 text-rose-700 rounded-full text-sm font-semibold">
              ✨ Fasilitas Premium
            </div>
            <h2 class="text-4xl font-bold text-rose-800 mb-4">Fasilitas Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
              Nikmati berbagai fasilitas premium untuk kenyamanan dan kepuasan Anda selama menginap
            </p>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="facility in facilities" :key="facility.name" class="bg-white rounded-2xl p-8 text-center hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-rose-100 group">
              <div class="w-20 h-20 bg-gradient-to-br from-rose-100 to-pink-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:shadow-lg transition-all duration-300">
                <svg class="h-10 w-10 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path :d="facility.icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                </svg>
              </div>
              <h3 class="font-bold text-rose-800 mb-3 text-xl">{{ facility.name }}</h3>
              <p class="text-gray-600">{{ facility.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Tipe Kamar -->
      <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
          <div class="text-center mb-16">
            <div class="inline-block mb-4 px-4 py-2 bg-rose-100 text-rose-700 rounded-full text-sm font-semibold">
              🏨 Pilihan Kamar
            </div>
            <h2 class="text-4xl font-bold text-rose-800 mb-4">Kamar Terpopuler</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
              Kamar favorit yang paling sering dipesan
            </p>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div v-for="room in roomTypes" :key="room.name" class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-rose-100 group">
              
              <!-- Image Section -->
              <div class="h-56 overflow-hidden relative">
                <img :src="room.image" :alt="room.name" class="h-full w-full object-cover group-hover:scale-110 transition duration-700" />
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-rose-600 shadow-lg">
                  🌟 Populer
                </div>
              </div>

              <div class="p-6">
                <h3 class="text-2xl font-bold text-rose-800 mb-3">{{ room.name }}</h3>
                <p class="text-gray-600 text-sm mb-6 leading-relaxed">{{ room.description }}</p>
                <div class="flex items-center gap-6 mb-6 text-sm text-gray-600 bg-rose-50 p-4 rounded-xl">
                  <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="font-medium">{{ room.capacity }} Orang</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 4l-5-5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                    </svg>
                    <span class="font-medium">{{ room.size }} m²</span>
                  </div>
                </div>
                <NuxtLink to="/tamu/kamar" class="block w-full text-center bg-gradient-to-r from-rose-600 to-pink-600 text-white py-3 rounded-xl font-semibold hover:from-rose-700 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                  🌸 Lihat Detail
                </NuxtLink>
              </div>
            </div>
          </div>
          
          <div class="text-center mt-12">
            <NuxtLink to="/tamu/kamar" class="inline-flex items-center gap-2 text-rose-600 font-bold text-lg hover:text-rose-700 transition-all duration-300 group">
              Lihat Semua Kamar
              <svg class="h-5 w-5 group-hover:translate-x-2 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </NuxtLink>
          </div>
        </div>
      </section>

      <!-- Kenapa Memilih Kami -->
      <section class="py-20 bg-gradient-to-br from-rose-50 via-pink-50 to-white">
        <div class="container mx-auto px-4">
          <div class="text-center mb-16">
            <div class="inline-block mb-4 px-4 py-2 bg-rose-100 text-rose-700 rounded-full text-sm font-semibold">
              ✨ Keunggulan Kami
            </div>
            <h2 class="text-4xl font-bold text-rose-800 mb-4">Mengapa Memilih Kami?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
              Alasan mengapa Rosé Haven Hotel menjadi pilihan utama para tamu
            </p>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div v-for="reason in reasons" :key="reason.title" class="text-center p-8 bg-white rounded-2xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-rose-100 group">
              <div class="w-16 h-16 bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:shadow-lg transition-all duration-300">
                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path :d="reason.icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                </svg>
              </div>
              <h3 class="font-bold mb-3 text-xl text-rose-800">{{ reason.title }}</h3>
              <p class="text-gray-600 text-sm leading-relaxed">{{ reason.description }}</p>
            </div>
          </div>
        </div>
      </section>
    </main>
    
    <!-- Footer -->
    <footer class="bg-rose-900 text-white py-16">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
          <div>
            <div class="flex items-center gap-3 mb-6">
              <div class="w-12 h-12 bg-gradient-to-br from-rose-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
              <span class="text-2xl font-bold">Rosé Haven Hotel</span>
            </div>
            <p class="text-rose-300 leading-relaxed">
              Hotel berbintang dengan pelayanan terbaik untuk pengalaman menginap yang tak terlupakan.
            </p>
          </div>
          
          <div>
            <h3 class="font-bold mb-6 text-xl">📞 Kontak Kami</h3>
            <ul class="space-y-4 text-rose-300">
              <li class="flex items-start gap-3">
                <svg class="h-5 w-5 mt-1 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Jl. Kedung Sumur No. 123, Kota</span>
              </li>
              <li class="flex items-center gap-3">
                <svg class="h-5 w-5 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                info@rosehavenhotel.com
              </li>
              <li class="flex items-center gap-3">
                <svg class="h-5 w-5 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                (+62) 821-0668-551
              </li>
            </ul>
          </div>
          
          <div>
            <h3 class="font-bold mb-6 text-xl">⏰ Jam Operasional</h3>
            <ul class="space-y-3 text-rose-300">
              <li class="flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                Resepsionis: 24 Jam
              </li>
              <li>Check-in: 13:00 WIB</li>
              <li>Check-out: 12:00 WIB</li>
              <li>Restoran: 06:00 - 22:00 WIB</li>
            </ul>
          </div>
        </div>
        
        <div class="border-t border-rose-800 pt-8 text-center text-rose-400">
          <p>&copy; 2025 Rosé Haven Hotel. All rights reserved. 🌹</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const showDropdown = ref(false)
const scrolled = ref(false)

// Track scroll for header shadow
if (process.client) {
  window.addEventListener('scroll', () => {
    scrolled.value = window.scrollY > 50
  })
}

// Inisialisasi dengan nilai default
const user = ref({
  name: 'Tamu',
  foto_profil: '/default-avatar.png'
})

// ✅ Helper URL foto dengan cache-buster
const getFotoUrl = (foto) => {
  if (!foto || foto === '' || foto === 'logo.jpg' || foto === null || foto === '/default-avatar.png') {
    const name = sessionStorage.getItem('user_name') || 'Tamu'
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=db2777&color=fff&size=128&_r=${Date.now()}`
  }
  
  if (foto.startsWith('http://') || foto.startsWith('https://') || foto.startsWith('data:')) {
    const separator = foto.includes('?') ? '&' : '?'
    return `${foto}${separator}_r=${Date.now()}`
  }
  
  return `http://localhost:8000/storage/${foto}?_r=${Date.now()}`
}

// Akses sessionStorage hanya di client side
onMounted(() => {
  if (process.client) {
    const storedName = sessionStorage.getItem('user_name')
    const storedFoto = sessionStorage.getItem('user_foto')
    
    user.value.name = storedName || 'Tamu'
    
    // Jika ada foto dari sessionStorage, gunakan itu, jika tidak pakai avatar default
    if (storedFoto && storedFoto !== '') {
      user.value.foto_profil = storedFoto
    } else {
      user.value.foto_profil = ''
    }
  }
})

// Data Fasilitas
const facilities = ref([
  {
    name: 'WiFi Gratis',
    description: 'Akses internet cepat di seluruh area hotel',
    icon: 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0'
  },
  {
    name: 'Kolam Renang',
    description: 'Kolam renang outdoor dengan pemandangan indah',
    icon: 'M13 10V3L4 14h7v7l9-11h-7z'
  },
  {
    name: 'Restoran',
    description: 'Menu lokal dan internasional tersedia',
    icon: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'
  },
  {
    name: 'Fitness Center',
    description: 'Peralatan olahraga modern dan lengkap',
    icon: 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'
  },
  {
    name: 'Parkir Gratis',
    description: 'Area parkir luas dan aman',
    icon: 'M5 10a2 2 0 012-2h10a2 2 0 012 2v7a2 2 0 01-2 2H7a2 2 0 01-2-2v-7zm4-6a2 2 0 114 0'
  },
  {
    name: 'Room Service',
    description: 'Layanan kamar 24 jam',
    icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
  }
])

// Data Tipe Kamar
const roomTypes = ref([
  {
    id: 1,
    name: 'Standard Room',
    description: 'Kamar nyaman dengan fasilitas lengkap untuk perjalanan bisnis atau liburan',
    capacity: 2,
    size: 25,
    image: '/standard.jpg'
  },
  {
    id: 2,
    name: 'Deluxe Room',
    description: 'Kamar lebih luas dengan pemandangan kota dan fasilitas premium',
    capacity: 2,
    size: 35,
    image: '/deluxe.jpg'
  },
  {
    id: 3,
    name: 'Suite Room',
    description: 'Kamar suite mewah dengan ruang terpisah dan fasilitas eksklusif',
    capacity: 4,
    size: 50,
    image: '/suite.jpg'
  }
])

// Alasan Memilih
const reasons = ref([
  {
    title: 'Lokasi Strategis',
    description: 'Berada di pusat kota dengan akses mudah ke berbagai destinasi',
    icon: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'
  },
  {
    title: 'Harga Terbaik',
    description: 'Harga kompetitif dengan kualitas pelayanan terbaik',
    icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
  },
  {
    title: 'Pelayanan 24/7',
    description: 'Staf kami siap melayani Anda kapan saja',
    icon: 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z'
  },
  {
    title: 'Fasilitas Lengkap',
    description: 'Nikmati berbagai fasilitas premium untuk kenyamanan Anda',
    icon: 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'
  }
])

const logout = () => {
  if (confirm('🌹 Apakah Anda yakin ingin logout?')) {
    if (process.client) {
      sessionStorage.clear()
    }
    router.push('/')
  }
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

* {
  font-family: 'Poppins', sans-serif;
}

@keyframes fade-in {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fade-in 0.2s ease-out;
}

/* Custom scrollbar rose */
::-webkit-scrollbar {
  width: 10px;
  height: 10px;
}

::-webkit-scrollbar-track {
  background: #fce7f3;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #f43f5e, #e11d48);
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(180deg, #e11d48, #be123c);
}
</style>