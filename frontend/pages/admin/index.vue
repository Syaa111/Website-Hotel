<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-white flex" style="font-family: 'Lora', 'Georgia', serif;">
    <!-- Bintang background berkedip warna-warni -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
      <div v-for="i in 50" :key="i" class="star" :style="{
        left: Math.random() * 100 + '%',
        top: Math.random() * 100 + '%',
        animationDelay: Math.random() * 5 + 's',
        animationDuration: 2 + Math.random() * 3 + 's'
      }"></div>
    </div>

    <!-- SIDEBAR -->
    <aside class="w-72 bg-gradient-to-b from-pink-900 via-rose-800 to-pink-900 min-h-screen text-white fixed left-0 top-0 z-30 shadow-2xl">
      <!-- Profile Section -->
      <div class="p-8 text-center border-b border-pink-700/50 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-pink-600/20 to-transparent pointer-events-none"></div>
        <div class="absolute top-2 left-2 text-yellow-300/40 text-xs animate-twinkle">✦</div>
        <div class="absolute top-10 right-3 text-yellow-300/30 text-sm animate-twinkle" style="animation-delay: 1s;">✧</div>
        <div class="absolute bottom-20 left-4 text-yellow-300/30 text-xs animate-twinkle" style="animation-delay: 2s;">✦</div>
        <div class="absolute top-1/2 right-1 text-yellow-300/20 text-xs animate-twinkle" style="animation-delay: 1.5s;">⭐</div>
        <div class="relative">
          <div class="mb-4 inline-block p-1 rounded-full bg-gradient-to-r from-yellow-400 to-pink-400 shadow-lg shadow-pink-500/50">
            <img 
              :key="imageKey"
              :src="user.foto_profil" 
              @error="handleImageError"
              alt="Administrator" 
              class="h-24 w-24 rounded-full border-4 border-pink-900 object-cover shadow-xl"
            />
          </div>
          <div class="absolute bottom-4 right-1/4 w-4 h-4 bg-green-500 border-4 border-pink-900 rounded-full shadow-lg shadow-green-500/50"></div>
        </div>
        <h3 class="font-bold text-xl mt-3 bg-gradient-to-r from-white to-pink-200 bg-clip-text text-transparent">{{ user.name }}</h3>
        <p class="text-xs text-pink-200 mt-1 font-medium tracking-wide uppercase" style="font-family: 'DM Sans', sans-serif;">{{ user.role }}</p>
      </div>

      <!-- Menu Navigation -->
      <nav class="mt-6 px-3">
        <NuxtLink 
          to="/admin/" 
          class="group flex items-center px-4 py-3.5 mb-1 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-pink-800/50"
          :class="{ 'bg-gradient-to-r from-pink-600 to-rose-700 shadow-lg shadow-pink-800/50': $route.path === '/admin/' || $route.path.includes('user-management') }"
        >
          <div class="p-2 rounded-lg mr-3 transition-all duration-300 group-hover:scale-110" :class="$route.path === '/admin/' || $route.path.includes('user-management') ? 'bg-white/20' : 'bg-pink-800/50 group-hover:bg-pink-700'">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
          <span class="font-medium text-sm" style="font-family: 'DM Sans', sans-serif;">User Management</span>
          <svg v-if="$route.path === '/admin/' || $route.path.includes('user-management')" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-auto opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>

        <NuxtLink 
          to="/admin/room-management" 
          class="group flex items-center px-4 py-3.5 mb-1 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-pink-800/50"
          :class="{ 'bg-gradient-to-r from-pink-600 to-rose-700 shadow-lg shadow-pink-800/50': $route.path.includes('room-management') }"
        >
          <div class="p-2 rounded-lg mr-3 transition-all duration-300 group-hover:scale-110" :class="$route.path.includes('room-management') ? 'bg-white/20' : 'bg-pink-800/50 group-hover:bg-pink-700'">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
            </svg>
          </div>
          <span class="font-medium text-sm" style="font-family: 'DM Sans', sans-serif;">Room Management</span>
          <svg v-if="$route.path.includes('room-management')" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-auto opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>

        <NuxtLink 
          to="/admin/room-type-management" 
          class="group flex items-center px-4 py-3.5 mb-1 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-pink-800/50"
          :class="{ 'bg-gradient-to-r from-pink-600 to-rose-700 shadow-lg shadow-pink-800/50': $route.path.includes('room-type-management') }"
        >
          <div class="p-2 rounded-lg mr-3 transition-all duration-300 group-hover:scale-110" :class="$route.path.includes('room-type-management') ? 'bg-white/20' : 'bg-pink-800/50 group-hover:bg-pink-700'">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
          </div>
          <span class="font-medium text-sm" style="font-family: 'DM Sans', sans-serif;">Room Type</span>
          <svg v-if="$route.path.includes('room-type-management')" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-auto opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>

        <NuxtLink 
          to="/admin/laporan" 
          class="group flex items-center px-4 py-3.5 mb-1 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-pink-800/50"
          :class="{ 'bg-gradient-to-r from-pink-600 to-rose-700 shadow-lg shadow-pink-800/50': $route.path.includes('laporan') }"
        >
          <div class="p-2 rounded-lg mr-3 transition-all duration-300 group-hover:scale-110" :class="$route.path.includes('laporan') ? 'bg-white/20' : 'bg-pink-800/50 group-hover:bg-pink-700'">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <span class="font-medium text-sm" style="font-family: 'DM Sans', sans-serif;">Laporan</span>
          <svg v-if="$route.path.includes('laporan')" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-auto opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>
      </nav>

      <!-- Bottom decoration -->
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-yellow-400 via-pink-400 to-rose-400"></div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 ml-72 relative z-10">
      <!-- HEADER -->
      <header class="bg-white/80 backdrop-blur-xl border-b border-pink-100/60 px-8 py-5 flex items-center justify-between sticky top-0 z-40 shadow-sm">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-600 to-rose-600 flex items-center justify-center shadow-lg shadow-pink-600/30">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-700 to-rose-700 bg-clip-text text-transparent">Persetujuan Akun Resepsionis</h1>
            <p class="text-sm text-pink-500" style="font-family: 'DM Sans', sans-serif;">✨ Kelola dan kelola akun resepsionis hotel ✨</p>
          </div>
        </div>
        
        <div class="flex items-center space-x-4">
          <NotificationBell />

          <div class="relative">
            <button 
              @click="showDropdown = !showDropdown" 
              class="flex items-center space-x-3 bg-white border border-pink-100 px-4 py-2.5 rounded-xl hover:bg-pink-50 hover:border-pink-200 hover:shadow-md transition-all duration-300 group"
            >
              <div class="text-right hidden sm:block">
                <p class="text-sm font-semibold text-pink-700 group-hover:text-pink-600 transition-colors">{{ user.name }}</p>
                <p class="text-xs text-pink-400" style="font-family: 'DM Sans', sans-serif;">Administrator</p>
              </div>
              <div class="relative">
                <img 
                  :key="imageKey + 'header'"
                  :src="user.foto_profil" 
                  @error="handleImageError"
                  alt="Profile" 
                  class="h-10 w-10 rounded-xl border-2 border-pink-200 object-cover shadow-sm group-hover:border-pink-400 transition-colors" 
                />
                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></div>
              </div>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-pink-400 group-hover:text-pink-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            
            <div v-if="showDropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-pink-100 py-2 z-50 overflow-hidden animate-fade-in">
              <div class="px-4 py-3 border-b border-pink-50 bg-gradient-to-r from-pink-50/50 to-transparent">
                <p class="text-sm font-semibold text-pink-700" style="font-family: 'DM Sans', sans-serif;">Menu Akun</p>
              </div>
              <NuxtLink 
                to="/admin/editprofile" 
                class="flex items-center px-4 py-3 text-sm text-pink-600 hover:bg-pink-50 hover:text-pink-700 transition-colors duration-300 group"
                style="font-family: 'DM Sans', sans-serif;"
                @click="showDropdown = false"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-pink-400 group-hover:text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Profil
              </NuxtLink>
              <hr class="my-2 border-pink-50" />
              <button 
                @click="logout; showDropdown = false" 
                class="flex items-center w-full px-4 py-3 text-sm text-red-500 hover:bg-red-50 transition-colors duration-200 group"
                style="font-family: 'DM Sans', sans-serif;"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-red-400 group-hover:text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Log Out
              </button>
            </div>
          </div>
        </div>
      </header>

      <!-- MAIN CONTENT -->
      <main class="p-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-pink-200 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute -top-4 -right-4 text-pink-200 text-4xl animate-twinkle">✦</div>
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1" style="font-family: 'DM Sans', sans-serif;">Menunggu Persetujuan</p>
                <p class="text-3xl font-bold text-pink-700 group-hover:scale-110 transition-transform origin-left">{{ pendingCount }}</p>
                <p class="text-xs text-amber-500 mt-2 font-medium">Perlu tindakan ⭐</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-pink-100 to-rose-100 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-amber-400 to-pink-400 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
          
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-pink-200 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute -top-4 -right-4 text-pink-200 text-4xl animate-twinkle" style="animation-delay: 1s;">✧</div>
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1" style="font-family: 'DM Sans', sans-serif;">Aktif</p>
                <p class="text-3xl font-bold text-pink-700 group-hover:scale-110 transition-transform origin-left">{{ activeCount }}</p>
                <p class="text-xs text-green-500 mt-2 font-medium">Sedang berjalan ✨</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-green-100 to-emerald-100 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-green-400 to-pink-400 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
          
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-pink-200 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute -top-4 -right-4 text-pink-200 text-4xl animate-twinkle" style="animation-delay: 2s;">⭐</div>
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1" style="font-family: 'DM Sans', sans-serif;">Diblokir</p>
                <p class="text-3xl font-bold text-pink-700 group-hover:scale-110 transition-transform origin-left">{{ blockedCount }}</p>
                <p class="text-xs text-red-500 mt-2 font-medium">Non-aktif</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-red-100 to-rose-100 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-red-400 to-pink-400 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
        </div>

        <div class="flex items-center justify-between mb-6">
          <h2 class="text-2xl font-bold text-pink-800 flex items-center">
            <span class="w-1 h-8 bg-gradient-to-b from-pink-500 to-rose-500 rounded-full mr-3"></span>
            Daftar Resepsionis
            <span class="ml-3 text-pink-400 animate-twinkle">⭐</span>
          </h2>
          <div class="flex items-center space-x-2 text-sm">
            <span class="px-3 py-1 bg-pink-100 text-pink-600 rounded-full font-medium border border-pink-200" style="font-family: 'DM Sans', sans-serif;">{{ resepsionisList.length }} Total</span>
          </div>
        </div>

        <div v-if="loading" class="bg-white rounded-2xl shadow-sm border border-pink-100 p-12 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-pink-100 mb-4">
            <div class="animate-spin rounded-full h-8 w-8 border-4 border-pink-500 border-t-transparent"></div>
          </div>
          <p class="text-pink-500 font-medium" style="font-family: 'DM Sans', sans-serif;">Memuat data resepsionis...</p>
        </div>

        <div v-else class="bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-gradient-to-r from-pink-50 to-rose-50 border-b border-pink-100">
                <tr>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider" style="font-family: 'DM Sans', sans-serif;">Foto</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider" style="font-family: 'DM Sans', sans-serif;">Email</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider" style="font-family: 'DM Sans', sans-serif;">Username</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider" style="font-family: 'DM Sans', sans-serif;">No. Telp</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider" style="font-family: 'DM Sans', sans-serif;">Status</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider" style="font-family: 'DM Sans', sans-serif;">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-pink-50">
                <tr v-for="resepsionis in resepsionisList" :key="resepsionis.id" class="hover:bg-pink-50/50 transition-all duration-300 group">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="relative">
                      <img :src="getFotoUrl(resepsionis.gambar)" @error="handleImageError" alt="Foto" class="h-12 w-12 rounded-xl object-cover border-2 border-pink-200 group-hover:border-pink-400 transition-colors shadow-sm" />
                      <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white" :class="resepsionis.status === 'on' ? 'bg-green-500 shadow-lg shadow-green-500/50' : resepsionis.status === 'off' ? 'bg-yellow-500 shadow-lg shadow-yellow-500/50' : 'bg-red-500 shadow-lg shadow-red-500/50'"></div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-pink-600" style="font-family: 'DM Sans', sans-serif;">{{ resepsionis.email }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold text-pink-800">{{ resepsionis.username }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-pink-500" style="font-family: 'DM Sans', sans-serif;">{{ resepsionis.no_telp || '-' }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span v-if="resepsionis.status === 'on'" class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-green-100 text-green-700 border border-green-200">
                      <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                      Aktif
                    </span>
                    <span v-else-if="resepsionis.status === 'off'" class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700 border border-yellow-200">
                      <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-2"></span>
                      Menunggu
                    </span>
                    <span v-else-if="resepsionis.status === 'blokir'" class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-700 border border-red-200">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                      </svg>
                      Diblokir
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center space-x-2">
                      <button @click="showEditModal(resepsionis)" class="p-2 bg-pink-100 text-pink-600 rounded-lg text-xs font-medium hover:bg-pink-200 hover:text-pink-700 hover:scale-110 transition-all duration-300" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                      </button>
                      <button v-if="resepsionis.status === 'off'" @click="approveResepsionis(resepsionis)" class="p-2 bg-green-100 text-green-600 rounded-lg text-xs font-medium hover:bg-green-200 hover:text-green-700 hover:scale-110 transition-all duration-300" title="Aktifkan">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 6a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                      </button>
                      <button v-if="resepsionis.status === 'on'" @click="toggleStatus(resepsionis, 'off')" class="p-2 bg-yellow-100 text-yellow-600 rounded-lg text-xs font-medium hover:bg-yellow-200 hover:text-yellow-700 hover:scale-110 transition-all duration-300" title="Nonaktifkan">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                      </button>
                      <button v-if="resepsionis.status === 'blokir'" @click="unblockResepsionis(resepsionis)" class="p-2 bg-orange-100 text-orange-600 rounded-lg text-xs font-medium hover:bg-orange-200 hover:text-orange-700 hover:scale-110 transition-all duration-300" title="Buka Blokir">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                        </svg>
                      </button>
                      <button @click="showDeleteModal(resepsionis)" class="p-2 bg-red-100 text-red-600 rounded-lg text-xs font-medium hover:bg-red-200 hover:text-red-700 hover:scale-110 transition-all duration-300" title="Hapus">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div v-if="resepsionisList.length === 0" class="text-center py-16">
            <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <p class="text-pink-600 font-medium" style="font-family: 'DM Sans', sans-serif;">Tidak ada data resepsionis</p>
            <p class="text-sm text-pink-400 mt-1" style="font-family: 'DM Sans', sans-serif;">Data akan muncul setelah ada pendaftaran</p>
          </div>
        </div>
      </main>
    </div>

    <!-- Edit Modal -->
    <Teleport to="body">
      <div v-if="showEdit" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 overflow-y-auto p-4" @click.self="showEdit = false">
        <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl overflow-hidden animate-scale-in border border-pink-100">
          <div class="flex justify-between items-center p-6 border-b border-pink-100 bg-gradient-to-r from-pink-50 to-rose-50">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-600 to-rose-600 flex items-center justify-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </div>
              <h3 class="text-xl font-bold text-pink-800">Edit Resepsionis</h3>
            </div>
            <button @click="showEdit = false" class="p-2 rounded-xl hover:bg-pink-100 hover:scale-110 transition-all duration-300 text-pink-400 hover:text-pink-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          
          <div class="p-6 max-h-[70vh] overflow-y-auto">
            <div class="space-y-5">
              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">Ganti Foto Profil <span class="text-pink-400 font-normal">(optional)</span></label>
                <div class="flex items-center space-x-4">
                  <img :src="getFotoUrl(selectedResepsionis?.gambar)" class="h-16 w-16 rounded-xl object-cover border-2 border-pink-200" />
                  <input type="file" accept="image/*" @change="handleImageUpload" class="flex-1 block text-sm text-pink-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-pink-100 file:text-pink-600 hover:file:bg-pink-200 transition-colors duration-300 file:cursor-pointer cursor-pointer bg-pink-50 border border-pink-200 rounded-xl p-1.5" />
                </div>
              </div>
              
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">Email <span class="text-red-500">*</span></label>
                  <div class="relative">
                    <input v-model="editForm.email" type="email" class="w-full pl-10 pr-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all duration-300 text-pink-800 placeholder-pink-400" />
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">Username <span class="text-red-500">*</span></label>
                  <div class="relative">
                    <input v-model="editForm.username" type="text" class="w-full pl-10 pr-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all duration-300 text-pink-800 placeholder-pink-400" />
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                  </div>
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">No. Telepon</label>
                  <div class="relative">
                    <input v-model="editForm.no_telp" type="text" class="w-full pl-10 pr-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all duration-300 text-pink-800 placeholder-pink-400" />
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">Status</label>
                  <div class="flex items-center space-x-3">
                    <label class="flex-1 cursor-pointer">
                      <input v-model="editForm.status" type="radio" value="on" class="peer sr-only" />
                      <div class="text-center py-2.5 rounded-xl border-2 border-pink-200 text-sm font-medium text-pink-600 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-600 hover:border-pink-300 transition-all">Aktif</div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                      <input v-model="editForm.status" type="radio" value="off" class="peer sr-only" />
                      <div class="text-center py-2.5 rounded-xl border-2 border-pink-200 text-sm font-medium text-pink-600 peer-checked:border-yellow-500 peer-checked:bg-yellow-50 peer-checked:text-yellow-600 hover:border-pink-300 transition-all">Nonaktif</div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                      <input v-model="editForm.status" type="radio" value="blokir" class="peer sr-only" />
                      <div class="text-center py-2.5 rounded-xl border-2 border-pink-200 text-sm font-medium text-pink-600 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-600 hover:border-pink-300 transition-all">Blokir</div>
                    </label>
                  </div>
                </div>
              </div>

              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">Alamat</label>
                <div class="relative">
                  <textarea v-model="editForm.alamat" rows="3" class="w-full px-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all duration-300 text-pink-800 placeholder-pink-400 resize-none"></textarea>
                </div>
              </div>

              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">Reset Password <span class="text-pink-400 font-normal text-xs">(kosongkan jika tidak diubah)</span></label>
                <div class="relative">
                  <input v-model="editForm.password" type="password" class="w-full pl-10 pr-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all duration-300 text-pink-800 placeholder-pink-400" placeholder="••••••••" />
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
          
          <div class="flex space-x-3 p-6 border-t border-pink-100 bg-gradient-to-r from-pink-50 to-rose-50">
            <button @click="showEdit = false" class="flex-1 px-4 py-2.5 bg-pink-100 text-pink-600 rounded-xl text-sm font-semibold hover:bg-pink-200 hover:scale-[1.02] transition-all duration-300" style="font-family: 'DM Sans', sans-serif;">Batal</button>
            <button @click="saveEdit" :disabled="saving" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-pink-600 to-rose-600 text-white rounded-xl text-sm font-semibold hover:from-pink-700 hover:to-rose-700 hover:scale-[1.02] hover:shadow-lg hover:shadow-pink-500/30 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 flex items-center justify-center space-x-2" style="font-family: 'DM Sans', sans-serif;">
              <svg v-if="saving" xmlns="http://www.w3.org/2000/svg" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>{{ saving ? 'Menyimpan...' : 'Simpan Perubahan' }}</span>
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Delete Confirmation Modal -->
    <Teleport to="body">
      <div v-if="showDelete" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="showDelete = false">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-2xl animate-scale-in border border-pink-100">
          <div class="text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-red-100 to-rose-100 rounded-full flex items-center justify-center mx-auto mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-pink-800 mb-2">Hapus Resepsionis?</h3>
            <p class="text-pink-500 mb-6" style="font-family: 'DM Sans', sans-serif;">Apakah Anda yakin ingin menghapus resepsionis ini? Tindakan ini tidak dapat dibatalkan.</p>
            
            <div class="bg-pink-50 rounded-xl p-4 mb-6 border border-pink-100">
              <div class="flex items-center space-x-3 mb-2">
                <img :src="getFotoUrl(selectedResepsionis?.gambar)" class="h-10 w-10 rounded-lg object-cover border border-pink-200" />
                <div class="text-left">
                  <p class="text-sm font-semibold text-pink-800">{{ selectedResepsionis?.username }}</p>
                  <p class="text-xs text-pink-500" style="font-family: 'DM Sans', sans-serif;">{{ selectedResepsionis?.email }}</p>
                </div>
              </div>
            </div>
            
            <div class="flex items-center justify-center space-x-2 text-sm text-red-600 bg-red-50 px-4 py-2 rounded-lg mb-6 border border-red-200">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
              <span class="font-semibold" style="font-family: 'DM Sans', sans-serif;">Data yang dihapus tidak dapat dikembalikan!</span>
            </div>
          </div>
          <div class="flex space-x-3">
            <button @click="showDelete = false" class="flex-1 px-4 py-2.5 bg-pink-100 text-pink-600 rounded-xl text-sm font-semibold hover:bg-pink-200 hover:scale-[1.02] transition-all duration-300" style="font-family: 'DM Sans', sans-serif;">Batal</button>
            <button @click="deleteResepsionis(selectedResepsionis)" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-red-600 to-rose-600 text-white rounded-xl text-sm font-semibold hover:from-red-700 hover:to-rose-700 hover:scale-[1.02] hover:shadow-lg hover:shadow-red-500/30 transition-all duration-300" style="font-family: 'DM Sans', sans-serif;">Hapus</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch, nextTick } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import NotificationBell from '~/components/NotificationBell.vue' 

const router = useRouter()
const route = useRoute()

const loading = ref(true)
const resepsionisList = ref([])
const showDropdown = ref(false)
const showEdit = ref(false)
const showDelete = ref(false)
const selectedResepsionis = ref(null)
const imageKey = ref(0)
let imageFile = null
const saving = ref(false)

const user = ref({
  name: '',
  foto_profil: '',
  role: ''
})

const editForm = ref({
  email: '',
  username: '',
  no_telp: '',
  alamat: '',
  password: '',
  status: 'on'
})

// Helper URL foto dengan cache-buster
const getUserFotoUrl = (foto) => {
  if (!foto || foto === '' || foto === 'logo.jpg' || foto === null) {
    const name = sessionStorage.getItem('user_name') || 'Administrator'
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=db2777&color=fff&size=128&_r=${Date.now()}`
  }
  
  if (foto.startsWith('http://') || foto.startsWith('https://') || foto.startsWith('data:')) {
    const separator = foto.includes('?') ? '&' : '?'
    return `${foto}${separator}_r=${Date.now()}`
  }
  
  return `http://localhost:8000/storage/${foto}?_r=${Date.now()}`
}

// Load user data
const loadUserData = () => {
  const name = sessionStorage.getItem('user_name') || 'Administrator'
  const foto = sessionStorage.getItem('user_foto') || ''
  const role = sessionStorage.getItem('user_role') || 'Admin'
  
  user.value = {
    name: name,
    foto_profil: getUserFotoUrl(foto),
    role: role.charAt(0).toUpperCase() + role.slice(1).toLowerCase()
  }
  
  imageKey.value = Date.now()
}

// Computed stats
const pendingCount = computed(() => resepsionisList.value.filter(r => r.status === 'off').length)
const activeCount = computed(() => resepsionisList.value.filter(r => r.status === 'on').length)
const blockedCount = computed(() => resepsionisList.value.filter(r => r.status === 'blokir').length)

// Fetch resepsionis
const fetchResepsionis = async () => {
  try {
    loading.value = true
    const authToken = sessionStorage.getItem('auth_token')
    
    if (!authToken) {
      alert('Session expired. Silakan login ulang.')
      router.push('/')
      return
    }
    
    const response = await $fetch('http://localhost:8000/api/admin', {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })
    
    resepsionisList.value = response.filter(admin => admin.level === 'resepsionis')
    
  } catch (err) {
    console.error('Error fetching resepsionis:', err)
    if (err.response?.status === 401) {
      alert('Session expired. Silakan login ulang.')
      sessionStorage.removeItem('auth_token')
      router.push('/')
    } else {
      alert('Gagal memuat data resepsionis: ' + (err.data?.message || err.message))
    }
  } finally {
    loading.value = false
  }
}

// Foto URL untuk tabel
const getFotoUrl = (gambar) => {
  if (!gambar || gambar === 'logo.jpg') {
    return 'https://ui-avatars.com/api/?name=User&background=db2777&color=fff&size=128&_r=' + Date.now()
  }
  if (gambar.startsWith('data:')) return gambar
  const separator = gambar.includes('?') ? '&' : '?'
  return `http://localhost:8000/storage/${gambar}${separator}_r=${Date.now()}`
}

// Approve resepsionis
const approveResepsionis = async (resepsionis) => {
  if (!confirm('Aktifkan akun resepsionis ini?')) return
  
  try {
    const authToken = sessionStorage.getItem('auth_token')
    
    await $fetch(`http://localhost:8000/api/admin/${resepsionis.id}/activate`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      }
    })
    alert('Akun resepsionis berhasil diaktifkan!')
    fetchResepsionis()
  } catch (err) {
    console.error('Error:', err)
    alert('Gagal mengaktifkan akun.')
  }
}

// Toggle status
const toggleStatus = (resepsionis, status) => {
  const action = status === 'on' ? 'mengaktifkan' : 'menonaktifkan'
  if (!confirm(`Apakah Anda yakin ingin ${action} akun ini?`)) return
  updateStatus(resepsionis, status)
}

// Update status
const updateStatus = async (resepsionis, status) => {
  try {
    const authToken = sessionStorage.getItem('auth_token')
    const endpoint = status === 'on' ? 'activate' : 'deactivate'
    
    await $fetch(`http://localhost:8000/api/admin/${resepsionis.id}/${endpoint}`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      }
    })
    alert(`Status berhasil diubah menjadi ${status === 'on' ? 'Aktif' : 'Nonaktif'}`)
    fetchResepsionis()
  } catch (err) {
    console.error('Error:', err)
    alert('Gagal mengubah status.')
  }
}

