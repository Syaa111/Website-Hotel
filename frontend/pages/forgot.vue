<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-white flex items-center justify-center p-4">
    <div class="w-full max-w-3xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row border border-pink-100">

      <!-- BAGIAN KIRI: FORM -->
      <div class="w-full md:w-1/2 p-8 md:p-10 space-y-6">
        <div class="mb-2">
          <span class="inline-block px-3 py-1 bg-pink-100 text-pink-700 text-xs font-bold rounded-full mb-3">
            🔐 Reset Password
          </span>
        </div>
        <h2 class="text-3xl font-bold text-pink-800">Lupa Password?</h2>
        <p class="text-sm text-pink-500">✨ Pilih metode pengiriman OTP untuk reset password Anda</p>

        <form @submit.prevent="submitForm" class="space-y-5">
          <div>
            <label class="block text-sm font-bold text-pink-700 mb-2">📧 Email</label>
            <div class="relative">
              <input
                v-model="email"
                type="email"
                placeholder="nama@email.com"
                class="w-full px-4 py-3 border-2 border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none text-sm transition-all duration-300 hover:border-pink-300 pl-11 text-pink-800 placeholder-pink-400"
                required
              />
              <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
              </svg>
            </div>
          </div>

          <!-- Pilih Metode - SIDE BY SIDE -->
          <div>
            <label class="block text-sm font-bold text-pink-700 mb-3">📨 Kirim OTP via:</label>
            <div class="grid grid-cols-2 gap-3">
              <label class="flex items-center cursor-pointer p-3 rounded-xl border-2 border-pink-200 hover:border-pink-400 transition-all duration-300 hover:bg-pink-50">
                <input
                  type="radio"
                  v-model="metode"
                  value="email"
                  class="h-5 w-5 text-pink-600 focus:ring-pink-500 border-pink-300"
                  required
                />
                <div class="ml-2 flex items-center">
                  <span class="text-xl mr-2">📧</span>
                  <div>
                    <span class="block text-sm font-bold text-pink-800">Email</span>
                  </div>
                </div>
              </label>
              <label class="flex items-center cursor-pointer p-3 rounded-xl border-2 border-pink-200 hover:border-pink-400 transition-all duration-300 hover:bg-pink-50">
                <input
                  type="radio"
                  v-model="metode"
                  value="whatsapp"
                  class="h-5 w-5 text-pink-600 focus:ring-pink-500 border-pink-300"
                  required
                />
                <div class="ml-2 flex items-center">
                  <span class="text-xl mr-2">📱</span>
                  <div>
                    <span class="block text-sm font-bold text-pink-800">WhatsApp</span>
                  </div>
                </div>
              </label>
            </div>
            <p class="text-xs text-pink-400 mt-2">💡 Pilih salah satu metode di atas</p>
          </div>

          <!-- Input Nomor WhatsApp (muncul jika pilih WhatsApp) -->
          <div v-if="metode === 'whatsapp'" class="animate-fade-in">
            <label class="block text-sm font-bold text-pink-700 mb-2">📱 Nomor WhatsApp</label>
            <div class="relative">
              <input
                v-model="nomorHp"
                type="tel"
                placeholder="081234567890"
                class="w-full px-4 py-3 border-2 border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none text-sm transition-all duration-300 hover:border-pink-300 pl-11 text-pink-800 placeholder-pink-400"
                required
              />
              <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
              </svg>
            </div>
          </div>

          <button
            type="submit"
            class="w-full bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-bold py-3.5 px-4 rounded-xl transition-all duration-300 shadow-md shadow-pink-600/30 hover:shadow-lg hover:shadow-pink-600/40 hover:scale-[1.02] active:scale-[0.98] transform flex items-center justify-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
            </svg>
            ✨ Kirim OTP
          </button>

          <div class="text-center pt-4 border-t border-pink-100">
            <NuxtLink to="/" class="inline-flex items-center gap-2 text-sm font-semibold text-pink-600 hover:text-pink-800 transition-all duration-300 hover:underline group">
              <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              ↩️ Kembali ke Login
            </NuxtLink>
          </div>
        </form>
      </div>

      <!-- BAGIAN KANAN: TEXT CONTENT (Tanpa Gambar) -->
      <div class="hidden md:flex w-full md:w-1/2 bg-gradient-to-br from-pink-600 to-rose-700 p-10 flex items-center justify-center text-white">
        <div class="max-w-sm text-center space-y-6">
          <!-- Icon Lock -->
          <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
            <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
          </div>
          
          <!-- Heading -->
          <h3 class="text-3xl font-bold">🔒 Reset Password Anda</h3>
          
          <!-- Description -->
          <p class="text-pink-100 text-sm leading-relaxed">
            Jangan khawatir! Kami akan membantu Anda mengembalikan akses ke akun dengan mengirimkan kode OTP ke email atau WhatsApp Anda.
          </p>

          <!-- Features -->
          <div class="space-y-4 pt-4">
            <div class="flex items-center justify-center gap-3 text-sm">
              <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
              <span class="text-pink-50">🛡️ Proses Aman & Terpercaya</span>
            </div>
            
            <div class="flex items-center justify-center gap-3 text-sm">
              <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <span class="text-pink-50">⏰ Kode OTP Berlaku 10 Menit</span>
            </div>
            
            <div class="flex items-center justify-center gap-3 text-sm">
              <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <span class="text-pink-50">⚡ Proses Cepat & Mudah</span>
            </div>
          </div>

          <!-- Quote/Text Bottom -->
          <div class="pt-6 border-t border-white/20">
            <p class="text-xs text-pink-200 italic">
              "Keamanan akun Anda adalah prioritas kami" 💕
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
const router = useRouter()

const email = ref('')
const metode = ref('email')
const nomorHp = ref('')

// Reset nomor HP saat metode berubah
watch(metode, () => {
  nomorHp.value = ''
})

const submitForm = async () => {
  // Validasi nomor HP jika pilih WhatsApp
  if (metode.value === 'whatsapp') {
    if (!/^\d{10,13}$/.test(nomorHp.value.replace('0', ''))) {
      alert('❌ Nomor WhatsApp tidak valid! Format: 081234567890')
      return
    }
  }

  try {
    const payload = { email: email.value, metode: metode.value }
    if (metode.value === 'whatsapp') {
      payload.nomor_hp = nomorHp.value
    }

    const response = await $fetch("http://localhost:8000/api/forgot-password", {
      method: "POST",
      body: payload
    })

    if (response.success) {
      alert(response.message || '✅ Kode OTP berhasil dikirim!')
      router.push(`/otp?email=${email.value}`)
    } else {
      alert(response.message || '❌ Gagal mengirim OTP')
    }

  } catch (err) {
    alert(err?.data?.message || "❌ Gagal mengirim OTP!")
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

/* Custom scrollbar */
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

/* Input focus animation */
input:focus {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.3);
}

/* Button hover effect */
button {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>