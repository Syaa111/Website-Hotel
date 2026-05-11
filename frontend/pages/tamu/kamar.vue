<template>
  <div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-white">
    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-xl shadow-lg sticky top-0 z-50 transition-all duration-300">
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
            <NuxtLink to="/tamu" class="text-gray-700 hover:text-rose-600 font-medium transition-all duration-300 relative group">
              Beranda
              <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-rose-600 transition-all duration-300 group-hover:w-full"></span>
            </NuxtLink>
            <NuxtLink to="/tamu/kamar" class="text-rose-600 font-medium transition-all duration-300 relative group">
              Kamar
              <span class="absolute bottom-0 left-0 w-full h-0.5 bg-rose-600"></span>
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
              <img :src="getUserFotoUrl(user.foto_profil)" class="h-9 w-9 rounded-full object-cover border-2 border-white shadow-sm" />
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
    <main class="container mx-auto px-4 py-12">
      <!-- Page Header -->
      <div class="mb-10">
        <div class="inline-block mb-4 px-4 py-2 bg-rose-100 text-rose-700 rounded-full text-sm font-semibold">
          🌸 Pencarian Kamar
        </div>
        <h1 class="text-4xl font-bold text-rose-800 mb-2">Cari Kamar Tersedia</h1>
        <p class="text-rose-500">Temukan kamar yang sempurna untuk kenyamanan menginap Anda</p>
      </div>
      
      <!-- Form Pencarian -->
      <div class="bg-white rounded-2xl shadow-xl border border-rose-100 p-8 mb-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="block text-sm font-semibold text-rose-700 mb-2">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                📅 Tanggal Check-in
              </span>
            </label>
            <input 
              type="date" 
              v-model="searchForm.check_in" 
              :min="minDate" 
              class="w-full px-4 py-3 border border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 text-rose-800"
            >
          </div>
          <div>
            <label class="block text-sm font-semibold text-rose-700 mb-2">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                📅 Tanggal Check-out
              </span>
            </label>
            <input 
              type="date" 
              v-model="searchForm.check_out" 
              :min="searchForm.check_in || minDate" 
              class="w-full px-4 py-3 border border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 text-rose-800"
            >
          </div>
          <div class="flex items-end">
            <button 
              @click="cariKamar" 
              :disabled="loading" 
              class="w-full bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white px-6 py-3 rounded-xl transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed font-semibold shadow-lg shadow-rose-600/30 hover:shadow-xl hover:shadow-rose-600/40 hover:scale-105 flex items-center justify-center gap-2"
            >
              <svg v-if="!loading" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <div v-if="loading" class="animate-spin rounded-full h-5 w-5 border-2 border-white border-t-transparent"></div>
              <span>{{ loading ? '🌸 Mencari...' : '🔍 Cari Kamar' }}</span>
            </button>
          </div>
        </div>
      </div>
      
      <!-- Loading -->
      <div v-if="loading" class="text-center py-16">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-rose-100 mb-4">
          <div class="animate-spin rounded-full h-12 w-12 border-4 border-rose-600 border-t-transparent"></div>
        </div>
        <p class="text-rose-600 font-medium">🌸 Mencari kamar tersedia...</p>
      </div>
      
      <!-- Hasil Pencarian -->
      <div v-else-if="kamarList.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div v-for="kamar in kamarList" :key="kamar.id" class="bg-white rounded-2xl shadow-lg border border-rose-100 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group">
          <div class="relative h-56 overflow-hidden">
            <img 
              :src="getFotoUrl(kamar.foto)" 
              :alt="kamar.nama" 
              class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
            >
            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-rose-600 shadow-lg">
              ✅ Tersedia {{ kamar.stok_tersedia }} kamar
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-2xl font-bold text-rose-800 mb-3">{{ kamar.nama }}</h3>
            <div class="flex flex-wrap gap-2 mb-4">
              <span v-for="(f, i) in parseFasilitas(kamar.fasilitas).slice(0, 3)" :key="i" class="inline-flex items-center gap-1 px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-xs font-medium">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ f }}
              </span>
              <span v-if="parseFasilitas(kamar.fasilitas).length > 3" class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                +{{ parseFasilitas(kamar.fasilitas).length - 3 }} lainnya
              </span>
            </div>
            <div class="border-t border-rose-100 pt-4">
              <div class="flex justify-between items-end mb-4">
                <div>
                  <span class="text-3xl font-bold text-rose-600">{{ formatRupiah(kamar.harga_per_malam) }}</span>
                  <span class="text-gray-500 text-sm">/malam</span>
                </div>
              </div>
              <button 
                @click="pesanSekarang(kamar)" 
                class="block w-full bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white text-center py-3 rounded-xl transition-all duration-300 font-semibold shadow-lg shadow-rose-600/30 hover:shadow-xl hover:shadow-rose-600/40 hover:scale-105"
              >
                🌸 Pesan Sekarang →
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Empty State -->
      <div v-else-if="searched && kamarList.length === 0" class="text-center py-16 bg-white rounded-2xl shadow-sm border border-rose-100">
        <div class="w-20 h-20 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="h-10 w-10 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h3 class="text-xl font-bold text-rose-800 mb-2">🌹 Kamar Tidak Tersedia</h3>
        <p class="text-rose-500 mb-6">Maaf, tidak ada kamar yang tersedia untuk tanggal yang Anda pilih</p>
        <button 
          @click="searched = false; searchForm.check_in = ''; searchForm.check_out = ''" 
          class="px-6 py-3 bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg shadow-rose-600/30 hover:shadow-xl"
        >
          📅 Cari Tanggal Lain
        </button>
      </div>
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
const loading = ref(false)
const searched = ref(false)
const kamarList = ref([])

