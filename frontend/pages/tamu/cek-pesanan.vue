<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-white">
    <!-- Header dengan dropdown profil -->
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
            <NuxtLink to="/tamu/pesananku" class="text-gray-700 hover:text-rose-600 font-medium transition-all duration-300 relative group">
              Pesananku
              <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-rose-600 transition-all duration-300 group-hover:w-full"></span>
            </NuxtLink>
            <NuxtLink to="/tamu/cek-pesanan" class="text-rose-600 font-medium transition-all duration-300 relative group">
              Cek Pesanan
              <span class="absolute bottom-0 left-0 w-full h-0.5 bg-rose-600"></span>
            </NuxtLink>
          </nav>
          
          <!-- Dropdown Profil -->
          <div class="relative">
            <button @click="showDropdown = !showDropdown" class="flex items-center gap-3 bg-gradient-to-r from-rose-50 to-pink-100 hover:from-rose-100 hover:to-pink-200 px-4 py-2.5 rounded-xl transition-all duration-300 shadow-sm hover:shadow-md border border-rose-200">
              <img :src="getUserFotoUrl(user.foto_profil)" class="h-9 w-9 rounded-full object-cover border-2 border-white shadow-sm" />
              <span class="text-sm font-semibold text-rose-800">{{ user.name }}</span>
              <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            
            <div v-if="showDropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-rose-100 z-50 overflow-hidden animate-fade-in">
              <NuxtLink to="/tamu/profil" class="block px-4 py-3 text-sm text-gray-700 hover:bg-rose-50 hover:text-rose-600 transition-all duration-200" @click="showDropdown = false">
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
      <div class="max-w-3xl mx-auto">
        <!-- Page Header -->
        <div class="text-center mb-10">
          <div class="inline-block mb-4 px-4 py-2 bg-rose-100 text-rose-700 rounded-full text-sm font-semibold">
            🌹 Lacak Pesanan
          </div>
          <h1 class="text-4xl font-bold text-rose-800 mb-3">Cek Pesanan</h1>
          <p class="text-rose-500 text-lg">🌸 Masukkan nomor pemesanan dan email Anda untuk melihat detail pesanan</p>
        </div>
        
        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-rose-100 p-8 mb-8">
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-bold text-rose-700 mb-2">
                <span class="flex items-center gap-2">
                  <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                  </svg>
                  📋 Nomor Pemesanan <span class="text-rose-500">*</span>
                </span>
              </label>
              <input 
                type="text" 
                v-model="form.nomor_pemesanan" 
                placeholder="Contoh: INV202604061234" 
                class="w-full px-4 py-3 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 font-mono text-rose-800 placeholder-rose-400"
              />
            </div>
            <div>
              <label class="block text-sm font-bold text-rose-700 mb-2">
                <span class="flex items-center gap-2">
                  <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                  📧 Email Pemesan <span class="text-rose-500">*</span>
                </span>
              </label>
              <input 
                type="email" 
                v-model="form.email" 
                placeholder="email@example.com" 
                class="w-full px-4 py-3 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 text-rose-800 placeholder-rose-400"
              />
            </div>
            <button 
              @click="cekPesanan" 
              :disabled="loading" 
              class="w-full bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white py-4 rounded-xl font-bold transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-rose-600/30 hover:shadow-xl hover:shadow-rose-600/40 hover:scale-105 flex items-center justify-center gap-3"
            >
              <svg v-if="!loading" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <div v-if="loading" class="animate-spin rounded-full h-6 w-6 border-3 border-white border-t-transparent"></div>
              <span>{{ loading ? '🌹 Memeriksa...' : '🔍 Cek Pesanan' }}</span>
            </button>
          </div>
        </div>
        
        <!-- Hasil Pencarian -->
        <div v-if="hasil && !loading" class="bg-white rounded-2xl shadow-xl border border-rose-100 overflow-hidden animate-fade-in">
          <div class="bg-gradient-to-r from-rose-50 to-pink-100 px-6 py-5 border-b-2 border-rose-200">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 bg-rose-500 rounded-full flex items-center justify-center shadow-lg">
                <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <div>
                <h2 class="text-xl font-bold text-rose-800">✅ Pemesanan Ditemukan!</h2>
                <p class="text-rose-600 text-sm">🌹 Berikut detail pesanan Anda</p>
              </div>
            </div>
          </div>
          
          <div class="p-8 space-y-6">
            <!-- Header Info -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gradient-to-r from-rose-50 to-pink-50 p-5 rounded-xl border-2 border-rose-200">
              <div>
                <p class="text-rose-600 text-sm font-semibold mb-1">📋 Nomor Pemesanan</p>
                <p class="text-2xl font-bold font-mono text-rose-900">{{ hasil.nomor_pemesanan }}</p>
              </div>
              <span :class="getStatusClass(hasil.status)" class="px-5 py-2.5 rounded-full text-sm font-bold border-2 shadow-lg">
                {{ getStatusLabel(hasil.status) }}
              </span>
            </div>
            
            <!-- Data Pemesan -->
            <div class="bg-rose-50 p-6 rounded-xl border-2 border-rose-200">
              <h3 class="font-bold text-rose-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                👤 Data Pemesan
              </h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="flex justify-between py-2 border-b border-rose-200">
                  <span class="text-rose-600">Nama Lengkap</span>
                  <span class="font-bold text-rose-800">{{ hasil.nama_pemesan || hasil.user?.username }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-rose-200">
                  <span class="text-rose-600">Email</span>
                  <span class="font-bold text-rose-800">{{ hasil.user?.email }}</span>
                </div>
              </div>
            </div>
            
            <!-- Detail Kamar -->
            <div class="bg-rose-50 p-6 rounded-xl border-2 border-rose-200">
              <h3 class="font-bold text-rose-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                🏨 Detail Kamar
              </h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="flex justify-between py-2 border-b border-rose-200">
                  <span class="text-rose-600">Tipe Kamar</span>
                  <span class="font-bold text-rose-800">{{ hasil.tipe_kamar?.nama }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-rose-200">
                  <span class="text-rose-600">Jumlah Kamar</span>
                  <span class="font-bold text-rose-800">{{ hasil.jumlah_kamar }} kamar</span>
                </div>
                <div class="flex justify-between py-2 border-b border-rose-200">
                  <span class="text-rose-600">Check-in</span>
                  <span class="font-bold text-rose-800">{{ formatDate(hasil.check_in) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-rose-200">
                  <span class="text-rose-600">Check-out</span>
                  <span class="font-bold text-rose-800">{{ formatDate(hasil.check_out) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-rose-200">
                  <span class="text-rose-600">Jumlah Malam</span>
                  <span class="font-bold text-rose-800">{{ hasil.jumlah_malam }} malam</span>
                </div>
                <div class="flex justify-between py-2">
                  <span class="text-rose-600 font-bold">💰 Total Harga</span>
                  <span class="text-2xl font-bold text-rose-600">{{ formatRupiah(hasil.total_harga) }}</span>
                </div>
              </div>
            </div>
            
            <!-- QR Code Section -->
            <div class="border-t border-rose-100 pt-6">
              <h3 class="font-bold text-rose-800 mb-4 text-center">📱 QR Code Pemesanan</h3>
              <p class="text-sm text-rose-500 mb-6 text-center">Scan QR code ini untuk verifikasi oleh resepsionis</p>
              <div class="flex justify-center">
                <div class="inline-block bg-white p-6 rounded-2xl shadow-lg border-2 border-rose-200">
                  <img 
                    v-if="qrCodeUrl" 
                    :src="qrCodeUrl" 
                    alt="QR Code Pemesanan" 
                    class="w-56 h-56 rounded-lg"
                    @error="handleQrError"
                  />
                  <div v-else class="w-56 h-56 flex items-center justify-center">
                    <div class="animate-spin rounded-full h-16 w-16 border-4 border-rose-500 border-t-transparent"></div>
                  </div>
                </div>
              </div>
              <p class="text-sm text-rose-500 text-center mt-4">
                Nomor: <span class="font-mono font-bold text-rose-800">{{ hasil.nomor_pemesanan }}</span>
              </p>
            </div>
            
            <button 
              @click="cetakBukti" 
              class="w-full bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white py-4 rounded-xl font-bold transition-all duration-300 shadow-lg shadow-rose-600/30 hover:shadow-xl hover:shadow-rose-600/40 hover:scale-105 flex items-center justify-center gap-2"
            >
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
              </svg>
              🖨️ Cetak Bukti Pemesanan
            </button>
          </div>
        </div>
        
        <!-- Error -->
        <div v-if="error && !loading" class="mt-8 bg-gradient-to-br from-rose-50 to-red-100 border-2 border-rose-300 rounded-2xl p-6 text-center shadow-lg animate-fade-in">
          <div class="w-16 h-16 bg-rose-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </div>
          <p class="text-rose-700 font-semibold text-lg">{{ error }}</p>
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
              🌹 Hotel berbintang dengan pelayanan terbaik untuk pengalaman menginap yang tak terlupakan.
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
              <li>Check-in: 14:00 WIB</li>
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
const loading = ref(false)
const hasil = ref(null)
const error = ref(null)
const qrCodeUrl = ref('')
const showDropdown = ref(false)

const user = ref({
  name: 'Tamu',
  foto_profil: '/default-avatar.png'
})

const form = ref({ 
  nomor_pemesanan: '', 
  email: '' 
})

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
})

const formatRupiah = (amount) => {
  return new Intl.NumberFormat('id-ID', { 
    style: 'currency', 
    currency: 'IDR', 
    minimumFractionDigits: 0 
  }).format(amount || 0)
}

const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('id-ID', { 
    day: 'numeric', 
    month: 'long', 
    year: 'numeric' 
  })
}

const getStatusClass = (status) => {
  const classes = {
    'baru': 'bg-blue-100 text-blue-800 border-blue-300', 
    'menunggu_pembayaran': 'bg-yellow-100 text-yellow-800 border-yellow-300',
    'menunggu_verifikasi': 'bg-orange-100 text-orange-800 border-orange-300', 
    'dibayar': 'bg-emerald-100 text-emerald-800 border-emerald-300',
    'check_in': 'bg-purple-100 text-purple-800 border-purple-300', 
    'check_out': 'bg-gray-100 text-gray-800 border-gray-300', 
    'batal': 'bg-rose-100 text-rose-800 border-rose-300'
  }
  return classes[status] || 'bg-gray-100 text-gray-800 border-gray-300'
}

const getStatusLabel = (status) => {
  const labels = {
    'baru': '🆕 Baru', 
    'menunggu_pembayaran': '⏳ Menunggu Bayar', 
    'menunggu_verifikasi': '🔍 Verifikasi',
    'dibayar': '✅ Dibayar', 
    'check_in': '🏨 Check-in', 
    'check_out': '🚪 Check-out', 
    'batal': '❌ Batal'
  }
  return labels[status] || status
}

const handleQrError = () => {
  console.error('QR Code gagal dimuat dari server')
  if (hasil.value?.nomor_pemesanan) {
    qrCodeUrl.value = `https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${encodeURIComponent(hasil.value.nomor_pemesanan)}`
  }
}

const cekPesanan = async () => {
  if (!form.value.nomor_pemesanan || !form.value.email) {
    alert('🌹 Masukkan nomor pemesanan dan email')
    return
  }
  
  loading.value = true
  error.value = null
  hasil.value = null
  qrCodeUrl.value = ''
  
  try {
    const response = await $fetch('http://localhost:8000/api/cek-pesanan', {
      method: 'POST',
      body: { 
        nomor_pemesanan: form.value.nomor_pemesanan, 
        email: form.value.email 
      }
    })
    
    if (response.success) {
      hasil.value = response.data
      qrCodeUrl.value = `http://localhost:8000/api/generate-qr/${response.data.id}?t=${Date.now()}`
    }
  } catch (err) {
    error.value = err.data?.message || '❌ Pemesanan tidak ditemukan'
  } finally {
    loading.value = false
  }
}

const cetakBukti = () => { 
  window.print() 
}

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
  animation: fade-in 0.3s ease-out;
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

@media print { 
  header, footer, button, .print-hide { 
    display: none !important; 
  }
  main {
    padding: 20px !important;
  }
}
</style>