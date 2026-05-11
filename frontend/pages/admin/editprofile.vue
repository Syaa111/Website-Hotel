<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-white p-6" style="font-family: 'Lora', 'Georgia', serif;">
    <!-- Bintang background berkedip -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
      <div v-for="i in 40" :key="i" class="star" :style="{
        left: Math.random() * 100 + '%',
        top: Math.random() * 100 + '%',
        animationDelay: Math.random() * 5 + 's',
        animationDuration: 2 + Math.random() * 3 + 's'
      }"></div>
    </div>

    <div class="max-w-5xl mx-auto relative z-10">
      
      <!-- Header dengan Back Button -->
      <div class="mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
          <button 
            @click="router.push('/admin')"
            class="group p-3 bg-white/80 backdrop-blur-sm rounded-xl shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 border border-pink-100"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-500 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </button>
          <div>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-pink-700 to-rose-700 bg-clip-text text-transparent">Profil Admin</h1>
            <p class="text-pink-500 mt-1 text-sm" style="font-family: 'DM Sans', sans-serif;">✨ Kelola informasi dan pengaturan akun Anda</p>
          </div>
        </div>
        <div class="hidden md:flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-xl shadow-sm border border-pink-100">
          <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse shadow-lg shadow-emerald-500/50"></div>
          <span class="text-sm font-medium text-pink-600" style="font-family: 'DM Sans', sans-serif;">Online</span>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column - Profile Card -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-2xl shadow-sm overflow-hidden sticky top-6 border border-pink-100">
            <!-- Cover Image -->
            <div class="h-32 bg-gradient-to-r from-pink-600 via-rose-500 to-pink-600 relative overflow-hidden">
              <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS1vcGFjaXR5PSIwLjEiIHN0cm9rZS13aWR0aD0iMSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNncmlkKSIvPjwvc3ZnPg==')] opacity-20"></div>
              <!-- Bintang kecil -->
              <div class="absolute top-3 right-5 text-yellow-300/60 text-xl animate-twinkle">⭐</div>
              <div class="absolute bottom-3 left-5 text-yellow-300/40 text-lg animate-twinkle" style="animation-delay: 1s;">✨</div>
            </div>
            
            <!-- Avatar -->
            <div class="px-6 relative">
              <div class="relative -mt-16 mb-4">
                <div class="w-32 h-32 rounded-2xl bg-white p-1.5 shadow-xl mx-auto transform hover:scale-105 transition-transform duration-300 border-2 border-pink-200">
                  <div class="w-full h-full rounded-xl overflow-hidden bg-gradient-to-br from-pink-600 to-rose-600 flex items-center justify-center">
                    <img
                      v-if="previewImage"
                      :src="previewImage"
                      alt="Foto Profil"
                      class="w-full h-full object-cover"
                    />
                    <div
                      v-else
                      class="w-full h-full flex items-center justify-center bg-gradient-to-br from-pink-600 to-rose-600 text-white font-bold text-5xl"
                    >
                      {{ profile.username?.charAt(0).toUpperCase() || 'A' }}
                    </div>
                  </div>
                </div>
                <div class="absolute bottom-1 right-1/2 translate-x-20 w-6 h-6 bg-emerald-500 border-4 border-white rounded-full shadow-lg shadow-emerald-500/50"></div>
              </div>

              <!-- Info -->
              <div class="text-center pb-6 border-b border-pink-100">
                <h2 class="text-2xl font-bold text-pink-800">{{ profile.username }}</h2>
                <p class="text-pink-500 text-sm mt-1" style="font-family: 'DM Sans', sans-serif;">{{ profile.email }}</p>
                <div class="flex items-center justify-center gap-2 mt-3">
                  <span class="px-3 py-1 bg-gradient-to-r from-pink-100 to-rose-100 text-pink-700 rounded-full text-xs font-bold uppercase tracking-wide border border-pink-200">
                    {{ profile.level || 'Admin' }}
                  </span>
                  <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold uppercase tracking-wide border border-emerald-200">
                    Aktif
                  </span>
                </div>
              </div>

              <!-- Stats -->
              <div class="grid grid-cols-3 gap-4 py-6 border-b border-pink-100">
                <div class="text-center">
                  <div class="text-2xl font-bold text-pink-600">12</div>
                  <div class="text-xs text-pink-400 mt-1" style="font-family: 'DM Sans', sans-serif;">📊 Login Hari Ini</div>
                </div>
                <div class="text-center border-x border-pink-100">
                  <div class="text-2xl font-bold text-pink-600">98%</div>
                  <div class="text-xs text-pink-400 mt-1" style="font-family: 'DM Sans', sans-serif;">⚡ Uptime</div>
                </div>
                <div class="text-center">
                  <div class="text-2xl font-bold text-pink-600">24/7</div>
                  <div class="text-xs text-pink-400 mt-1" style="font-family: 'DM Sans', sans-serif;">🛡️ Support</div>
                </div>
              </div>

              <!-- Quick Actions -->
              <div class="py-4 space-y-2">
                <button class="w-full px-4 py-3 bg-pink-50 hover:bg-pink-100 text-pink-700 rounded-xl font-medium transition-all duration-300 flex items-center justify-center gap-2 group border border-pink-200">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-12 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  📸 Ganti Foto
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column - Form -->
        <div class="lg:col-span-2 space-y-6">
          
          <!-- Personal Information -->
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-8">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-pink-100">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 flex items-center justify-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
              <div>
                <h3 class="text-xl font-bold text-pink-800">Informasi Pribadi</h3>
                <p class="text-sm text-pink-500" style="font-family: 'DM Sans', sans-serif;">✨ Update data personal Anda</p>
              </div>
            </div>

            <form @submit.prevent="saveProfile" class="space-y-5">
              
              <!-- Upload Foto -->
              <div class="bg-pink-50 rounded-xl p-5 border border-pink-100">
                <label class="block text-sm font-semibold text-pink-700 mb-3">📷 Foto Profil</label>
                <div class="flex items-center gap-4">
                  <div class="flex-1">
                    <input
                      type="file"
                      accept="image/*"
                      @change="handleImageUpload"
                      class="block w-full text-sm text-pink-600 file:mr-4 file:py-2.5 file:px-4 
                             file:rounded-xl file:border-0 file:text-sm file:font-semibold 
                             file:bg-gradient-to-r file:from-pink-600 file:to-rose-600 
                             file:text-white hover:file:from-pink-700 hover:file:to-rose-700 
                             file:transition-all file:cursor-pointer cursor-pointer
                             file:shadow-sm hover:file:shadow-md"
                    />
                    <p class="text-xs text-pink-400 mt-2 flex items-center gap-1" style="font-family: 'DM Sans', sans-serif;">
                      <span>💡</span>
                      Format: JPG, PNG, GIF. Maksimal 2MB
                    </p>
                  </div>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Email (READ ONLY) -->
                <div class="group">
                  <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">
                    📧 Email 
                    <span class="text-xs font-normal text-pink-400 ml-1">(Tidak dapat diubah)</span>
                  </label>
                  <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                      </svg>
                    </div>
                    <input
                      v-model="profile.email"
                      type="email"
                      readonly
                      class="w-full pl-11 pr-4 py-3 border border-pink-200 rounded-xl bg-pink-50 
                             text-pink-600 text-sm cursor-not-allowed focus:outline-none"
                      disabled
                    />
                  </div>
                </div>

                <!-- Username -->
                <div class="group">
                  <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">
                    👤 Username 
                    <span class="text-rose-500">*</span>
                  </label>
                  <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 group-focus-within:text-pink-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                      </svg>
                    </div>
                    <input
                      v-model="form.username"
                      type="text"
                      class="w-full pl-11 pr-4 py-3 border border-pink-200 rounded-xl focus:ring-2 
                             focus:ring-pink-500 focus:border-pink-500 outline-none transition-all text-sm
                             hover:border-pink-300 bg-white text-pink-800 placeholder-pink-400"
                      required
                      placeholder="Masukkan username"
                      style="font-family: 'DM Sans', sans-serif;"
                    />
                  </div>
                </div>
              </div>

              <!-- No. Telepon -->
              <div class="group">
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">📱 No. Telepon</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 group-focus-within:text-pink-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                  </div>
                  <input
                    v-model="form.no_telp"
                    type="text"
                    placeholder="0812 3456 7890"
                    class="w-full pl-11 pr-4 py-3 border border-pink-200 rounded-xl focus:ring-2 
                           focus:ring-pink-500 focus:border-pink-500 outline-none transition-all text-sm
                           hover:border-pink-300 bg-white text-pink-800 placeholder-pink-400"
                    style="font-family: 'DM Sans', sans-serif;"
                  />
                </div>
              </div>

              <!-- Alamat -->
              <div class="group">
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">📍 Alamat</label>
                <div class="relative">
                  <div class="absolute top-4 left-4 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 group-focus-within:text-pink-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                  </div>
                  <textarea
                    v-model="form.alamat"
                    rows="3"
                    placeholder="Masukkan alamat lengkap Anda..."
                    class="w-full pl-11 pr-4 py-3 border border-pink-200 rounded-xl focus:ring-2 
                           focus:ring-pink-500 focus:border-pink-500 outline-none transition-all text-sm resize-none
                           hover:border-pink-300 bg-white text-pink-800 placeholder-pink-400"
                    style="font-family: 'DM Sans', sans-serif;"
                  ></textarea>
                </div>
              </div>
            </form>
          </div>

          <!-- Security Section -->
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-8">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-pink-100">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 flex items-center justify-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <div>
                <h3 class="text-xl font-bold text-pink-800">🔒 Keamanan</h3>
                <p class="text-sm text-pink-500" style="font-family: 'DM Sans', sans-serif;">Kelola password akun Anda</p>
              </div>
            </div>

            <div class="space-y-5">
              <!-- Password Lama -->
              <div class="group">
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">🔐 Password Lama</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                  </div>
                  <input
                    :type="showOldPassword ? 'text' : 'password'"
                    v-model="profile.password"
                    readonly
                    class="w-full pl-11 pr-12 py-3 border border-pink-200 rounded-xl bg-pink-50 
                           text-pink-600 text-sm cursor-not-allowed focus:outline-none"
                  />
                  <button
                    type="button"
                    @click="showOldPassword = !showOldPassword"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-pink-400 hover:text-pink-600 transition-colors"
                  >
                    <svg v-if="!showOldPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                  </button>
                </div>
                <p class="text-xs text-pink-400 mt-2 flex items-center gap-1.5" style="font-family: 'DM Sans', sans-serif;">
                  <span>ℹ️</span>
                  Password saat ini (hanya baca)
                </p>
              </div>

              <!-- Password Baru -->
              <div class="group">
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">
                  ✨ Password Baru
                  <span class="text-xs font-normal text-pink-400 ml-1">(Opsional)</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 group-focus-within:text-pink-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                  </div>
                  <input
                    :type="showNewPassword ? 'text' : 'password'"
                    v-model="form.password"
                    placeholder="Kosongkan jika tidak ingin mengubah"
                    class="w-full pl-11 pr-12 py-3 border border-pink-200 rounded-xl focus:ring-2 
                           focus:ring-pink-500 focus:border-pink-500 outline-none transition-all text-sm
                           hover:border-pink-300 bg-white text-pink-800 placeholder-pink-400"
                    style="font-family: 'DM Sans', sans-serif;"
                  />
                  <button
                    type="button"
                    @click="showNewPassword = !showNewPassword"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-pink-400 hover:text-pink-600 transition-colors"
                  >
                    <svg v-if="!showNewPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                  </button>
                </div>
                <p class="text-xs text-pink-400 mt-2" style="font-family: 'DM Sans', sans-serif;">💡 Minimal 8 karakter untuk keamanan optimal</p>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center justify-end gap-4 pt-4">
            <button
              type="button"
              @click="router.push('/admin')"
              class="px-8 py-3.5 border-2 border-pink-300 text-pink-600 font-bold rounded-xl 
                     hover:bg-pink-50 hover:border-pink-400 transition-all duration-200 
                     focus:ring-2 focus:ring-pink-500/30"
              style="font-family: 'DM Sans', sans-serif;"
            >
              Batal
            </button>
            <button
              @click="saveProfile"
              type="submit"
              class="px-8 py-3.5 bg-gradient-to-r from-pink-600 to-rose-600 text-white font-bold rounded-xl 
                     hover:from-pink-700 hover:to-rose-700 transition-all duration-200 shadow-md hover:shadow-lg shadow-pink-500/30
                     focus:ring-4 focus:ring-pink-500/50 transform hover:-translate-y-0.5
                     flex items-center gap-2"
              style="font-family: 'DM Sans', sans-serif;"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              💾 Simpan Perubahan
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const profile = ref({
  username: '',
  email: '',
  password: '',
  level: 'admin',
  gambar: null,
  no_telp: '',
  alamat: ''
})

