<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden transition-all duration-500 hover:shadow-3xl hover:scale-[1.01]">
      <div class="flex flex-col md:flex-row">
        <!-- Left Side - Brand Section dengan Video Background -->
        <div class="md:w-2/5 relative h-64 md:h-auto group overflow-hidden">
          <video 
            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
            autoplay 
            muted 
            loop
            playsinline
          >
            <source src="/login.png" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <!-- Overlay untuk membuat teks lebih terbaca -->
          <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 to-blue-700/70 transition-all duration-500 group-hover:from-blue-800/70 group-hover:to-blue-600/60"></div>
          <div class="relative z-10 p-8 flex flex-col justify-center h-full text-white">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center mb-6 transition-all duration-300 hover:from-blue-300 hover:to-blue-500 hover:scale-110 hover:rotate-6 shadow-lg">
              <span class="text-white font-bold text-2xl transition-transform duration-300">F</span>
            </div>
            <h1 class="text-3xl font-bold mb-2 transition-all duration-300">Flojachi</h1>
            <p class="text-blue-100 text-lg transition-all duration-300">Menyediakan Berbagai Macam Kamar Untuk Anda</p>
          </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="md:w-3/5 p-8 flex flex-col justify-center bg-gradient-to-br from-white to-blue-50/30">
          <div class="max-w-md w-full mx-auto">
            <div class="mb-2">
              <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full mb-3">Selamat Datang</span>
            </div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Masuk ke Akun</h2>
            <p class="text-gray-600 mb-8">Silakan masuk untuk mengakses sistem</p>

            <!-- Role Selection -->
            <div class="mb-6">
              <label class="block text-sm font-bold text-gray-700 mb-2">Level Akses</label>
              <div class="relative">
                <select
                  v-model="role"
                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all duration-300 hover:border-blue-300 bg-white appearance-none cursor-pointer font-medium text-gray-700"
                >
                  <option value="admin">🔐 Admin</option>
                  <option value="resepsionis">🏨 Resepsionis</option>
                  <option value="tamu">👤 Tamu</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                  <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Login Form -->
            <form @submit.prevent="login" class="space-y-5">
              <div class="group">
                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <div class="relative">
                  <input
                    v-model="form.email"
                    type="email"
                    placeholder="nama@email.com"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all duration-300 hover:border-blue-300 pl-11"
                    required
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                  </svg>
                </div>
              </div>

              <div class="group">
                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <div class="relative">
                  <input
                    v-model="form.password"
                    type="password"
                    placeholder="••••••••"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all duration-300 hover:border-blue-300 pl-11"
                    required
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </div>
              </div>

              <div class="flex items-center justify-between">
                <label class="flex items-center group cursor-pointer">
                  <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 transition-all duration-300">
                  <span class="ml-2 text-sm text-gray-600 transition-all duration-300 group-hover:text-blue-700 font-medium">Ingat saya</span>
                </label>
                <NuxtLink 
                  to="/forgot" 
                  class="text-sm text-blue-600 hover:text-blue-800 font-semibold transition-all duration-300 hover:underline"
                >
                  Lupa password?
                </NuxtLink>
              </div>

              <button
                type="submit"
                :disabled="loading"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-3.5 px-4 rounded-xl transition-all duration-300 shadow-lg shadow-blue-600/30 hover:shadow-xl hover:shadow-blue-600/40 hover:scale-[1.02] active:scale-[0.98] transform disabled:opacity-70 disabled:cursor-not-allowed disabled:hover:scale-100 flex items-center justify-center gap-2"
              >
                <svg v-if="!loading" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                <div v-if="loading" class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>{{ loading ? 'Memproses...' : 'Masuk ke Akun' }}</span>
              </button>
            </form>

            <!-- Register Link (Muncul berdasarkan Role yang dipilih) -->
            
            <!-- 1. Untuk Resepsionis -->
            <div v-if="role === 'resepsionis'" class="text-center mt-8 pt-6 border-t-2 border-gray-100">
              <p class="text-sm text-gray-600 mb-3">Belum punya akun resepsionis?</p>
              <button
                @click="goToRegister"
                class="text-sm text-blue-600 hover:text-blue-800 font-bold transition-all duration-300 hover:underline hover:scale-105 transform inline-flex items-center gap-2 bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-lg"
              >
                <span>🏨</span> Daftar sebagai Resepsionis
              </button>
            </div>

            <!-- 2. Untuk Tamu -->
            <div v-if="role === 'tamu'" class="text-center mt-8 pt-6 border-t-2 border-gray-100">
              <p class="text-sm text-gray-600 mb-3">Belum punya akun?</p>
              <button
                @click="goToRegister"
                class="text-sm text-blue-600 hover:text-blue-800 font-bold transition-all duration-300 hover:underline hover:scale-105 transform inline-flex items-center gap-2 bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-lg"
              >
                <span>👤</span> Daftar akun tamu baru
              </button>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- Loading Overlay -->
    <div v-if="loading" class="fixed inset-0 bg-blue-900/50 flex items-center justify-center z-50 backdrop-blur-sm">
      <div class="bg-white rounded-2xl p-8 shadow-2xl border border-blue-200 transition-all duration-300 transform scale-100">
        <div class="flex flex-col items-center gap-4">
          <div class="relative">
            <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
            <div class="absolute inset-0 w-16 h-16 border-4 border-transparent border-t-blue-400 rounded-full animate-spin" style="animation-duration: 1.5s"></div>
          </div>
          <span class="text-gray-700 font-bold text-lg">Memproses login...</span>
          <span class="text-gray-500 text-sm">Mohon tunggu sebentar</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { useRouter } from 'vue-router'

const role = ref('admin') // Default sesuai database enum
const loading = ref(false)
const form = reactive({
  email: '',
  password: ''
})

const router = useRouter()

// Reset form saat role berubah
watch(role, () => {
  form.email = ''
  form.password = ''
})

const login = async () => {
  try {
    loading.value = true
    
    const response = await $fetch('http://localhost:8000/api/login', {
      method: 'POST',
      body: {
        email: form.email,
        password: form.password,
        level: role.value
      }
    })

    // Simpan data user ke sessionStorage
    const userData = response.admin || response.user || response.data
    sessionStorage.setItem('auth_token', response.token)
    sessionStorage.setItem('user_id', userData.id)
    sessionStorage.setItem('user_role', userData.level)
    sessionStorage.setItem('user_name', userData.username)
    sessionStorage.setItem('user_email', userData.email)
    sessionStorage.setItem('user_foto', userData.gambar || '')

    // Redirect sesuai role dari database
    if (userData.level === 'admin') {
      router.push('/admin/')
    } else if (userData.level === 'resepsionis') {
      router.push('/resepsionis')
    } else if (userData.level === 'tamu') {
      router.push('/tamu')
    }

  } catch (err) {
    alert(err?.data?.message || 'Login gagal!')
  } finally {
    loading.value = false
  }
}

// ✅ Navigasi ke halaman register sesuai role
const goToRegister = () => {
  if (role.value === 'tamu') {
    router.push('/register')
  } else if (role.value === 'resepsionis') {
    router.push('/register_resepsionis')
  }
}
</script>