// Unblock resepsionis
const unblockResepsionis = async (resepsionis) => {
  if (!confirm('Buka blokir akun ini?')) return
  
  try {
    const authToken = sessionStorage.getItem('auth_token')
    
    await $fetch(`http://localhost:8000/api/admin/${resepsionis.id}/activate`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      }
    })
    alert('Blokir akun berhasil diangkat!')
    fetchResepsionis()
  } catch (err) {
    console.error('Error:', err)
    alert('Gagal membuka blokir akun.')
  }
}

// Show edit modal
const showEditModal = (resepsionis) => {
  selectedResepsionis.value = resepsionis
  editForm.value = {
    email: resepsionis.email,
    username: resepsionis.username,
    no_telp: resepsionis.no_telp || '',
    alamat: resepsionis.alamat || '',
    password: '',
    status: resepsionis.status
  }
  imageFile = null
  showEdit.value = true
}

// Show delete modal
const showDeleteModal = (resepsionis) => {
  selectedResepsionis.value = resepsionis
  showDelete.value = true
}

// Handle image upload
const handleImageUpload = (e) => {
  const file = e.target.files[0]
  if (!file) return
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran file maksimal 2MB')
    return
  }
  imageFile = file
}

// Save edit
const saveEdit = async () => {
  if (!selectedResepsionis.value) return
  
  saving.value = true
  try {
    const authToken = sessionStorage.getItem('auth_token')
    
    if (!authToken) {
      alert('Session expired. Silakan login ulang.')
      router.push('/')
      return
    }
    
    const formData = new FormData()
    formData.append('_method', 'PUT')
    formData.append('email', editForm.value.email)
    formData.append('username', editForm.value.username)
    formData.append('no_telp', editForm.value.no_telp || '')
    formData.append('alamat', editForm.value.alamat || '')
    if (editForm.value.password) {
      formData.append('password', editForm.value.password)
    }
    formData.append('status', editForm.value.status)
    formData.append('level', 'resepsionis')
    if (imageFile) {
      formData.append('gambar', imageFile)
    }

    await $fetch(`http://localhost:8000/api/admin/${selectedResepsionis.value.id}`, {
      method: 'POST',
      body: formData,
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      }
    })

    alert('Data resepsionis berhasil diperbarui!')
    showEdit.value = false
    fetchResepsionis()
  } catch (err) {
    console.error('Error saving:', err)
    let errorMessage = 'Gagal menyimpan perubahan.'
    if (err.data?.message) {
      errorMessage = err.data.message
    } else if (err.response?.status === 401) {
      errorMessage = 'Session expired. Silakan login ulang.'
      sessionStorage.removeItem('auth_token')
      router.push('/')
    }
    alert(errorMessage)
  } finally {
    saving.value = false
  }
}