const form = ref({
  email: '',
  username: '',
  no_telp: '',
  alamat: '',
  password: '',
})

const imageFile = ref(null)
const showOldPassword = ref(false)
const showNewPassword = ref(false)

const previewImage = computed(() => {
  if (!profile.value.gambar) return null
  if (profile.value.gambar.startsWith('data:image/')) {
    return profile.value.gambar
  }
  return `http://localhost:8000/storage/${profile.value.gambar}`
})

const fetchProfile = async () => {
  try {
    const userId = sessionStorage.getItem('user_id')
    if (!userId) throw new Error('User ID tidak ditemukan')

    const response = await fetch(`http://localhost:8000/api/admin/${userId}`)
    if (!response.ok) throw new Error('Gagal mengambil data profil')

    const data = await response.json()
    
    profile.value = {
      username: data.username || '',
      email: data.email || '',
      password: data.password || '',
      level: data.level || 'admin',
      gambar: data.gambar || null,
      no_telp: data.no_telp || '',
      alamat: data.alamat || ''
    }
    
    form.value.email = data.email
    form.value.username = data.username
    form.value.no_telp = data.no_telp || ''
    form.value.alamat = data.alamat || ''
    form.value.password = ''
  } catch (err) {
    console.error('Gagal memuat profil:', err)
    alert('Sesi Anda telah berakhir. Silakan login ulang.')
    sessionStorage.clear()
    router.push('/')
  }
}

