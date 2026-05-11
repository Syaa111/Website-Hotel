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
              :src="getUserFotoUrl(user.foto_profil)"
              @error="handleImageError"
              alt="Resepsionis" 
              class="h-24 w-24 rounded-full border-4 border-pink-900 object-cover shadow-xl"
            />
          </div>
          <div class="absolute bottom-4 right-1/4 w-4 h-4 bg-green-500 border-4 border-pink-900 rounded-full shadow-lg shadow-green-500/50"></div>
        </div>
        <h3 class="font-bold text-xl mt-3 bg-gradient-to-r from-white to-pink-200 bg-clip-text text-transparent">{{ user.nama }}</h3>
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
        <button @click="logout" class="flex items-center gap-3 px-4 py-3 text-rose-300 hover:bg-rose-900/20 rounded-xl transition w-full group">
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
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
          </div>
          <div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-pink-700 to-rose-700 bg-clip-text text-transparent">Dashboard Resepsionis</h1>
            <p class="text-sm text-pink-500 mt-1">✨ Ringkasan data pemesanan hotel ✨</p>
          </div>
        </div>
        
        <div class="flex items-center gap-4">
          <button @click="fetchData" class="px-5 py-2.5 bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white rounded-xl text-sm transition-all flex items-center gap-2 font-semibold shadow-md shadow-pink-600/30 hover:shadow-lg hover:shadow-pink-600/40 hover:scale-105">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Refresh
          </button>
          
          <!-- Profile Dropdown -->
          <div class="relative">
            <button 
              @click="showProfileMenu = !showProfileMenu"
              class="flex items-center space-x-3 bg-white border border-pink-100 px-4 py-2.5 rounded-xl hover:bg-pink-50 hover:border-pink-200 hover:shadow-md transition-all duration-300 group"
            >
              <div class="text-right hidden sm:block">
                <p class="text-sm font-semibold text-pink-800 group-hover:text-pink-600 transition-colors">{{ user.nama }}</p>
                <p class="text-xs text-pink-500">Resepsionis</p>
              </div>
              <div class="relative">
                <img 
                  :key="imageKey + 'header'"
                  :src="getUserFotoUrl(user.foto_profil)"
                  @error="handleImageError"
                  alt="Profile"
                  class="w-10 h-10 rounded-xl border-2 border-pink-200 object-cover shadow-sm group-hover:border-pink-400 transition-colors"
                />
                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></div>
              </div>
              <svg class="w-4 h-4 text-pink-400 group-hover:text-pink-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            
            <!-- Dropdown Menu -->
            <div 
              v-if="showProfileMenu" 
              class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-pink-100 py-2 z-50 overflow-hidden animate-fade-in"
            >
              <div class="px-4 py-3 border-b border-pink-50 bg-gradient-to-r from-pink-50/50 to-transparent">
                <p class="text-sm font-semibold text-pink-800">{{ user.nama }}</p>
                <p class="text-xs text-pink-500">Resepsionis</p>
              </div>
              
              <NuxtLink 
                to="/resepsionis/profil" 
                class="flex items-center px-4 py-3 text-sm text-pink-600 hover:bg-pink-50 hover:text-pink-700 transition-colors duration-300"
                @click="showProfileMenu = false"
              >
                <svg class="w-5 h-5 mr-3 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Profil Saya
              </NuxtLink>
              
              <hr class="my-2 border-pink-100" />
              
              <button 
                @click="logout" 
                class="flex items-center w-full px-4 py-3 text-sm text-rose-600 hover:bg-rose-50 transition-colors duration-300"
              >
                <svg class="w-5 h-5 mr-3 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
              </button>
            </div>
          </div>
        </div>
      </header>

      <!-- Content Area -->
      <div class="p-8">
        <!-- Stats Cards Row 1 -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <!-- Check-in Hari Ini -->
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-pink-200 transition-all duration-300 group">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1">Check-in Hari Ini</p>
                <p class="text-3xl font-bold text-pink-800 group-hover:scale-110 transition-transform origin-left">{{ stats.check_in_hari_ini || 0 }}</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-pink-100 to-rose-50 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-pink-400 to-rose-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>

          <!-- Check-out Hari Ini -->
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-emerald-200 transition-all duration-300 group">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1">Check-out Hari Ini</p>
                <p class="text-3xl font-bold text-pink-800 group-hover:scale-110 transition-transform origin-left">{{ stats.check_out_hari_ini || 0 }}</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-emerald-100 to-green-50 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-emerald-400 to-green-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>

          <!-- Menunggu Verifikasi -->
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-orange-200 transition-all duration-300 group">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1">Menunggu Verifikasi</p>
                <p class="text-3xl font-bold text-pink-800 group-hover:scale-110 transition-transform origin-left">{{ stats.menunggu_verifikasi || 0 }}</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-orange-100 to-amber-50 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-orange-400 to-amber-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>

          <!-- Total Pemesanan Bulan Ini -->
          <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6 hover:shadow-md hover:shadow-purple-200 transition-all duration-300 group">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-pink-500 mb-1">Total Pemesanan Bulan Ini</p>
                <p class="text-3xl font-bold text-pink-800 group-hover:scale-110 transition-transform origin-left">{{ stats.total_bulan_ini || 0 }}</p>
              </div>
              <div class="p-4 bg-gradient-to-br from-purple-100 to-indigo-50 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
              </div>
            </div>
            <div class="mt-4 h-1 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </div>
        </div>

        <!-- Additional Stats Row 2 -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <!-- Pendapatan Bulan Ini -->
          <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 shadow-md hover:shadow-lg hover:shadow-emerald-600/30 transition-all duration-300 group hover:scale-105">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-emerald-100 text-sm mb-1">Pendapatan Bulan Ini</p>
                <p class="text-2xl font-bold text-white group-hover:scale-110 transition-transform origin-left">{{ formatRupiah(stats.pendapatan_bulan_ini || 0) }}</p>
              </div>
              <div class="p-4 bg-white/20 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Kamar Tersedia -->
          <div class="bg-gradient-to-br from-pink-600 to-rose-600 rounded-2xl p-6 shadow-md hover:shadow-lg hover:shadow-pink-600/30 transition-all duration-300 group hover:scale-105">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-pink-100 text-sm mb-1">Kamar Tersedia</p>
                <p class="text-2xl font-bold text-white group-hover:scale-110 transition-transform origin-left">{{ stats.kamar_tersedia || 0 }} Kamar</p>
              </div>
              <div class="p-4 bg-white/20 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Pemesanan Terbaru -->
          <div class="bg-gradient-to-br from-purple-600 to-indigo-600 rounded-2xl p-6 shadow-md hover:shadow-lg hover:shadow-purple-600/30 transition-all duration-300 group hover:scale-105">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-purple-100 text-sm mb-1">Pemesanan Terbaru</p>
                <p class="text-2xl font-bold text-white group-hover:scale-110 transition-transform origin-left">{{ pemesananTerbaru.length }}</p>
              </div>
              <div class="p-4 bg-white/20 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- Pemesanan Terbaru List -->
        <div v-if="pemesananTerbaru.length > 0" class="bg-white rounded-2xl shadow-sm border border-pink-100 overflow-hidden mt-6">
          <div class="px-6 py-5 border-b border-pink-100 bg-gradient-to-r from-pink-50 to-white">
            <h3 class="text-lg font-bold text-pink-800">📋 Pemesanan Terbaru</h3>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-gradient-to-r from-pink-50 to-rose-50 border-b border-pink-100">
                <tr>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider">No. Pemesanan</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider">Nama Tamu</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider">Tipe Kamar</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider">Check-in</th>
                  <th class="px-6 py-4 text-left text-xs font-semibold text-pink-500 uppercase tracking-wider">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-pink-50">
                <tr v-for="booking in pemesananTerbaru.slice(0, 5)" :key="booking.id" class="hover:bg-gradient-to-r hover:from-pink-50/30 hover:to-transparent transition-all duration-300">
                  <td class="px-6 py-4 text-sm font-mono font-semibold text-pink-700">{{ booking.nomor_pemesanan }}</td>
                  <td class="px-6 py-4 text-sm font-medium text-pink-800">{{ booking.nama_pemesan }}</td>
                  <td class="px-6 py-4 text-sm text-pink-600">{{ booking.tipe_kamar }}</td>
                  <td class="px-6 py-4 text-sm text-pink-600">{{ booking.check_in }}</td>
                  <td class="px-6 py-4">
                    <span :class="getStatusBadge(booking.status)" class="px-3 py-1.5 rounded-full text-xs font-semibold shadow-sm">
                      {{ getStatusLabel(booking.status) }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-16">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-pink-100 mb-4">
            <div class="animate-spin rounded-full h-8 w-8 border-4 border-pink-600 border-t-transparent"></div>
          </div>
          <p class="text-pink-500 font-medium ml-3">Memuat data dashboard...</p>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const loading = ref(true)
const showProfileMenu = ref(false)
const imageKey = ref(0)

const user = ref({
  nama: '',
  foto_profil: ''
})

const stats = ref({
  check_in_hari_ini: 0,
  check_out_hari_ini: 0,
  menunggu_verifikasi: 0,
  total_bulan_ini: 0,
  pendapatan_bulan_ini: 0,
  kamar_tersedia: 0
})

const pemesananTerbaru = ref([])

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
  const name = user.value.nama || 'Resepsionis'
  e.target.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=db2777&color=fff&size=128&_r=${Date.now()}`
}

const loadUserData = () => {
  const nama = sessionStorage.getItem('user_name') || 'Resepsionis'
  const foto = sessionStorage.getItem('user_foto') || ''
  
  user.value = {
    nama: nama,
    foto_profil: foto
  }
  
  imageKey.value = Date.now()
}

const formatRupiah = (amount) => {
  if (!amount) return 'Rp 0'
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount)
}

const getStatusBadge = (status) => {
  const map = {
    'baru': 'bg-yellow-100 text-yellow-700 border border-yellow-200',
    'menunggu_pembayaran': 'bg-orange-100 text-orange-700 border border-orange-200',
    'menunggu_verifikasi': 'bg-blue-100 text-blue-700 border border-blue-200',
    'terkonfirmasi': 'bg-green-100 text-green-700 border border-green-200',
    'dibayar': 'bg-green-100 text-green-700 border border-green-200',
    'check_in': 'bg-purple-100 text-purple-700 border border-purple-200',
    'check_out': 'bg-gray-100 text-gray-700 border border-gray-200',
    'batal': 'bg-rose-100 text-rose-700 border border-rose-200'
  }
  return map[status] || 'bg-gray-100 text-gray-700 border border-gray-200'
}

const getStatusLabel = (status) => {
  const map = {
    'baru': '🆕 Baru',
    'menunggu_pembayaran': '⏳ Menunggu Bayar',
    'menunggu_verifikasi': '🔍 Verifikasi',
    'terkonfirmasi': '✅ Terkonfirmasi',
    'dibayar': '💰 Dibayar',
    'check_in': '🏨 Check-in',
    'check_out': '🚪 Check-out',
    'batal': '❌ Batal'
  }
  return map[status] || status
}

const fetchData = async () => {
  try {
    const token = sessionStorage.getItem('auth_token')
    
    const dashboardResponse = await $fetch('http://localhost:8000/api/resepsionis/dashboard', {
      headers: { 
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    })
    
    if (dashboardResponse.success) {
      stats.value = dashboardResponse.data.stats || {}
      pemesananTerbaru.value = dashboardResponse.data.pemesanan_terbaru || []
    }
  } catch (error) {
    console.error('Gagal mengambil data dashboard:', error)
    if (error.status === 401) {
      alert("Sesi habis, silakan login ulang.")
      logout()
    }
  } finally {
    loading.value = false
  }
}

const logout = () => {
  sessionStorage.clear()
  router.push('/')
}

const handleClickOutside = (e) => {
  if (showProfileMenu.value && !e.target.closest('.relative')) {
    showProfileMenu.value = false
  }
}

onMounted(() => {
  const token = sessionStorage.getItem('auth_token')
  if (!token) {
    router.push('/')
    return
  }
  
  loadUserData()
  fetchData()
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

/* Transition untuk cards */
.group {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Hover scale untuk tombol */
button {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

button:active {
  transform: translateY(0) scale(0.98);
}
</style>