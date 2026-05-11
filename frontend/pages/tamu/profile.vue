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
              <img :src="profileData.foto_profil || '/default-avatar.png'" class="h-9 w-9 rounded-full object-cover border-2 border-white shadow-sm" />
              <span class="text-sm font-semibold text-rose-800 hidden sm:block">{{ profileData.name }}</span>
              <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            
            <div v-if="showDropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-rose-100 z-50 overflow-hidden animate-fade-in">
              <NuxtLink to="/tamu/profile" class="block px-4 py-3 text-sm text-rose-600 hover:bg-rose-50 font-semibold bg-rose-50">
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
    <main class="container mx-auto px-4 py-12 max-w-5xl">
      <!-- Page Header -->
      <div class="mb-10">
        <div class="inline-block mb-4 px-4 py-2 bg-rose-100 text-rose-700 rounded-full text-sm font-semibold">
          🌸 Pengaturan Akun
        </div>
        <h1 class="text-4xl font-bold text-rose-800">Profil Saya</h1>
        <p class="text-rose-500 mt-2">Kelola informasi pribadi dan keamanan akun Anda</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-2xl shadow-xl border border-rose-100 p-8 text-center sticky top-24">
            <div class="relative inline-block">
              <div class="w-32 h-32 rounded-full mx-auto overflow-hidden border-4 border-rose-100 shadow-lg">
                <img 
                  :src="profileData.foto_profil || '/default-avatar.png'" 
                  class="w-full h-full object-cover" 
                  alt="Profile"
                />
              </div>
              <label class="absolute bottom-1 right-1 bg-gradient-to-r from-rose-600 to-pink-600 p-2.5 rounded-full cursor-pointer text-white hover:from-rose-700 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-110">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <input type="file" class="hidden" @change="handleFileUpload" accept="image/*" />
              </label>
            </div>
            
            <h2 class="text-2xl font-bold mt-6 text-rose-800">{{ profileData.name }}</h2>
            <p class="text-rose-500 text-sm mb-6">{{ profileData.email }}</p>
            
            <div class="border-t border-rose-100 pt-6 text-left space-y-4 text-sm">
              <div class="flex justify-between items-center py-2">
                <span class="text-rose-500">Member Sejak</span>
                <span class="font-bold text-rose-800 bg-rose-50 px-3 py-1 rounded-lg">April 2026</span>
              </div>
              <div class="flex justify-between items-center py-2">
                <span class="text-rose-500">Status</span>
                <span class="text-emerald-600 font-bold bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">✅ Aktif</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Form -->
        <div class="lg:col-span-2 space-y-6">
          <div class="bg-white rounded-2xl shadow-xl border border-rose-100 p-8">
            <h3 class="text-2xl font-bold text-rose-800 mb-6 flex items-center gap-3">
              <div class="w-10 h-10 bg-gradient-to-br from-rose-600 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
              📝 Informasi Pribadi
            </h3>
            
            <form @submit.prevent="saveProfile" class="space-y-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-bold text-rose-700 mb-2">👤 Nama Lengkap</label>
                  <input 
                    v-model="profileData.name" 
                    type="text" 
                    class="w-full px-4 py-3 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 text-rose-800 placeholder-rose-400"
                    placeholder="Nama Lengkap"
                  />
                </div>
                <div>
                  <label class="block text-sm font-bold text-rose-700 mb-2">📧 Email</label>
                  <input 
                    v-model="profileData.email" 
                    type="email" 
                    disabled
                    class="w-full px-4 py-3 bg-rose-50 border-2 border-rose-200 rounded-xl text-rose-500 cursor-not-allowed"
                  />
                  <p class="text-xs text-rose-400 mt-2">Email tidak dapat diubah</p>
                </div>
              </div>

              <div>
                <label class="block text-sm font-bold text-rose-700 mb-2">📱 Nomor Telepon</label>
                <input 
                  v-model="profileData.phone" 
                  type="tel" 
                  class="w-full px-4 py-3 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 text-rose-800 placeholder-rose-400"
                  placeholder="08xxxxxxxxxx"
                />
              </div>

              <div>
                <label class="block text-sm font-bold text-rose-700 mb-2">📍 Alamat</label>
                <textarea 
                  v-model="profileData.address" 
                  rows="4" 
                  class="w-full px-4 py-3 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition resize-none hover:border-rose-300 text-rose-800 placeholder-rose-400"
                  placeholder="Alamat lengkap..."
                ></textarea>
              </div>

              <div class="flex justify-end pt-4">
                <button 
                  type="submit" 
                  :disabled="isLoading"
                  class="bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white px-8 py-3 rounded-xl font-bold transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-rose-600/30 hover:shadow-xl hover:shadow-rose-600/40 hover:scale-105 flex items-center gap-3"
                >
                  <svg v-if="isLoading" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span>{{ isLoading ? '💾 Menyimpan...' : '💾 Simpan Perubahan' }}</span>
                </button>
              </div>
            </form>
          </div>

          <!-- Ubah Password -->
          <div class="bg-white rounded-2xl shadow-xl border border-rose-100 p-8">
            <h3 class="text-2xl font-bold text-rose-800 mb-6 flex items-center gap-3">
              <div class="w-10 h-10 bg-gradient-to-br from-rose-600 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              🔒 Keamanan Akun
            </h3>
            
            <form @submit.prevent="changePassword" class="space-y-6">
              <div>
                <label class="block text-sm font-bold text-rose-700 mb-2">🔐 Password Lama</label>
                <input 
                  v-model="passwords.old" 
                  type="password" 
                  class="w-full px-4 py-3 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 text-rose-800 placeholder-rose-400"
                  placeholder="••••••••"
                />
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-bold text-rose-700 mb-2">✨ Password Baru</label>
                  <input 
                    v-model="passwords.new" 
                    type="password" 
                    class="w-full px-4 py-3 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 text-rose-800 placeholder-rose-400"
                    placeholder="••••••••"
                  />
                </div>
                <div>
                  <label class="block text-sm font-bold text-rose-700 mb-2">✅ Konfirmasi Password</label>
                  <input 
                    v-model="passwords.confirm" 
                    type="password" 
                    class="w-full px-4 py-3 border-2 border-rose-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition hover:border-rose-300 text-rose-800 placeholder-rose-400"
                    placeholder="••••••••"
                  />
                </div>
              </div>

              <div class="flex justify-end pt-4">
                <button 
                  type="submit" 
                  class="bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 hover:to-pink-700 text-white px-8 py-3 rounded-xl font-bold transition-all duration-300 shadow-lg shadow-rose-600/30 hover:shadow-xl hover:shadow-rose-600/40 hover:scale-105"
                >
                  🔑 Update Password
                </button>
              </div>
            </form>
          </div>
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
const isLoading = ref(false)