const handleImageUpload = (e) => {
  const file = e.target.files[0]
  if (!file) return

  imageFile.value = file

  const reader = new FileReader()
  reader.onload = (event) => {
    profile.value.gambar = event.target.result
  }
  reader.readAsDataURL(file)
}

const saveProfile = async () => {
  try {
    const userId = sessionStorage.getItem('user_id')
    if (!userId) throw new Error('User tidak terautentikasi')

    const formData = new FormData()
    formData.append('email', profile.value.email)
    formData.append('username', form.value.username)
    formData.append('no_telp', form.value.no_telp || '')
    formData.append('alamat', form.value.alamat || '')
    formData.append('level', profile.value.level || 'admin')
    formData.append('status', 'on')
    
    if (form.value.password) {
      formData.append('password', form.value.password)
    }
    
    if (imageFile.value) {
      formData.append('gambar', imageFile.value)
    }

    const response = await fetch(`http://localhost:8000/api/admin/${userId}`, {
      method: 'POST',
      body: formData,
    })

    if (!response.ok) {
      const errData = await response.json().catch(() => ({}))
      throw new Error(errData.message || 'Gagal menyimpan profil')
    }

    const updatedData = await response.json()
    
    // UPDATE sessionStorage dengan data terbaru
    if (updatedData.gambar) {
      const fotoUrl = `http://localhost:8000/storage/${updatedData.gambar}?t=${Date.now()}`
      sessionStorage.setItem('user_foto', fotoUrl)
    }
    
    if (updatedData.username) {
      sessionStorage.setItem('user_name', updatedData.username)
    }
    
    alert('✅ Profil admin berhasil diperbarui! 🎉')
    
    // Reload halaman untuk menampilkan perubahan
    window.location.href = '/admin'
    
  } catch (err) {
    console.error('Error menyimpan profil:', err)
    alert('❌ ' + (err.message || 'Terjadi kesalahan. Silakan coba lagi.'))
  }
}

