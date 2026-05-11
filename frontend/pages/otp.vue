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
            <p class="text-pink-100 text-lg transition-all duration-300">✨ Menyediakan Berbagai Macam Kamar Untuk Anda ✨</p>
          </div>
        </div>

        <!-- Right Side - Verify OTP Form -->
        <div class="md:w-3/5 p-8 flex flex-col justify-center bg-gradient-to-br from-white to-pink-50/30">
          <div class="max-w-md w-full mx-auto">
            <div class="mb-2">
              <span class="inline-block px-3 py-1 bg-pink-100 text-pink-700 text-xs font-bold rounded-full mb-3">
                🔐 Verifikasi OTP
              </span>
            </div>
            <h2 class="text-3xl font-bold text-pink-800 mb-2">Verifikasi OTP</h2>
            <p class="text-pink-500 mb-8">✨ Masukkan kode OTP yang telah dikirim ke email atau WhatsApp Anda</p>

            <!-- Verify OTP Form -->
            <form @submit.prevent="verifyOtp" class="space-y-6">
              <!-- Email or No Telp Display -->
              <div class="group">
                <label class="block text-sm font-bold text-pink-700 mb-2">
                  {{ identifierType === 'email' ? '📧 Email' : '📱 Nomor WhatsApp' }}
                </label>
                <div class="relative">
                  <div class="w-full px-4 py-3 border-2 border-pink-200 rounded-xl bg-pink-50/50 flex items-center gap-3">
                    <svg v-if="identifierType === 'email'" class="w-5 h-5 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                    <svg v-else class="w-5 h-5 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <p class="text-pink-800 font-medium">{{ identifier }}</p>
                  </div>
                </div>
              </div>

              <!-- OTP Input - 6 Digit Boxes -->
              <div class="group">
                <label class="block text-sm font-bold text-pink-700 mb-2">
                  🔑 Kode OTP <span class="text-rose-500">*</span>
                </label>
                <div class="flex justify-center gap-2 mb-3">
                  <input
                    v-for="(digit, index) in otpDigits"
                    :key="index"
                    ref="otpInputs"
                    v-model="otpDigits[index]"
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    class="w-12 h-14 text-center text-2xl font-bold border-2 border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all duration-300 hover:border-pink-400 text-pink-800"
                    :class="{'border-pink-500 ring-2 ring-pink-200': digit}"
                    @input="handleOtpInput($event, index)"
                    @keydown="handleOtpKeydown($event, index)"
                    @paste="handleOtpPaste"
                    :disabled="loading"
                  />
                </div>
                <p class="text-xs text-pink-500 mt-2 flex items-center gap-1">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  💡 Cek email atau WhatsApp Anda
                </p>
              </div>

              <!-- Auto-verify Button -->
              <button
                type="submit"
                :disabled="loading || !isOtpComplete"
                class="w-full bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-bold py-3.5 px-4 rounded-xl transition-all duration-300 shadow-md shadow-pink-600/30 hover:shadow-lg hover:shadow-pink-600/40 hover:scale-[1.02] active:scale-[0.98] transform disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 flex items-center justify-center gap-2"
              >
                <svg v-if="!loading" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div v-if="loading" class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span>{{ loading ? '✨ Memverifikasi...' : '✅ Verifikasi OTP' }}</span>
              </button>

              <!-- Resend OTP Button -->
              <button
                type="button"
                @click="resendOtp"
                :disabled="loading"
                class="w-full bg-pink-100 hover:bg-pink-200 text-pink-700 font-bold py-3 px-4 rounded-xl transition-all duration-300 hover:shadow-md disabled:opacity-50 flex items-center justify-center gap-2"
              >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                📨 Kirim Ulang OTP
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

    <!-- Loading Overlay -->
    <div v-if="loading" class="fixed inset-0 bg-pink-900/50 flex items-center justify-center z-50 backdrop-blur-sm">
      <div class="bg-white rounded-2xl p-8 shadow-2xl border-2 border-pink-200 transition-all duration-300 transform scale-100">
        <div class="flex flex-col items-center gap-4">
          <div class="relative">
            <div class="w-16 h-16 border-4 border-pink-200 border-t-pink-600 rounded-full animate-spin"></div>
            <div class="absolute inset-0 w-16 h-16 border-4 border-transparent border-t-rose-400 rounded-full animate-spin" style="animation-duration: 1.5s"></div>
          </div>
          <span class="text-pink-800 font-bold text-lg">✨ Memverifikasi OTP...</span>
          <span class="text-pink-500 text-sm">🌸 Mohon tunggu sebentar</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

// Ambil identifier (email atau no_telp) dari query string
const email = ref(route.query.email || '')
const noTelp = ref(route.query.no_telp || '')

// Computed untuk identifier yang ditampilkan
const identifier = computed(() => email.value || noTelp.value)
const identifierType = computed(() => email.value ? 'email' : 'no_telp')

// OTP state - 6 digit terpisah
const otpDigits = ref(['', '', '', '', '', ''])
const otpInputs = ref([])
const loading = ref(false)
const hasAutoVerified = ref(false) // Flag untuk mencegah auto-verify berulang

// Computed untuk OTP lengkap
const otp = computed(() => otpDigits.value.join(''))
const isOtpComplete = computed(() => otpDigits.value.every(digit => digit !== ''))

// Redirect ke /forgot jika tidak ada data
onMounted(() => {
  if (!email.value && !noTelp.value) {
    router.push('/forgot')
  }
  // Focus ke input pertama saat component mounted
  nextTick(() => {
    if (otpInputs.value[0]) {
      otpInputs.value[0].focus()
    }
  })
})