const profileData = ref({
  name: '',
  email: '',
  phone: '',
  address: '',
  foto_profil: '/default-avatar.png'
})

const passwords = ref({
  old: '',
  new: '',
  confirm: ''
})

const fetchProfile = async () => {
  try {
    const token = sessionStorage.getItem('auth_token')
    const response = await $fetch('http://localhost:8000/api/tamu/profile', {
      headers: { 
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    })
    
    if (response.success) {
      profileData.value = {
        name: response.data.name || '',
        email: response.data.email || '',
        phone: response.data.phone || '',
        address: response.data.address || '',
        foto_profil: response.data.foto_profil || '/default-avatar.png'
      }
    }
  } catch (error) {
    console.error('Gagal ambil data profil:', error)
  }
}

const saveProfile = async () => {
  isLoading.value = true
  try {
    const token = sessionStorage.getItem('auth_token')
    
    const response = await $fetch('http://localhost:8000/api/tamu/profile', {
      method: 'PUT',
      headers: { 
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: {
        name: profileData.value.name,
        phone: profileData.value.phone,
        address: profileData.value.address
      }
    })

    if (response.success) {
      sessionStorage.setItem('user_name', profileData.value.name)
      alert('✅ Profil berhasil diperbarui!')
      setTimeout(() => {
        window.location.reload()
      }, 500)
    }
  } catch (error) {
    console.error('Error detail:', error)
    
    if (error.statusCode === 422) {
      const errors = error.data?.errors
      let errorMsg = 'Validasi gagal:\n'
      for (let field in errors) {
        errorMsg += `- ${errors[field].join('\n')}\n`
      }
      alert(errorMsg)
    } else if (error.statusCode === 401) {
      alert('Session habis. Silakan login ulang.')
      router.push('/')
    } else {
      alert('Error: ' + (error.data?.message || error.message || 'Terjadi kesalahan'))
    }
  } finally {
    isLoading.value = false
  }
}

const handleFileUpload = async (event) => {
  const file = event.target.files[0]
  if (!file) return
  
  // Preview dulu
  profileData.value.foto_profil = URL.createObjectURL(file)
  
  // Upload ke server
  try {
    const token = sessionStorage.getItem('auth_token')
    const formData = new FormData()
    formData.append('_method', 'PUT') // Spoofing method untuk Laravel
    formData.append('foto_profil', file)
    formData.append('name', profileData.value.name)
    formData.append('phone', profileData.value.phone || '')
    formData.append('address', profileData.value.address || '')
    
    const response = await $fetch('http://localhost:8000/api/tamu/profile', {
      method: 'POST', // Tetap POST tapi dengan _method=PUT
      headers: { 
        'Authorization': `Bearer ${token}`
        // JANGAN set Content-Type, biarkan FormData yang set
      },
      body: formData
    })
    
    if (response.success) {
      const fotoUrl = response.data.foto_profil || response.data.gambar
      if (fotoUrl) {
        sessionStorage.setItem('user_foto', fotoUrl)
        sessionStorage.setItem('user_name', profileData.value.name)
      }
      alert('📸 Foto profil berhasil diupdate!')
      setTimeout(() => {
        window.location.reload()
      }, 1000)
    }
  } catch (error) {
    console.error('Upload error:', error)
    alert('❌ Gagal upload foto: ' + (error.data?.message || error.message))
  }
}

// Helper URL foto dengan cache-buster
const getUserFotoUrl = (foto) => {
  if (!foto || foto === '' || foto === 'logo.jpg' || foto === null) {
    const name = sessionStorage.getItem('user_name') || 'Resepsionis'
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=db2777&color=fff&size=128&_r=${Date.now()}`
  }
  
  if (foto.startsWith('http://') || foto.startsWith('https://') || foto.startsWith('data:')) {
    const separator = foto.includes('?') ? '&' : '?'
    return `${foto}${separator}_r=${Date.now()}`
  }
  
  return `http://localhost:8000/storage/${foto}?_r=${Date.now()}`
}

const changePassword = async () => {
  if (passwords.value.new !== passwords.value.confirm) {
    alert('❌ Password baru dan konfirmasi tidak cocok!')
    return
  }
  if (passwords.value.new.length < 6) {
    alert('⚠️ Password minimal 6 karakter!')
    return
  }
  
  try {
    const token = sessionStorage.getItem('auth_token')
    await $fetch('http://localhost:8000/api/tamu/update-password', {
      method: 'POST',
      headers: { 
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: {
        old_password: passwords.value.old,
        new_password: passwords.value.new,
        new_password_confirmation: passwords.value.confirm
      }
    })
    
    alert('✅ Password berhasil diubah!')
    passwords.value = { old: '', new: '', confirm: '' }
  } catch (error) {
    alert(error.data?.message || '❌ Gagal mengubah password')
  }
}

const logout = () => {
  if (confirm('🌹 Apakah Anda yakin ingin logout?')) {
    sessionStorage.clear()
    router.push('/')
  }
}

onMounted(() => {
  profileData.value.name = sessionStorage.getItem('user_name') || ''
  profileData.value.foto_profil = sessionStorage.getItem('user_foto') || '/default-avatar.png'
  fetchProfile()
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