onMounted(() => {
  const userId = sessionStorage.getItem('user_id')
  const role = sessionStorage.getItem('user_role')

  if (!userId || role !== 'admin') {
    alert('Akses ditolak. Halaman ini khusus untuk administrator.')
    sessionStorage.clear()
    router.push('/')
    return
  }

  fetchProfile()
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap');

* {
  font-family: 'Lora', 'Georgia', serif;
}

/* Efek bintang berkedip */
.star {
  position: absolute;
  width: 2px;
  height: 2px;
  background: #ec4899;
  border-radius: 50%;
  opacity: 0;
  animation: twinkle 3s infinite;
  box-shadow: 0 0 4px rgba(236, 72, 153, 0.8);
}

.star:nth-child(even) {
  width: 1px;
  height: 1px;
  background: #fbbf24;
}

@keyframes twinkle {
  0%, 100% {
    opacity: 0;
    transform: scale(1);
  }
  50% {
    opacity: 1;
    transform: scale(1.2);
  }
}

.animate-twinkle {
  animation: twinkle 3s infinite;
}

/* Custom scrollbar */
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

/* Input animations */
input:focus,
textarea:focus {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.3);
}

/* Button animations */
button {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

button:active {
  transform: translateY(0) scale(0.98);
}

/* Card hover effects */
.bg-white {
  transition: all 0.3s ease;
}

.bg-white:hover {
  transform: translateY(-2px);
  box-shadow: 0 20px 25px -12px rgba(236, 72, 153, 0.1);
}

/* Fade in animation */
.min-h-screen {
  animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Pulse animation */
.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}
</style>