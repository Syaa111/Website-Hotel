<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-white flex" style="font-family: 'Lora', 'Georgia', serif;">
    <!-- Bintang background berkedip -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
      <div v-for="i in 40" :key="i" class="star" :style="{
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
          :class="{ 'bg-gradient-to-r from-pink-600 to-rose-700 shadow-lg shadow-pink-800/50': $route.path === '/admin/' }"
        >
          <div class="p-2 rounded-lg mr-3 transition-all duration-300 group-hover:scale-110" :class="$route.path === '/admin/' ? 'bg-white/20' : 'bg-pink-800/50 group-hover:bg-pink-700'">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
          <span class="font-medium text-sm" style="font-family: 'DM Sans', sans-serif;">User Management</span>
          <svg v-if="$route.path === '/admin/'" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-auto opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
          </div>
          <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-700 to-rose-700 bg-clip-text text-transparent">Tipe Kamar</h1>
            <p class="text-sm text-pink-500" style="font-family: 'DM Sans', sans-serif;">✨ Kelola tipe kamar hotel</p>
          </div>
        </div>
        
        <div class="flex items-center space-x-4">
          <div class="relative">
            <button 
              @click="showProfileMenu = !showProfileMenu"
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

            <div v-if="showProfileMenu" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-pink-100 py-2 z-50 overflow-hidden animate-fade-in">
              <div class="px-4 py-3 border-b border-pink-50 bg-gradient-to-r from-pink-50/50 to-transparent">
                <p class="text-sm font-semibold text-pink-700" style="font-family: 'DM Sans', sans-serif;">Role: {{ user.role }}</p>
              </div>
              <NuxtLink 
                to="/admin/editprofile" 
                class="flex items-center px-4 py-3 text-sm text-pink-600 hover:bg-pink-50 hover:text-pink-700 transition-colors duration-300"
                style="font-family: 'DM Sans', sans-serif;"
                @click="showProfileMenu = false"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Edit Profil
              </NuxtLink>
              <hr class="my-2 border-pink-50" />
              <button 
                @click="logout"
                class="flex items-center w-full px-4 py-3 text-sm text-red-500 hover:bg-red-50 transition-colors duration-300"
                style="font-family: 'DM Sans', sans-serif;"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
              </button>
            </div>
          </div>
        </div>
      </header>

      <!-- MAIN CONTENT -->
      <main class="p-8">
        <!-- Header dengan search dan tombol Tambah -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
          <div class="flex gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:flex-none">
              <input 
                v-model="search" 
                type="text" 
                placeholder="🔍 Cari tipe kamar..." 
                class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all text-pink-800 placeholder-pink-400 hover:border-pink-300"
                style="font-family: 'DM Sans', sans-serif;"
              />
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
          </div>
          <button 
            @click="openModal()" 
            class="bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white px-6 py-2.5 rounded-xl shadow-md shadow-pink-500/30 flex items-center gap-2 font-semibold transition-all hover:scale-105"
            style="font-family: 'DM Sans', sans-serif;"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            ✨ Tambah
          </button>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-pink-200 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute -top-4 -right-4 text-pink-200 text-4xl animate-twinkle">✨</div>
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1" style="font-family: 'DM Sans', sans-serif;">Total Tipe Kamar</p>
                <p class="text-3xl font-bold text-pink-700 group-hover:scale-110 transition-transform origin-left">{{ roomTypes.length }}</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-pink-100 to-rose-100 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-pink-400 to-rose-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
          
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-emerald-200 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute -top-4 -right-4 text-pink-200 text-4xl animate-twinkle" style="animation-delay: 1s;">⭐</div>
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1" style="font-family: 'DM Sans', sans-serif;">Harga Terendah</p>
                <p class="text-2xl font-bold text-emerald-600 group-hover:scale-110 transition-transform origin-left">{{ formatRupiah(minPrice) }}</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-emerald-100 to-green-100 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-emerald-400 to-green-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
          
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-red-200 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute -top-4 -right-4 text-pink-200 text-4xl animate-twinkle" style="animation-delay: 2s;">🌟</div>
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1" style="font-family: 'DM Sans', sans-serif;">Harga Tertinggi</p>
                <p class="text-2xl font-bold text-red-500 group-hover:scale-110 transition-transform origin-left">{{ formatRupiah(maxPrice) }}</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-red-100 to-rose-100 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-red-400 to-rose-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
          
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-orange-200 transition-all duration-300 group relative overflow-hidden">
            <div class="absolute -top-4 -right-4 text-pink-200 text-4xl animate-twinkle" style="animation-delay: 1.5s;">💫</div>
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1" style="font-family: 'DM Sans', sans-serif;">Total Stok</p>
                <p class="text-3xl font-bold text-pink-700 group-hover:scale-110 transition-transform origin-left">{{ totalStok }}</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-orange-100 to-amber-100 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-orange-400 to-amber-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="bg-white rounded-2xl shadow-sm border border-pink-100 p-12 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-pink-100 mb-4">
            <div class="animate-spin rounded-full h-8 w-8 border-4 border-pink-500 border-t-transparent"></div>
          </div>
          <p class="text-pink-500 font-medium" style="font-family: 'DM Sans', sans-serif;">Memuat data tipe kamar...</p>
        </div>

        <!-- Grid Cards -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="room in filteredRoomTypes" :key="room.id" class="bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden hover:shadow-md hover:shadow-pink-200 transition-all duration-300 group transform hover:-translate-y-1">
            <div class="h-48 bg-gradient-to-br from-pink-100 to-rose-100 relative overflow-hidden">
              <img :src="getFotoUrl(room)" :alt="room.nama" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" @error="$event.target.src = '/default-room.jpg'" />
              <div v-if="!room.tersedia" class="absolute top-3 right-3 bg-rose-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-md">❌ Tidak Tersedia</div>
              <div v-if="room.stok === 0" class="absolute top-3 left-3 bg-gray-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-md">⚠️ Stok Habis</div>
              <div class="absolute inset-0 bg-gradient-to-t from-pink-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
            <div class="p-5">
              <h3 class="text-lg font-bold text-center mb-3 text-pink-800">{{ room.nama }}</h3>
              <div class="text-sm text-pink-500 text-center space-y-1 mb-4" style="font-family: 'DM Sans', sans-serif;">
                <div v-for="(fasilitasItem, index) in parseFasilitas(room.fasilitas)" :key="index" class="flex items-center justify-center gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>{{ fasilitasItem }}</span>
                </div>
              </div>
              <div class="border-t border-pink-100 pt-4">
                <div class="flex justify-between items-center mb-2">
                  <span class="font-bold text-lg text-pink-600" style="font-family: 'DM Sans', sans-serif;">{{ formatRupiah(room.harga_per_malam) }}</span>
                  <span class="text-pink-400 text-sm" style="font-family: 'DM Sans', sans-serif;">🏷️ Stok: {{ room.stok ?? 0 }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                  <span class="font-semibold" :class="room.tersedia ? 'text-emerald-600' : 'text-rose-500'">
                    {{ room.tersedia ? '✅ Tersedia' : '❌ Tidak Tersedia' }}
                  </span>
                  <span class="text-pink-400" style="font-family: 'DM Sans', sans-serif;">{{ room.tipe_tempat_tidur || '-' }}</span>
                </div>
              </div>
              <div class="flex gap-2 mt-5">
                <button 
                  @click="editRoomType(room)" 
                  class="flex-1 p-2.5 bg-pink-100 text-pink-600 rounded-xl hover:bg-pink-200 hover:text-pink-700 transition-all hover:scale-105 flex items-center justify-center"
                  title="Edit"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                  <span class="ml-1 text-sm">Edit</span>
                </button>
                <button 
                  @click="deleteRoom(room)" 
                  class="flex-1 p-2.5 bg-red-100 text-red-500 rounded-xl hover:bg-red-200 hover:text-red-600 transition-all hover:scale-105 flex items-center justify-center"
                  title="Hapus"
                  :disabled="room.stok > 0"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                  <span class="ml-1 text-sm">Hapus</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div v-if="filteredRoomTypes.length === 0 && !loading" class="bg-white rounded-2xl shadow-sm border border-pink-100 p-12 text-center">
          <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4 border border-pink-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
          </div>
          <p class="text-pink-600 font-medium" style="font-family: 'DM Sans', sans-serif;">✨ Tidak ada data tipe kamar</p>
          <p class="text-sm text-pink-400 mt-1" style="font-family: 'DM Sans', sans-serif;">Klik "Tambah" untuk menambahkan tipe kamar baru</p>
        </div>
        
        <div v-if="!loading && filteredRoomTypes.length > 0" class="mt-6 text-sm text-pink-500 text-center" style="font-family: 'DM Sans', sans-serif;">
          Menampilkan {{ filteredRoomTypes.length }} dari {{ roomTypes.length }} tipe kamar
        </div>
      </main>
    </div>

    <!-- Modal Tambah/Edit -->
    <Teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" @click.self="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto border border-pink-100 animate-scale-in">
          <div class="p-6">
            <div class="flex justify-between items-center mb-6 sticky top-0 bg-white pb-4 border-b border-pink-100">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-600 to-rose-600 flex items-center justify-center shadow-sm">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                  </svg>
                </div>
                <h3 class="text-xl font-bold text-pink-800" style="font-family: 'DM Sans', sans-serif;">{{ isEdit ? '✏️ Edit Tipe Kamar' : '➕ Tambah Tipe Kamar Baru' }}</h3>
              </div>
              <button @click="closeModal" class="text-pink-400 hover:text-pink-600 hover:scale-110 transition-all duration-300 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-pink-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            
            <form @submit.prevent="saveRoomType" class="space-y-4 pt-2">
              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">🏷️ Nama Tipe Kamar <span class="text-rose-500">*</span></label>
                <input v-model="form.nama" type="text" required class="w-full px-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all text-pink-800 placeholder-pink-400 hover:border-pink-300" placeholder="Contoh: Presidential Studio" style="font-family: 'DM Sans', sans-serif;" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">📸 Foto Kamar</label>
                <input type="file" @change="handleFileUpload" accept="image/*" class="block w-full text-sm text-pink-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-pink-100 file:text-pink-600 hover:file:bg-pink-200 cursor-pointer bg-pink-50 border border-pink-200 rounded-xl p-1.5" />
                <img v-if="previewFoto || form.foto" :src="previewFoto || getFotoUrl(form)" class="mt-3 w-full h-32 object-cover rounded-xl border border-pink-200" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">💰 Harga per Malam (Rp) <span class="text-rose-500">*</span></label>
                <input v-model.number="form.harga_per_malam" type="number" required min="0" class="w-full px-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all text-pink-800 placeholder-pink-400 hover:border-pink-300" placeholder="Contoh: 500000" style="font-family: 'DM Sans', sans-serif;" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">📦 Stok Kamar <span class="text-rose-500">*</span></label>
                <input v-model.number="form.stok" type="number" required min="0" class="w-full px-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition-all text-pink-800 placeholder-pink-400 hover:border-pink-300" placeholder="Contoh: 10" style="font-family: 'DM Sans', sans-serif;" />
                <p class="text-xs text-pink-400 mt-1" style="font-family: 'DM Sans', sans-serif;">Jumlah kamar yang tersedia untuk tipe ini</p>
              </div>
              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">✨ Fasilitas</label>
                <textarea v-model="form.fasilitas" rows="3" class="w-full px-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none resize-none transition-all text-pink-800 placeholder-pink-400 hover:border-pink-300" placeholder="Toiletries&#10;Wifi&#10;Air conditioned..." style="font-family: 'DM Sans', sans-serif;"></textarea>
                <p class="text-xs text-pink-400 mt-1" style="font-family: 'DM Sans', sans-serif;">Pisahkan setiap fasilitas dengan enter atau koma</p>
              </div>
              <div>
                <label class="block text-sm font-semibold text-pink-700 mb-2" style="font-family: 'DM Sans', sans-serif;">🛏️ Tipe Tempat Tidur</label>
                <select v-model="form.tipe_tempat_tidur" class="w-full px-4 py-2.5 bg-pink-50 border border-pink-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none text-pink-700 hover:border-pink-300 transition-all" style="font-family: 'DM Sans', sans-serif;">
                  <option value="" class="bg-white">Pilih Tipe</option>
                  <option value="King" class="bg-white">👑 King</option>
                  <option value="Queen" class="bg-white">👸 Queen</option>
                  <option value="Twin" class="bg-white">👯 Twin</option>
                  <option value="Single" class="bg-white">👤 Single</option>
                  <option value="Double" class="bg-white">👥 Double</option>
                </select>
              </div>
              <div class="flex items-center gap-3 p-3 bg-pink-50 rounded-xl border border-pink-200">
                <input v-model="form.tersedia" type="checkbox" id="tersedia" class="w-5 h-5 text-pink-600 rounded focus:ring-pink-500 border-pink-300" />
                <label for="tersedia" class="text-sm font-semibold text-pink-700 cursor-pointer" style="font-family: 'DM Sans', sans-serif;">✅ Tersedia untuk booking</label>
              </div>
              <div class="flex gap-3 pt-4 sticky bottom-0 bg-white border-t border-pink-100 mt-2 pt-4">
                <button type="button" @click="closeModal" class="flex-1 px-4 py-2.5 bg-pink-100 text-pink-600 rounded-xl hover:bg-pink-200 transition-all font-semibold" style="font-family: 'DM Sans', sans-serif;">Batal</button>
                <button type="submit" :disabled="saving" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-pink-600 to-rose-600 text-white rounded-xl hover:from-pink-700 hover:to-rose-700 disabled:opacity-50 transition-all font-semibold shadow-md" style="font-family: 'DM Sans', sans-serif;">
                  {{ saving ? '💾 Menyimpan...' : '💾 Simpan' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const API_URL = 'http://localhost:8000/api'

const roomTypes = ref([])
const loading = ref(false)
const saving = ref(false)
const showModal = ref(false)
const showProfileMenu = ref(false)
const isEdit = ref(false)
const search = ref('')
const imageKey = ref(0)

// User ref
const user = ref({
  name: '',
  foto_profil: '',
  role: ''
})

const form = ref({
  id: null,
  nama: '',
  foto: null,
  harga_per_malam: 0,
  fasilitas: '',
  tipe_tempat_tidur: '',
  tersedia: true,
  stok: 0
})

const previewFoto = ref(null)
const selectedFile = ref(null)

// Helper URL foto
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

const totalStok = computed(() => roomTypes.value.reduce((total, room) => total + (room.stok || 0), 0))
const minPrice = computed(() => roomTypes.value.length === 0 ? 0 : Math.min(...roomTypes.value.map(t => t.harga_per_malam)))
const maxPrice = computed(() => roomTypes.value.length === 0 ? 0 : Math.max(...roomTypes.value.map(t => t.harga_per_malam)))

const filteredRoomTypes = computed(() => {
  if (!search.value) return roomTypes.value
  return roomTypes.value.filter(room => room.nama.toLowerCase().includes(search.value.toLowerCase()))
})

const formatRupiah = (amount) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount)

const parseFasilitas = (fasilitas) => {
  if (!fasilitas) return []
  return fasilitas.split(/[\n,]+/).map(f => f.trim()).filter(f => f)
}

const getFotoUrl = (room) => {
  if (room && room.foto_url) return room.foto_url
  if (room && room.foto && typeof room.foto === 'string' && room.foto !== 'null' && room.foto !== 'undefined') {
    const separator = room.foto.startsWith('http') && room.foto.includes('?') ? '&' : '?'
    return `http://localhost:8000/storage/${room.foto}${separator}_r=${Date.now()}`
  }
  return '/default-room.jpg'
}

const handleImageError = (e) => {
  const name = user.value.name || 'User'
  e.target.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=db2777&color=fff&size=128&_r=${Date.now()}`
}

const handleFileUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    selectedFile.value = file
    previewFoto.value = URL.createObjectURL(file)
  }
}

const fetchRoomTypes = async () => {
  loading.value = true
  try {
    const res = await $fetch('http://localhost:8000/api/room-types', {
      method: 'GET',
      headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' }
    })
    if (res.success && res.data) {
      roomTypes.value = res.data
    } else if (Array.isArray(res)) {
      roomTypes.value = res
    } else {
      roomTypes.value = []
    }
  } catch (error) {
    console.error('Error fetching room types:', error)
    alert('Gagal memuat data: ' + (error.message || 'Unknown error'))
    roomTypes.value = []
  } finally {
    loading.value = false
  }
}

const openModal = () => {
  isEdit.value = false
  form.value = { id: null, nama: '', foto: null, harga_per_malam: 0, fasilitas: '', tipe_tempat_tidur: '', tersedia: true, stok: 0 }
  previewFoto.value = null
  selectedFile.value = null
  showModal.value = true
}

const editRoomType = (room) => {
  isEdit.value = true
  form.value = {
    id: room.id,
    nama: room.nama,
    foto: room.foto,
    harga_per_malam: room.harga_per_malam,
    fasilitas: room.fasilitas || '',
    tipe_tempat_tidur: room.tipe_tempat_tidur || '',
    tersedia: room.tersedia,
    stok: room.stok || 0
  }
  previewFoto.value = null
  selectedFile.value = null
  showModal.value = true
}

const closeModal = () => { showModal.value = false }

const saveRoomType = async () => {
  saving.value = true
  try {
    const formData = new FormData()
    formData.append('nama', form.value.nama)
    formData.append('harga_per_malam', form.value.harga_per_malam)
    formData.append('fasilitas', form.value.fasilitas)
    formData.append('tipe_tempat_tidur', form.value.tipe_tempat_tidur)
    formData.append('tersedia', form.value.tersedia ? 1 : 0)
    formData.append('stok', form.value.stok || 0)
    
    if (selectedFile.value) {
      formData.append('foto', selectedFile.value)
    }

    const url = isEdit.value ? `${API_URL}/room-types/${form.value.id}` : `${API_URL}/room-types`
    
    if (isEdit.value) {
      formData.append('_method', 'PUT')
      await $fetch(url, { method: 'POST', body: formData })
    } else {
      await $fetch(url, { method: 'POST', body: formData })
    }
    
    alert(`✅ Berhasil ${isEdit.value ? 'mengupdate' : 'menambahkan'} tipe kamar`)
    closeModal()
    await fetchRoomTypes()
  } catch (error) {
    console.error('Error:', error)
    alert('❌ Gagal menyimpan: ' + (error.data?.message || error.message))
  } finally {
    saving.value = false
  }
}

const deleteRoom = async (room) => {
  if (room.stok > 0) {
    alert('⚠️ Tipe kamar tidak dapat dihapus karena masih memiliki ' + room.stok + ' kamar. Ubah stok menjadi 0 terlebih dahulu.');
    return;
  }
  if (!confirm(`🗑️ Hapus tipe kamar "${room.nama}"?`)) return
  try { 
    await $fetch(`${API_URL}/room-types/${room.id}`, { method: 'DELETE' }); 
    alert('✅ Berhasil menghapus tipe kamar'); 
    await fetchRoomTypes() 
  }
  catch (error) { 
    console.error('Error:', error); 
    alert('❌ Gagal menghapus: ' + (error.data?.message || error.message)) 
  }
}

const logout = () => {
  if (confirm('Apakah Anda yakin ingin logout?')) {
    if (typeof window !== 'undefined') sessionStorage.clear()
    router.push('/')
  }
}

const handleClickOutside = (e) => {
  if (showProfileMenu.value && !e.target.closest('.relative')) {
    showProfileMenu.value = false
  }
}

onMounted(async () => {
  loadUserData()
  
  const role = sessionStorage.getItem('user_role')
  if (role !== 'admin') {
    alert('⛔ Akses ditolak. Halaman ini khusus admin.')
    router.push('/')
    return
  }
  
  await fetchRoomTypes()
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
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

/* Input animations */
input:focus,
select:focus,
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

.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}
</style>