const user = ref({
  name: '',
  foto_profil: '/default-avatar.png'
})

const today = new Date()
const minDate = today.toISOString().split('T')[0]

const searchForm = ref({
  check_in: '',
  check_out: ''
})

const formatRupiah = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount)
}

// ✅ Fungsi URL foto dengan cache-buster untuk kamar
const getFotoUrl = (foto) => {
  if (!foto) return '/default-room.jpg'
  if (foto.startsWith('http')) return foto
  return `http://localhost:8000/storage/${foto}`
}

// ✅ Fungsi URL foto profil dengan cache-buster
const getUserFotoUrl = (foto) => {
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

const parseFasilitas = (fasilitas) => {
  if (!fasilitas) return []
  return fasilitas.split(/[\n,]+/).map(f => f.trim()).filter(f => f)
}

const logout = () => {
  if (confirm('🌹 Apakah Anda yakin ingin logout?')) {
    sessionStorage.clear()
    router.push('/')
  }
}

const cariKamar = async () => {
  if (!searchForm.value.check_in || !searchForm.value.check_out) {
    alert('🌸 Pilih tanggal check-in dan check-out terlebih dahulu')
    return
  }
  
  if (searchForm.value.check_out <= searchForm.value.check_in) {
    alert('⚠️ Tanggal check-out harus setelah check-in')
    return
  }
  
  loading.value = true
  searched.value = true
  
  try {
    const response = await $fetch('http://localhost:8000/api/cari-kamar', {
      method: 'POST',
      body: {
        check_in: searchForm.value.check_in,
        check_out: searchForm.value.check_out
      }
    })
    if (response.success) {
      kamarList.value = response.data
      if (kamarList.value.length === 0) {
        alert('🌹 Maaf, tidak ada kamar tersedia untuk tanggal yang dipilih')
      }
    }
  } catch (error) {
    console.error('Error:', error)
    alert('❌ Gagal mencari kamar')
  } finally {
    loading.value = false
  }
}

const pesanSekarang = (kamar) => {
  // Validasi login
  const token = sessionStorage.getItem('auth_token')
  if (!token) {
    if (confirm('🌸 Anda harus login untuk memesan. Login sekarang?')) {
      router.push(`/login?redirect=/tamu/${kamar.id}?check_in=${searchForm.value.check_in}&check_out=${searchForm.value.check_out}`)
    }
    return
  }
  
  // Redirect ke halaman detail dengan query params
  router.push({
    path: `/tamu/${kamar.id}`,
    query: {
      check_in: searchForm.value.check_in,
      check_out: searchForm.value.check_out
    }
  })
}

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