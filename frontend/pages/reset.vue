<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-white flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden transition-all duration-500 hover:shadow-3xl hover:scale-[1.01] border border-pink-100">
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
          <div class="absolute inset-0 bg-gradient-to-br from-pink-900/80 to-rose-700/70 transition-all duration-500 group-hover:from-pink-800/70 group-hover:to-rose-600/60"></div>
          <div class="relative z-10 p-8 flex flex-col justify-center h-full text-white">
            <div class="w-16 h-16 bg-gradient-to-br from-pink-400 to-rose-600 rounded-xl flex items-center justify-center mb-6 transition-all duration-300 hover:from-pink-300 hover:to-rose-500 hover:scale-110 hover:rotate-6 shadow-lg">
              <span class="text-white font-bold text-2xl transition-transform duration-300">F</span>
            </div>
            <h1 class="text-3xl font-bold mb-2 transition-all duration-300">Flojachi</h1>
            <p class="text-pink-100 text-lg transition-all duration-300">✨ Menyediakan Berbagai Macam Jasa Untuk Anda ✨</p>
          </div>
        </div>

        <!-- Right Side - Reset Password Form -->
        <div class="md:w-3/5 p-8 flex flex-col justify-center bg-gradient-to-br from-white to-pink-50/30">
          <div class="max-w-md w-full mx-auto">
            <div class="mb-2">
              <span class="inline-block px-3 py-1 bg-pink-100 text-pink-700 text-xs font-bold rounded-full mb-3">
                🔐 Reset Password
              </span>
            </div>
            <h2 class="text-3xl font-bold text-pink-800 mb-2">Reset Password</h2>
            <p class="text-pink-500 mb-8">✨ Buat password baru untuk akun Anda</p>

            <!-- Reset Password Form -->
            <form @submit.prevent="savePassword" class="space-y-6">
              
              <!-- Email Display (Read Only) -->
              <div v-if="email" class="group">
                <label class="block text-sm font-bold text-pink-700 mb-2">📧 Email</label>
                <div class="relative">
                  <div class="w-full px-4 py-3 pl-11 border-2 border-pink-200 rounded-xl bg-pink-50/50 flex items-center gap-3">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                    <p class="text-pink-800 font-medium">{{ email }}</p>
                  </div>
                </div>
              </div>

              <!-- No Telp Display (Read Only) -->
              <div v-else-if="noTelp" class="group">
                <label class="block text-sm font-bold text-pink-700 mb-2">📱 Nomor WhatsApp</label>
                <div class="relative">
                  <div class="w-full px-4 py-3 pl-11 border-2 border-pink-200 rounded-xl bg-pink-50/50 flex items-center gap-3">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <p class="text-pink-800 font-medium">{{ noTelp }}</p>
                  </div>
                </div>
              </div>

              <!-- New Password -->
              <div class="group">
                <label class="block text-sm font-bold text-pink-700 mb-2">
                  🔒 Password Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                  <input
                    v-model="password"
                    :type="showPassword ? 'text' : 'password'"
                    placeholder="Minimal 6 karakter"
                    class="w-full px-4 py-3 pl-11 pr-11 border-2 border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all duration-300 hover:border-pink-300 text-pink-800 placeholder-pink-400"
                    required
                    minlength="5"
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                  <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-pink-400 hover:text-pink-600 transition-colors"
                  >
                    <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                  </button>
                </div>
                <p class="text-xs text-pink-400 mt-1">💡 Minimal 6 karakter untuk keamanan optimal</p>
              </div>

              <!-- Confirm Password -->
              <div class="group">
                <label class="block text-sm font-bold text-pink-700 mb-2">
                  ✅ Konfirmasi Password <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                  <input
                    v-model="passwordConfirmation"
                    type="password"
                    placeholder="Ulangi password baru"
                    class="w-full px-4 py-3 pl-11 pr-4 border-2 border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all duration-300 hover:border-pink-300 text-pink-800 placeholder-pink-400"
                    :class="{'border-rose-400 focus:ring-rose-200': passwordConfirmation && password !== passwordConfirmation, 'border-emerald-400 focus:ring-emerald-200': passwordConfirmation && password === passwordConfirmation}"
                    required
                    minlength="5"
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </div>
                <div class="flex items-center gap-2 mt-2 ml-1">
                  <svg v-if="passwordConfirmation && password !== passwordConfirmation" class="w-4 h-4 text-rose-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                  <svg v-else-if="passwordConfirmation && password === passwordConfirmation" class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <p v-if="passwordConfirmation && password !== passwordConfirmation" class="text-xs text-rose-500 font-medium">❌ Password tidak cocok</p>
                  <p v-else-if="passwordConfirmation && password === passwordConfirmation" class="text-xs text-emerald-600 font-bold">✅ Password cocok</p>
                </div>
              </div>

              <button
                type="submit"
                :disabled="loading || !isFormValid"
                class="w-full bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-bold py-3.5 px-4 rounded-xl transition-all duration-300 shadow-md shadow-pink-600/30 hover:shadow-lg hover:shadow-pink-600/40 hover:scale-[1.02] active:scale-[0.98] transform disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 flex items-center justify-center gap-2"
              >
                <svg v-if="!loading" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div v-if="loading" class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>{{ loading ? '✨ Memproses...' : '💾 Simpan Password' }}</span>
              </button>
            </form>

            <!-- Back to Login Link -->
            <div class="text-center mt-8 pt-6 border-t-2 border-pink-100">
              <NuxtLink 
                to="/" 
                class="inline-flex items-center gap-2 text-sm font-semibold text-pink-600 hover:text-pink-800 transition-all duration-300 hover:underline group"
              >
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                ↩️ Kembali ke Login
              </NuxtLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()

// Ambil email atau no_telp dari query string
const email = ref(route.query.email || '')
const noTelp = ref(route.query.no_telp || '')

const password = ref('')
const passwordConfirmation = ref('')
const showPassword = ref(false)
const loading = ref(false)

// Validasi form
const isFormValid = computed(() => {
  return password.value.length >= 5 && 
         password.value === passwordConfirmation.value
})

// Simpan password baru
const savePassword = async () => {
  // Validasi client-side
  if (!email.value && !noTelp.value) {
    alert('⚠️ Data akun tidak ditemukan. Silakan ulangi proses forgot password.')
    router.push('/forgot')
    return
  }
  
  if (password.value.length < 5) {
    alert('⚠️ Password minimal 5 karakter')
    return
  }
  
  if (password.value !== passwordConfirmation.value) {
    alert('⚠️ Konfirmasi password tidak cocok')
    return
  }

  try {
    loading.value = true

    // Payload sesuai backend: email/no_telp + password + password_confirmation
    const payload = {
      password: password.value,
      password_confirmation: passwordConfirmation.value
    }

    // Tambahkan identifier yang sesuai
    if (email.value) {
      payload.email = email.value
    }
    if (noTelp.value) {
      payload.no_telp = noTelp.value
    }

    const response = await $fetch("http://localhost:8000/api/reset-password", {
      method: "PUT",
      body: payload
    })

    if (response.success) {
      alert("✅ Password berhasil diubah! Silakan login dengan password baru.")
      router.push("/")
    }

  } catch (err) {
    console.error('Reset password error:', err)
    alert('❌ ' + (err?.data?.message || 'Gagal mengubah password. Coba lagi.'))
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

* {
  font-family: 'Poppins', sans-serif;
}

/* Custom scrollbar pink */
::-webkit-scrollbar {
  width: 8px;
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
input:focus {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.3);
}

/* Button hover effect */
button {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

button:active {
  transform: translateY(0) scale(0.98);
}
</style>