// Delete resepsionis
const deleteResepsionis = async (resepsionis) => {
  try {
    const authToken = sessionStorage.getItem('auth_token')
    
    await $fetch(`http://localhost:8000/api/admin/${resepsionis.id}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${authToken}`,
        'Accept': 'application/json'
      }
    })
    alert('Resepsionis berhasil dihapus!')
    showDelete.value = false
    fetchResepsionis()
  } catch (err) {
    console.error('Error:', err)
    alert(err?.data?.message || 'Gagal menghapus data.')
  }
}

// Logout
const logout = () => {
  if (confirm('Apakah Anda yakin ingin logout?')) {
    sessionStorage.removeItem('auth_token')
    sessionStorage.removeItem('user_name')
    sessionStorage.removeItem('user_foto')
    sessionStorage.removeItem('user_role')
    sessionStorage.removeItem('user_id')
    sessionStorage.removeItem('user_level')
    showDropdown.value = false
    router.push('/')
  }
}

// Handle image error
const handleImageError = (e) => {
  const name = user.value.name || 'User'
  e.target.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=db2777&color=fff&size=128&_r=${Date.now()}`
}

// Watch route query
watch(() => route.query._refresh, () => {
  nextTick(() => loadUserData())
})

// On mounted
onMounted(async () => {
  const auth_token = sessionStorage.getItem('auth_token')
  if (!auth_token) {
    router.push('/')
    return
  }
  
  await nextTick()
  loadUserData()
  fetchResepsionis()
  
  document.addEventListener('click', (e) => {
    if (showDropdown.value && !e.target.closest('.relative')) {
      showDropdown.value = false
    }
  })
  
  window.addEventListener('focus', () => {
    setTimeout(loadUserData, 100)
  })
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

.overflow-x-auto::-webkit-scrollbar {
  height: 6px;
}
.overflow-x-auto::-webkit-scrollbar-track {
  background: #fce7f3;
  border-radius: 3px;
}
.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #ec4899;
  border-radius: 3px;
}
.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #be185d;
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

@keyframes scale-in {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.animate-fade-in {
  animation: fade-in 0.2s ease-out;
}

.animate-scale-in {
  animation: scale-in 0.3s ease-out;
}

/* Button animations */
button {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

button:active {
  transform: translateY(0) scale(0.98);
}
</style>