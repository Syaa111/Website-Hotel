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
            <NuxtLink to="/tamu/kamar" class="text-gray-700 hover:text-rose-600 font-medium transition-all duration-300 relative group">
              Kamar
              <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-rose-600 transition-all duration-300 group-hover:w-full"></span>
            </NuxtLink>
            <NuxtLink to="/tamu/pesananku" class="text-rose-600 font-medium transition-all duration-300 relative group">
              Pesananku
              <span class="absolute bottom-0 left-0 w-full h-0.5 bg-rose-600"></span>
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
          📋 Manajemen Pesanan
        </div>
        <h1 class="text-4xl font-bold text-rose-800 mb-2">Pesananku</h1>
        <p class="text-rose-500">Kelola dan lihat riwayat pemesanan kamar Anda</p>
      </div>
      
      <!-- Loading -->
      <div v-if="loading" class="text-center py-20">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-rose-100 mb-4">
          <div class="animate-spin rounded-full h-12 w-12 border-4 border-rose-600 border-t-transparent"></div>
        </div>
        <p class="text-rose-600 font-medium">🌸 Memuat data pemesanan...</p>
      </div>
      
      <!-- Content -->
      <div v-else class="bg-white rounded-2xl shadow-xl border border-rose-100 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gradient-to-r from-rose-100 to-pink-100 border-b border-rose-200">
              <tr>
                <th class="px-6 py-4 text-left text-xs font-bold text-rose-800 uppercase tracking-wider">📋 No. Pemesanan</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-rose-800 uppercase tracking-wider">🏨 Tipe Kamar</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-rose-800 uppercase tracking-wider">📅 Check-in</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-rose-800 uppercase tracking-wider">📅 Check-out</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-rose-800 uppercase tracking-wider">💰 Total</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-rose-800 uppercase tracking-wider">📊 Status</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-rose-800 uppercase tracking-wider">⚡ Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-rose-50">
              <tr v-for="booking in pemesananList" :key="booking.id" class="hover:bg-rose-50/50 transition-all duration-200">
                <td class="px-6 py-4 text-sm font-mono font-semibold text-rose-600">{{ booking.nomor_pemesanan }}</td>
                <td class="px-6 py-4 text-sm font-medium text-rose-800">{{ booking.tipe_kamar?.nama }}</td>
                <td class="px-6 py-4 text-sm text-rose-600">{{ formatDate(booking.check_in) }}</td>
                <td class="px-6 py-4 text-sm text-rose-600">{{ formatDate(booking.check_out) }}</td>
                <td class="px-6 py-4 text-sm font-bold text-rose-600">{{ formatRupiah(booking.total_harga) }}</td>
                <td class="px-6 py-4">
                  <span :class="getStatusClass(booking.status)" class="px-4 py-2 rounded-full text-xs font-semibold border">
                    {{ getStatusLabel(booking.status) }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <NuxtLink 
                    :to="`/tamu/booking?id=${booking.id}`" 
                    class="inline-flex items-center gap-1 text-rose-600 hover:text-rose-800 text-sm font-semibold group"
                  >
                    Detail
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                  </NuxtLink>
                </td>
              </tr>
              <tr v-if="pemesananList.length === 0">
                <td colspan="7" class="px-6 py-16 text-center">
                  <div class="w-20 h-20 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="h-10 w-10 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                  </div>
                  <p class="text-rose-500 font-medium">🌹 Belum ada pemesanan</p>
                  <NuxtLink to="/tamu/kamar" class="inline-block mt-4 text-rose-600 hover:text-rose-800 font-semibold">
                    🌸 Pesan Kamar Sekarang →
                  </NuxtLink>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div v-if="pagination.last_page > 1" class="px-6 py-4 border-t border-rose-100 bg-gradient-to-r from-rose-50 to-pink-50 flex justify-between items-center">
          <button 
            @click="fetchPemesanan(pagination.current_page - 1)" 
            :disabled="pagination.current_page <= 1" 
            class="px-5 py-2.5 bg-white border border-rose-200 rounded-xl text-sm font-medium text-rose-700 hover:bg-rose-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 shadow-sm hover:shadow-md"
          >
            ← Previous
          </button>
          <span class="text-sm font-medium text-rose-600 bg-white px-4 py-2 rounded-lg border border-rose-200 shadow-sm">
            Halaman {{ pagination.current_page }} dari {{ pagination.last_page }}
          </span>
          <button 
            @click="fetchPemesanan(pagination.current_page + 1)" 
            :disabled="pagination.current_page >= pagination.last_page" 
            class="px-5 py-2.5 bg-white border border-rose-200 rounded-xl text-sm font-medium text-rose-700 hover:bg-rose-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 shadow-sm hover:shadow-md"
          >
            Next →
          </button>
        </div>
      </div>
    </main>
    
    <!-- Footer -->
    <footer class="bg-rose-900 text-white py-12 mt-16">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
          <div>
            <div class="flex items-center gap-3 mb-4">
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
            <h3 class="font-bold mb-4 text-xl">📞 Kontak Kami</h3>
            <ul class="space-y-3 text-rose-300">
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
            <h3 class="font-bold mb-4 text-xl">⏰ Jam Operasional</h3>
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
const loading = ref(true)
const pemesananList = ref([])
const pagination = ref({ current_page: 1, last_page: 1 })

const user = ref({
  name: '',
  foto_profil: '/default-avatar.png'
})

const formatRupiah = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount)
}

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

const getStatusClass = (status) => {
  const classes = {
    'baru': 'bg-blue-100 text-blue-800 border-blue-200',
    'menunggu_pembayaran': 'bg-yellow-100 text-yellow-800 border-yellow-200',
    'menunggu_verifikasi': 'bg-orange-100 text-orange-800 border-orange-200',
    'dibayar': 'bg-emerald-100 text-emerald-800 border-emerald-200',
    'check_in': 'bg-purple-100 text-purple-800 border-purple-200',
    'check_out': 'bg-gray-100 text-gray-800 border-gray-200',
    'batal': 'bg-rose-100 text-rose-800 border-rose-200'
  }
  return classes[status] || 'bg-gray-100 text-gray-800 border-gray-200'
}

const getStatusLabel = (status) => {
  const labels = {
    'baru': '🆕 Baru',
    'menunggu_pembayaran': '⏳ Menunggu Pembayaran',
    'menunggu_verifikasi': '🔍 Menunggu Verifikasi',
    'dibayar': '✅ Dibayar',
    'check_in': '🏨 Check-in',
    'check_out': '🚪 Check-out',
    'batal': '❌ Batal'
  }
  return labels[status] || status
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

const logout = () => {
  if (confirm('🌹 Apakah Anda yakin ingin logout?')) {
    sessionStorage.clear()
    router.push('/')
  }
}

const fetchPemesanan = async (page = 1) => {
  loading.value = true
  try {
    const token = sessionStorage.getItem('auth_token')
    const response = await $fetch(`http://localhost:8000/api/tamu/pemesanan?page=${page}`, {
      headers: { 'Authorization': `Bearer ${token}` }
    })
    if (response.success) {
      pemesananList.value = response.data.data
      pagination.value = {
        current_page: response.data.current_page,
        last_page: response.data.last_page
      }
    }
  } catch (error) {
    console.error('Error:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  if (process.client) {
    const storedName = sessionStorage.getItem('user_name')
    const storedFoto = sessionStorage.getItem('user_foto')
    
    user.value.name = storedName || 'Tamu'
    
    if (storedFoto && storedFoto !== '') {
      user.value.foto_profil = storedFoto
    } else {
      user.value.foto_profil = ''
    }
  }
  fetchPemesanan()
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