// Watch untuk auto-verify saat OTP lengkap
watch(isOtpComplete, async (isComplete) => {
  if (isComplete && !loading.value && !hasAutoVerified.value) {
    hasAutoVerified.value = true
    // Tunggu sebentar agar UI update dulu
    await nextTick()
    setTimeout(() => {
      verifyOtp()
    }, 300)
  }
})

// Handle input OTP
const handleOtpInput = (event, index) => {
  const value = event.target.value
  
  // Hanya izinkan angka
  if (!/^\d*$/.test(value)) {
    otpDigits.value[index] = ''
    return
  }
  
  // Ambil digit terakhir jika ada lebih dari 1 karakter
  otpDigits.value[index] = value.slice(-1)
  
  // Reset flag jika ada digit yang dihapus
  if (!otpDigits.value[index]) {
    hasAutoVerified.value = false
  }
  
  // Auto focus ke input berikutnya jika ada
  if (otpDigits.value[index] && index < 5) {
    nextTick(() => {
      if (otpInputs.value[index + 1]) {
        otpInputs.value[index + 1].focus()
      }
    })
  }
}

// Handle keyboard navigation
const handleOtpKeydown = (event, index) => {
  // Backspace - pindah ke input sebelumnya
  if (event.key === 'Backspace' && !otpDigits.value[index] && index > 0) {
    hasAutoVerified.value = false
    nextTick(() => {
      if (otpInputs.value[index - 1]) {
        otpInputs.value[index - 1].focus()
      }
    })
  }
  
  // Arrow Left - pindah ke input sebelumnya
  if (event.key === 'ArrowLeft' && index > 0) {
    nextTick(() => {
      if (otpInputs.value[index - 1]) {
        otpInputs.value[index - 1].focus()
      }
    })
  }
  
  // Arrow Right - pindah ke input berikutnya
  if (event.key === 'ArrowRight' && index < 5) {
    nextTick(() => {
      if (otpInputs.value[index + 1]) {
        otpInputs.value[index + 1].focus()
      }
    })
  }
}

// Handle paste OTP
const handleOtpPaste = (event) => {
  event.preventDefault()
  const pastedData = event.clipboardData.getData('text').slice(0, 6)
  
  // Hanya izinkan angka
  if (!/^\d+$/.test(pastedData)) {
    return
  }
  
  // Reset flag
  hasAutoVerified.value = false
  
  // Isi setiap digit
  pastedData.split('').forEach((digit, index) => {
    if (index < 6) {
      otpDigits.value[index] = digit
    }
  })
  
  // Focus ke input terakhir yang terisi atau input ke-6
  nextTick(() => {
    const lastFilledIndex = Math.min(pastedData.length - 1, 5)
    if (otpInputs.value[lastFilledIndex]) {
      otpInputs.value[lastFilledIndex].focus()
    }
  })
}

// Verify OTP
const verifyOtp = async () => {
  // Validasi client-side
  if (!identifier.value) {
    alert('⚠️ Data akun tidak ditemukan. Silakan ulangi proses forgot password.')
    router.push('/forgot')
    return
  }
  
  if (otp.value.length !== 6) {
    alert('⚠️ Kode OTP harus 6 digit')
    return
  }

  try {
    loading.value = true

    // Payload sesuai backend: email/no_telp + otp
    const payload = {
      otp: otp.value
    }
    
    if (email.value) {
      payload.email = email.value
    }
    if (noTelp.value) {
      payload.no_telp = noTelp.value
    }

    const response = await $fetch("http://localhost:8000/api/verify-otp", {
      method: "POST",
      body: payload
    })

    if (response.success) {
      // Redirect ke reset-password dengan parameter
      const query = {
        ...(email.value && { email: email.value }),
        ...(noTelp.value && { no_telp: noTelp.value })
      }
      
      router.push({
        path: '/reset',
        query: query
      })
    }

  } catch (err) {
    console.error('Verify OTP error:', err)
    
    // Handle OTP invalid/expired
    if (err?.data?.message?.includes('OTP')) {
      alert('❌ ' + err.data.message + '\n\n💡 Silakan minta kode OTP baru.')
    } else {
      alert('❌ ' + (err?.data?.message || 'Gagal memverifikasi OTP. Coba lagi.'))
    }
    
    // Reset flag agar bisa verifikasi ulang
    hasAutoVerified.value = false
  } finally {
    loading.value = false
  }
}

// Resend OTP
const resendOtp = async () => {
  if (!identifier.value) {
    alert('⚠️ Data akun tidak ditemukan.')
    return
  }

  try {
    loading.value = true

    // Payload sama seperti forgot-password
    const payload = {
      metode: identifierType.value === 'email' ? 'email' : 'whatsapp'
    }
    
    if (email.value) {
      payload.email = email.value
    }
    if (noTelp.value) {
      payload.no_telp = noTelp.value
    }

    await $fetch("http://localhost:8000/api/forgot-password", {
      method: "POST",
      body: payload
    })

    // Reset OTP digits dan flag
    otpDigits.value = ['', '', '', '', '', '']
    hasAutoVerified.value = false
    
    alert("✅ OTP berhasil dikirim ulang! Cek email atau WhatsApp Anda.")

  } catch (err) {
    console.error('Resend OTP error:', err)
    alert('❌ ' + (err?.data?.message || 'Gagal mengirim ulang OTP!'))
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

/* OTP Box styling */
input[type="text"] {
  font-feature-settings: "tnum";
  font-variant-numeric: tabular-nums;
}
</style>