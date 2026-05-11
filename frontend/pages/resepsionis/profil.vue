<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-white flex">
    <!-- Sidebar -->
    <aside class="w-72 bg-gradient-to-b from-pink-900 via-rose-800 to-pink-900 min-h-screen text-white fixed left-0 top-0 z-30 shadow-2xl">
      <!-- Profile Section -->
      <div class="p-8 text-center border-b border-pink-700/50 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-pink-600/20 to-transparent pointer-events-none"></div>
        <div class="relative">
          <div class="mb-4 inline-block p-1 rounded-full bg-gradient-to-r from-yellow-400 to-pink-400 shadow-lg shadow-pink-500/50">
            <img 
              :key="imageKey"
              :src="getUserFotoUrl(profileData.foto_profil)"
              @error="handleImageError"
              alt="Resepsionis" 
              class="h-24 w-24 rounded-full border-4 border-pink-900 object-cover shadow-xl"
            />
          </div>
          <div class="absolute bottom-4 right-1/4 w-4 h-4 bg-green-500 border-4 border-pink-900 rounded-full shadow-lg shadow-green-500/50"></div>
        </div>
        <h3 class="font-bold text-xl mt-3 bg-gradient-to-r from-white to-pink-200 bg-clip-text text-transparent">{{ profileData.name }}</h3>
        <p class="text-xs text-pink-200 mt-1 font-medium tracking-wide uppercase">Resepsionis</p>
      </div>

      <!-- Menu Navigation -->
      <nav class="mt-6 px-3">
        <NuxtLink 
          to="/resepsionis" 
          class="group flex items-center px-4 py-3.5 mb-1 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-pink-800/50"
          :class="{ 'bg-gradient-to-r from-pink-600 to-rose-700 shadow-lg shadow-pink-800/50': $route.path === '/resepsionis' }"
        >
          <div class="p-2 rounded-lg mr-3 transition-all duration-300 group-hover:scale-110" :class="$route.path === '/resepsionis' ? 'bg-white/20' : 'bg-pink-800/50 group-hover:bg-pink-700'">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
          </div>
          <span class="font-medium text-sm">Dashboard</span>
          <svg v-if="$route.path === '/resepsionis'" class="h-4 w-4 ml-auto opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>
        
        <NuxtLink 
          to="/resepsionis/data-pemesanan" 
          class="group flex items-center px-4 py-3.5 mb-1 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-pink-800/50"
          :class="{ 'bg-gradient-to-r from-pink-600 to-rose-700 shadow-lg shadow-pink-800/50': $route.path.includes('data-pemesanan') }"
        >
          <div class="p-2 rounded-lg mr-3 transition-all duration-300 group-hover:scale-110" :class="$route.path.includes('data-pemesanan') ? 'bg-white/20' : 'bg-pink-800/50 group-hover:bg-pink-700'">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
          </div>
          <span class="font-medium text-sm">Data Pemesanan</span>
          <svg v-if="$route.path.includes('data-pemesanan')" class="h-4 w-4 ml-auto opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>
        
        <NuxtLink 
          to="/resepsionis/laporan" 
          class="group flex items-center px-4 py-3.5 mb-1 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-pink-800/50"
          :class="{ 'bg-gradient-to-r from-pink-600 to-rose-700 shadow-lg shadow-pink-800/50': $route.path.includes('laporan') }"
        >
          <div class="p-2 rounded-lg mr-3 transition-all duration-300 group-hover:scale-110" :class="$route.path.includes('laporan') ? 'bg-white/20' : 'bg-pink-800/50 group-hover:bg-pink-700'">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <span class="font-medium text-sm">Laporan</span>
          <svg v-if="$route.path.includes('laporan')" class="h-4 w-4 ml-auto opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>
      </nav>
      
      <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-pink-800/50">
        <button @click="handleLogout" class="flex items-center gap-3 px-4 py-3 text-rose-300 hover:bg-rose-900/20 rounded-xl transition w-full group">
          <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
          <span class="font-medium">Logout</span>
        </button>
      </div>

      <!-- Bottom decoration -->
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-yellow-400 via-pink-400 to-rose-400"></div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-72">
      <!-- Header -->
      <header class="bg-white/80 backdrop-blur-xl border-b border-pink-100/60 px-8 py-5 flex items-center justify-between sticky top-0 z-40 shadow-sm">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-600 to-rose-600 flex items-center justify-center shadow-lg shadow-pink-600/30">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-700 to-rose-700 bg-clip-text text-transparent">Profil Saya</h1>
            <p class="text-sm text-pink-500 mt-1">✨ Kelola informasi akun Anda ✨</p>
          </div>
        </div>
      </header>

      <div class="p-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- Sidebar Profile Card -->
          <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 text-center sticky top-24">
              <div class="relative inline-block mb-4">
                <div class="w-32 h-32 rounded-full mx-auto overflow-hidden border-4 border-pink-200 shadow-lg">
                  <img 
                    :key="imageKey"
                    :src="getUserFotoUrl(profileData.foto_profil)" 
                    @error="handleImageError"
                    class="w-full h-full object-cover" 
                    alt="Profile"
                  />
                </div>
                <label class="absolute bottom-1 right-1 bg-gradient-to-r from-pink-600 to-rose-600 p-2 rounded-full cursor-pointer text-white hover:from-pink-700 hover:to-rose-700 transition shadow-lg hover:shadow-xl hover:scale-110">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <input type="file" class="hidden" @change="handleFileUpload" accept="image/*" />
                </label>
              </div>
              
              <h2 class="text-xl font-bold text-pink-800">{{ profileData.name }}</h2>
              <p class="text-pink-500 text-sm mb-6">{{ profileData.email }}</p>
              
              <div class="border-t border-pink-100 pt-4 text-left space-y-3 text-sm">
                <div class="flex justify-between items-center">
                  <span class="text-pink-500">Member Sejak</span>
                  <span class="font-semibold text-pink-800">{{ memberSince }}</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-pink-500">Status</span>
                  <span class="text-emerald-600 font-semibold bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">✅ Aktif</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-pink-500">Role</span>
                  <span class="font-semibold text-pink-800 capitalize">{{ profileData.level || 'resepsionis' }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Form Section -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Informasi Pribadi -->
            <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6">
              <h3 class="text-lg font-bold text-pink-800 mb-6 flex items-center gap-2">
                <svg class="h-5 w-5 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                📝 Informasi Pribadi
              </h3>
              
              <form @submit.prevent="saveProfile" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <div>
                    <label class="block text-sm font-semibold text-pink-700 mb-2">Nama Lengkap</label>
                    <input 
                      v-model="profileData.name" 
                      type="text" 
                      class="w-full px-4 py-2.5 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition hover:border-pink-300 text-pink-800 placeholder-pink-400"
                      placeholder="Nama Lengkap"
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-pink-700 mb-2">Email</label>
                    <input 
                      v-model="profileData.email" 
                      type="email" 
                      disabled
                      class="w-full px-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl text-pink-500 cursor-not-allowed"
                    />
                    <p class="text-xs text-pink-400 mt-1">📧 Email tidak dapat diubah</p>
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-semibold text-pink-700 mb-2">📱 Nomor Telepon</label>
                  <input 
                    v-model="profileData.phone" 
                    type="tel" 
                    class="w-full px-4 py-2.5 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition hover:border-pink-300 text-pink-800 placeholder-pink-400"
                    placeholder="08xxxxxxxxxx"
                  />
                </div>

                <div>
                  <label class="block text-sm font-semibold text-pink-700 mb-2">📍 Alamat</label>
                  <textarea 
                    v-model="profileData.address" 
                    rows="3" 
                    class="w-full px-4 py-2.5 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition resize-none hover:border-pink-300 text-pink-800 placeholder-pink-400"
                    placeholder="Alamat lengkap..."
                  ></textarea>
                </div>

                <div class="flex justify-end pt-4">
                  <button 
                    type="submit" 
                    :disabled="isLoading"
                    class="px-6 py-2.5 bg-gradient-to-r from-pink-600 to-rose-600 text-white rounded-xl hover:from-pink-700 hover:to-rose-700 transition disabled:opacity-50 disabled:cursor-not-allowed font-semibold shadow-md shadow-pink-600/30 hover:shadow-lg hover:shadow-pink-600/40 hover:scale-105 flex items-center gap-2"
                  >
                    <svg v-if="isLoading" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span v-if="isLoading">💾 Menyimpan...</span>
                    <span v-else>💾 Simpan Perubahan</span>
                  </button>
                </div>
              </form>
            </div>

            <!-- Ubah Password -->
            <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6">
              <h3 class="text-lg font-bold text-pink-800 mb-6 flex items-center gap-2">
                <svg class="h-5 w-5 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                🔒 Keamanan Akun
              </h3>
              
              <form @submit.prevent="changePassword" class="space-y-5">
                <div>
                  <label class="block text-sm font-semibold text-pink-700 mb-2">Password Lama</label>
                  <input 
                    v-model="passwords.old" 
                    type="password" 
                    class="w-full px-4 py-2.5 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition hover:border-pink-300 text-pink-800 placeholder-pink-400"
                    placeholder="••••••••"
                  />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <div>
                    <label class="block text-sm font-semibold text-pink-700 mb-2">Password Baru</label>
                    <input 
                      v-model="passwords.new" 
                      type="password" 
                      class="w-full px-4 py-2.5 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition hover:border-pink-300 text-pink-800 placeholder-pink-400"
                      placeholder="••••••••"
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-pink-700 mb-2">Konfirmasi Password</label>
                    <input 
                      v-model="passwords.confirm" 
                      type="password" 
                      class="w-full px-4 py-2.5 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition hover:border-pink-300 text-pink-800 placeholder-pink-400"
                      placeholder="••••••••"
                    />
                  </div>
                </div>

                <div class="flex justify-end pt-4">
                  <button 
                    type="submit" 
                    class="px-6 py-2.5 bg-gradient-to-r from-pink-600 to-rose-600 text-white rounded-xl hover:from-pink-700 hover:to-rose-700 transition font-semibold shadow-md shadow-pink-600/30 hover:shadow-lg hover:shadow-pink-600/40 hover:scale-105"
                  >
                    🔑 Update Password
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const isLoading = ref(false)
const imageKey = ref(0)

const profileData = ref({
  name: '',
  email: '',
  phone: '',
  address: '',
  foto_profil: '',
  level: 'resepsionis'
})

const passwords = ref({
  old: '',
  new: '',
  confirm: ''
})

const memberSince = computed(() => {
  return 'April 2026'
})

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

const handleImageError = (e) => {
  const name = profileData.value.name || 'Resepsionis'
  e.target.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=db2777&color=fff&size=128&_r=${Date.now()}`
  imageKey.value = Date.now()
}

const fetchProfile = async () => {
  try {
    const token = sessionStorage.getItem('auth_token')
    const response = await $fetch('http://localhost:8000/api/resepsionis/profile', {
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
        foto_profil: response.data.foto_profil || '',
        level: response.data.level || 'resepsionis'
      }
    }
  } catch (error) {
    console.error('Gagal ambil data profil:', error)
    if (error.statusCode === 401) {
      alert('Session habis. Silakan login ulang.')
      router.push('/')
    }
  }
}

const saveProfile = async () => {
  isLoading.value = true
  try {
    const token = sessionStorage.getItem('auth_token')
    
    const response = await $fetch('http://localhost:8000/api/resepsionis/profile', {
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
  
  // Validasi ukuran file (max 2MB)
  if (file.size > 2 * 1024 * 1024) {
    alert('⚠️ Ukuran file terlalu besar. Maksimal 2MB')
    return
  }
  
  // Validasi tipe file
  const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp']
  if (!validTypes.includes(file.type)) {
    alert('❌ Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP')
    return
  }
  
  // Preview dulu
  profileData.value.foto_profil = URL.createObjectURL(file)
  
  // Upload ke server
  try {
    const token = sessionStorage.getItem('auth_token')
    const formData = new FormData()
    formData.append('_method', 'PUT')
    formData.append('foto_profil', file)
    
    console.log('Uploading file:', file.name, 'Size:', file.size)
    
    const response = await $fetch('http://localhost:8000/api/resepsionis/profile', {
      method: 'POST',
      headers: { 
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      },
      body: formData
    })
    
    if (response.success) {
      const fotoUrl = response.data.foto_profil || response.data.gambar
      if (fotoUrl) {
        sessionStorage.setItem('user_foto', fotoUrl)
      }
      alert('📸 Foto profil berhasil diupdate!')
      setTimeout(() => {
        window.location.reload()
      }, 1000)
    }
  } catch (error) {
    console.error('Upload error:', error)
    console.error('Error data:', error.data)
    console.error('Error status:', error.statusCode)
    
    let errorMsg = '❌ Gagal upload foto'
    if (error.statusCode === 422 && error.data?.errors) {
      const errors = error.data.errors
      if (errors.foto_profil) {
        errorMsg = errors.foto_profil.join('\n')
      } else {
        errorMsg = Object.values(errors).flat().join('\n')
      }
    } else if (error.statusCode === 500) {
      errorMsg = 'Server error. Pastikan folder storage/uploads/profile sudah dibuat dan memiliki permission yang benar.'
    } else if (error.data?.message) {
      errorMsg = error.data.message
    }
    
    alert(errorMsg)
  }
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
    await $fetch('http://localhost:8000/api/resepsionis/update-password', {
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

const handleLogout = () => {
  if (confirm('Apakah Anda yakin ingin logout?')) {
    sessionStorage.clear()
    router.push('/')
  }
}

onMounted(() => {
  const token = sessionStorage.getItem('auth_token')
  if (!token) {
    router.push('/')
    return
  }
  
  profileData.value.name = sessionStorage.getItem('user_name') || ''
  profileData.value.foto_profil = sessionStorage.getItem('user_foto') || ''
  fetchProfile()
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap');

* {
  font-family: 'Lora', 'Georgia', serif;
}

/* Custom scrollbar pink */
::-webkit-scrollbar {
  width: 10px;
  height: 10px;
}

::-webkit-scrollbar-track {
  background: #fce7f3;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #ec4899, #be185d);
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(180deg, #db2777, #9d174d);
}

/* Input focus animation */
input:focus, textarea:focus {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.3);
}

/* Button animation */
button {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

button:active {
  transform: translateY(0) scale(0.98);
}
</style>