<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CafeMind - Sistem Pendukung Keputusan</title>

    <!-- Google Fonts: Inter & Instrument Sans for premium typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Vite Entry Point) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fallback Tailwind CSS CDN for instant rendering/testing if dev server is not active -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Instrument Sans', 'Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#E6F7F0',
                            100: '#C2EFE0',
                            500: '#0FB77A',
                            600: '#0D9E69',
                            700: '#0A7F54',
                            900: '#064F34',
                        },
                        slate: {
                            800: '#1E293B',
                            900: '#0F172A',
                        }
                    },
                    borderRadius: {
                        'custom': '12px',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Instrument Sans', 'Inter', sans-serif;
            background-color: #FAFAFA;
        }
        /* Custom scrollbar for premium aesthetic */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #E4E4E7;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #D4D4D8;
        }
    </style>
    <!-- ExcelJS Library for Beautiful Excel Sheets -->
    <script src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>
</head>
<body class="text-[#18181B] min-h-screen flex flex-col bg-[#FAFAFA]">

    <!-- ========================================== -->
    <!-- TOP NAVIGATION BAR                         -->
    <!-- ========================================== -->
    <nav id="main-navbar" class="sticky top-0 z-50 h-16 border-b border-zinc-200 bg-white/80 backdrop-blur-md px-8 flex items-center justify-between shrink-0 shadow-sm">
        <!-- Left: Brand Header -->
        <a href="#" id="brand-logo" class="flex items-center gap-3 hover:opacity-80 transition duration-200 cursor-pointer">
            <div class="w-10 h-10 rounded-full bg-brand-50 flex items-center justify-center text-brand-500">
                <!-- Coffee Cup SVG Icon -->
                <svg class="w-5 h-5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M17 8h1a4 4 0 0 1 0 8h-1" />
                    <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z" />
                    <line x1="6" y1="2" x2="6" y2="4" />
                    <line x1="10" y1="2" x2="10" y2="4" />
                    <line x1="14" y1="2" x2="14" y2="4" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight leading-none">CafeMind</h1>
                <span class="text-xs text-zinc-400 font-medium">Asisten Digital</span>
            </div>
        </a>

        <!-- Right: Navigation Links -->
        <div class="flex items-center gap-1">
            <!-- Hidden search input for keeping the JS logic intact without errors -->
            <input type="hidden" id="search-input" name="search" value="" />

            <!-- Detected Location -->
            <div class="flex items-center gap-2 bg-zinc-50 border border-zinc-200/80 rounded-full px-3 py-1.5 text-xs text-zinc-500 font-semibold max-w-xs md:max-w-sm truncate shrink-0">
                <svg class="w-3.5 h-3.5 text-brand-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span id="detected-location" class="truncate">Lokasi Anda</span>
            </div>
        </div>
    </nav>

    <!-- ========================================== -->
    <!-- MAIN WORKSPACE LAYOUT CONTAINER            -->
    <!-- ========================================== -->
    <main class="flex-1 flex flex-col overflow-y-auto">


        <!-- ========================================== -->
        <!-- C. DUAL-PANEL LAYOUT CONTAINER (SEARCH MODE)-->
        <!-- ========================================== -->
        <div id="search-view-container" class="flex-1 p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-[1440px] w-full mx-auto animate-fade-in">
            
            <!-- LEFT PANEL: CAFEMIND DISCOVERY FORM -->
            <div class="lg:col-span-4 flex flex-col">
                <!-- Wrap entire left control panel inside standard HTML <form> -->
                <form id="preferencesForm" method="GET" class="bg-white border border-zinc-200 rounded-[12px] p-8 flex flex-col justify-between h-full shadow-sm">
                    @csrf
                    
                    <div class="space-y-6">
                        <!-- Header -->
                        <div>
                            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Preferensi</h2>
                            <p class="text-sm text-zinc-400 font-medium mt-1">Atur kriteria pencarian Anda.</p>
                        </div>

                        <!-- Minimum Rating Filter -->
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-zinc-500 tracking-wider uppercase">Rating Minimal</label>
                            <!-- Clickable Pill Buttons (Styled Radio Buttons) -->
                            <div class="flex items-center gap-2">
                                <label class="cursor-pointer">
                                    <input type="radio" name="min_rating" value="all" class="sr-only peer" checked>
                                    <span class="px-5 py-2.5 border rounded-full text-sm font-medium border-zinc-200 text-zinc-500 hover:bg-zinc-50 hover:text-zinc-800 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 transition duration-200 block">
                                        Semua
                                    </span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="min_rating" value="4.0" class="sr-only peer">
                                    <span class="px-5 py-2.5 border rounded-full text-sm font-medium border-zinc-200 text-zinc-500 hover:bg-zinc-50 hover:text-zinc-800 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 transition duration-200 block">
                                        4.0+
                                    </span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="min_rating" value="4.5" class="sr-only peer">
                                    <span class="px-5 py-2.5 border rounded-full text-sm font-medium border-zinc-200 text-zinc-500 hover:bg-zinc-50 hover:text-zinc-800 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 transition duration-200 block">
                                        4.5+
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Maximum Distance Filter -->
                        <div class="space-y-2 mt-4">
                            <label class="text-xs font-bold text-zinc-500 tracking-wider uppercase">Jarak Maksimal</label>
                            <!-- Clickable Pill Buttons (Styled Radio Buttons) -->
                            <div class="flex items-center gap-2">
                                <label class="cursor-pointer">
                                    <input type="radio" name="max_distance" value="1" class="sr-only peer">
                                    <span class="px-5 py-2.5 border rounded-full text-sm font-medium border-zinc-200 text-zinc-500 hover:bg-zinc-50 hover:text-zinc-800 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 transition duration-200 block">
                                        1 km
                                    </span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="max_distance" value="5" class="sr-only peer" checked>
                                    <span class="px-5 py-2.5 border rounded-full text-sm font-medium border-zinc-200 text-zinc-500 hover:bg-zinc-50 hover:text-zinc-800 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 transition duration-200 block">
                                        5 km
                                    </span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="max_distance" value="10" class="sr-only peer">
                                    <span class="px-5 py-2.5 border rounded-full text-sm font-medium border-zinc-200 text-zinc-500 hover:bg-zinc-50 hover:text-zinc-800 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 transition duration-200 block">
                                        10 km
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="border-t border-zinc-100 my-6"></div>

                        <!-- Criteria Importance Select Elements -->
                        <div class="space-y-4">
                            <h3 class="text-xs font-bold text-zinc-500 tracking-wider uppercase">Tingkat Kepentingan Kriteria</h3>
                            
                            <!-- Price Dropdown -->
                            <div class="space-y-1.5">
                                <label for="price_importance" class="text-xs font-semibold text-zinc-500">Harga</label>
                                <div class="relative">
                                    <select name="price_importance" id="price_importance" class="w-full appearance-none bg-white border border-zinc-200 rounded-[12px] px-4 py-3 text-slate-800 font-medium focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition cursor-pointer pr-10">
                                        <option value="5">Sangat Penting</option>
                                        <option value="4">Penting</option>
                                        <option value="3" selected>Cukup Penting</option>
                                        <option value="2">Kurang Penting</option>
                                        <option value="1">Tidak Penting</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-zinc-400">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Facilities Dropdown -->
                            <div class="space-y-1.5">
                                <label for="facilities_importance" class="text-xs font-semibold text-zinc-500">Fasilitas</label>
                                <div class="relative">
                                    <select name="facilities_importance" id="facilities_importance" class="w-full appearance-none bg-white border border-zinc-200 rounded-[12px] px-4 py-3 text-slate-800 font-medium focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition cursor-pointer pr-10">
                                        <option value="5" selected>Sangat Penting</option>
                                        <option value="4">Penting</option>
                                        <option value="3">Cukup Penting</option>
                                        <option value="2">Kurang Penting</option>
                                        <option value="1">Tidak Penting</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-zinc-400">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Distance Dropdown -->
                            <div class="space-y-1.5">
                                <label for="distance_importance" class="text-xs font-semibold text-zinc-500">Jarak</label>
                                <div class="relative">
                                    <select name="distance_importance" id="distance_importance" class="w-full appearance-none bg-white border border-zinc-200 rounded-[12px] px-4 py-3 text-slate-800 font-medium focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition cursor-pointer pr-10">
                                        <option value="5">Sangat Penting</option>
                                        <option value="4" selected>Penting</option>
                                        <option value="3">Cukup Penting</option>
                                        <option value="2">Kurang Penting</option>
                                        <option value="1">Tidak Penting</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-zinc-400">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Ambience Dropdown -->
                            <div class="space-y-1.5">
                                <label for="ambience_importance" class="text-xs font-semibold text-zinc-500">Suasana</label>
                                <div class="relative">
                                    <select name="ambience_importance" id="ambience_importance" class="w-full appearance-none bg-white border border-zinc-200 rounded-[12px] px-4 py-3 text-slate-800 font-medium focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition cursor-pointer pr-10">
                                        <option value="5">Sangat Penting</option>
                                        <option value="4" selected>Penting</option>
                                        <option value="3">Cukup Penting</option>
                                        <option value="2">Kurang Penting</option>
                                        <option value="1">Tidak Penting</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-zinc-400">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button with green hover transition -->
                    <div class="mt-8 pt-4">
                        <button type="submit" class="w-full py-3.5 px-4 rounded-[12px] bg-brand-500 hover:bg-brand-600 text-white font-semibold transition-all duration-300 shadow-sm shadow-brand-500/10 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                            Cari Kafe Terbaik
                        </button>
                    </div>
                </form>
            </div>

            <!-- RIGHT PANEL: DYNAMIC RESULTS AREA (DEFAULT: EMPTY STATE) -->
            <div class="lg:col-span-8 flex flex-col h-full">
                <!-- DEFAULT EMPTY STATE CONTAINER (Awaiting Signal) -->
                <div id="empty-state" class="bg-white border border-zinc-200 rounded-[12px] p-8 flex flex-col items-center justify-center flex-1 h-[680px] shadow-sm">
                    <div class="w-24 h-24 rounded-full bg-zinc-100 flex items-center justify-center text-zinc-300 mb-6 animate-pulse">
                        <!-- Large soft icon representing awaiting signal -->
                        <svg class="w-12 h-12 stroke-[1.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M17 8h1a4 4 0 0 1 0 8h-1" />
                            <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight mb-2">Menunggu Preferensi</h3>
                    <p class="text-zinc-500 text-center max-w-sm leading-relaxed text-sm">
                        Pilih preferensi Anda di sebelah kiri untuk menemukan kafe terbaik yang paling cocok untuk Anda.
                    </p>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- E. SKELETON LOADING STATE                  -->
        <!-- ========================================== -->
        <div id="loading-state" class="hidden flex-1 p-8 max-w-[1080px] w-full mx-auto space-y-6">
            <!-- Skeleton weights banner -->
            <div class="bg-zinc-200/60 animate-pulse h-14 rounded-[12px] border border-zinc-200"></div>
            <!-- Skeleton cards -->
            <div class="space-y-6">
                <div class="bg-zinc-200/60 animate-pulse h-64 rounded-[12px] border border-zinc-200"></div>
                <div class="bg-zinc-200/60 animate-pulse h-64 rounded-[12px] border border-zinc-200"></div>
                <div class="bg-zinc-200/60 animate-pulse h-64 rounded-[12px] border border-zinc-200"></div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- D. DYNAMIC RANKED RESULTS VIEW (ACTIVE MODE)-->
        <!-- ========================================== -->
        <div id="results-view-container" class="hidden flex-1 p-8 max-w-[1080px] w-full mx-auto space-y-6 animate-fade-in">
            
            <!-- Weights applied banner -->
            <div class="bg-white border border-zinc-200 rounded-[12px] px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="text-brand-500">
                        <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <line x1="4" y1="21" x2="4" y2="14" />
                            <line x1="4" y1="10" x2="4" y2="3" />
                            <line x1="12" y1="21" x2="12" y2="12" />
                            <line x1="12" y1="8" x2="12" y2="3" />
                            <line x1="20" y1="21" x2="20" y2="16" />
                            <line x1="20" y1="12" x2="20" y2="3" />
                            <line x1="1" y1="14" x2="7" y2="14" />
                            <line x1="9" y1="8" x2="15" y2="8" />
                            <line x1="17" y1="16" x2="23" y2="16" />
                        </svg>
                    </span>
                    <span class="text-sm font-semibold text-slate-800">Bobot kriteria yang diterapkan</span>
                </div>
                
                <!-- Dynamic Weight Badges -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-600">
                        Harga <span id="weight-price" class="text-brand-700 font-bold ml-0.5">40%</span>
                    </span>
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-600">
                        Fasilitas <span id="weight-facilities" class="text-brand-700 font-bold ml-0.5">30%</span>
                    </span>
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-600">
                        Jarak <span id="weight-distance" class="text-brand-700 font-bold ml-0.5">20%</span>
                    </span>
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-600">
                        Suasana <span id="weight-ambience" class="text-brand-700 font-bold ml-0.5">10%</span>
                    </span>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- AHP-SAW EXPORTER CARD                      -->
            <!-- ========================================== -->
            <div class="bg-white border border-zinc-200 rounded-[12px] p-6 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4 animate-fade-in">
                <div class="space-y-1">
                    <div class="flex items-center gap-2.5">
                        <span class="text-emerald-500">
                            <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                        </span>
                        <h4 class="text-sm font-bold text-slate-800">Ekspor Lembar Perhitungan</h4>
                    </div>
                    <p class="text-xs text-zinc-400 font-medium">Unduh matriks prioritas bobot AHP, nilai kriteria ternormalisasi SAW, dan perhitungan skor akhir dalam lembar kerja Excel (.xlsx) yang dirancang secara profesional.</p>
                </div>
                
                <button id="btn-export-excel" class="py-3 px-6 rounded-[12px] bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-xs transition duration-200 shadow-sm shadow-emerald-500/10 cursor-pointer flex items-center gap-2 shrink-0 w-full md:w-auto justify-center">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <line x1="9" y1="3" x2="9" y2="21" />
                        <line x1="15" y1="3" x2="15" y2="21" />
                        <line x1="3" y1="9" x2="21" y2="9" />
                        <line x1="3" y1="15" x2="21" y2="15" />
                    </svg>
                    <span>Unduh Laporan AHP-SAW (.xlsx)</span>
                </button>
            </div>

            <!-- ============================================ -->
            <!-- CAFE RESULTS LIST CONTAINER                  -->
            <!-- ============================================ -->
            <div id="results-list" class="space-y-6">
                <!-- Ranked cafes rendered dynamically via AJAX -->
            </div>
        </div>

    </main>

    <!-- ========================================== -->
    <!-- INTERACTIVE JAVASCRIPT LOGIC               -->
    <!-- ========================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('preferencesForm');
            
            const searchViewContainer = document.getElementById('search-view-container');
            const resultsViewContainer = document.getElementById('results-view-container');
            const loadingState = document.getElementById('loading-state');
            const resultsList = document.getElementById('results-list');
            const searchInput = document.getElementById('search-input');
            const btnExportExcel = document.getElementById('btn-export-excel');
            const brandLogo = document.getElementById('brand-logo');

            // Store user geolocation if allowed
            let userLat = null;
            let userLon = null;
            
            // Global storage of the last calculated AHP-SAW payload for report export
            let lastCalculatedData = null;

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        userLat = position.coords.latitude;
                        userLon = position.coords.longitude;
                        console.log(`Geolocation captured: ${userLat}, ${userLon}`);
                    },
                    (error) => {
                        console.log("Browser Geolocation declined/unavailable. Falling back to search query.");
                    }
                );
            }

            // Reusable AHP-SAW results list renderer
            function renderCafesList(data) {
                lastCalculatedData = data;

                // 1. Update Weights Banner and Top Navbar Location
                document.getElementById('weight-price').textContent = `${data.weights.price}%`;
                document.getElementById('weight-facilities').textContent = `${data.weights.facilities}%`;
                document.getElementById('weight-distance').textContent = `${data.weights.distance}%`;
                document.getElementById('weight-ambience').textContent = `${data.weights.ambience}%`;
                
                const detectedLocationEl = document.getElementById('detected-location');
                if (detectedLocationEl) {
                    detectedLocationEl.textContent = data.center.address;
                }

                // 2. Clear results container
                resultsList.innerHTML = '';

                if (data.cafes.length === 0) {
                    resultsList.innerHTML = `
                        <div class="bg-white border border-zinc-200 rounded-[12px] p-12 text-center text-zinc-500 font-semibold shadow-sm flex flex-col items-center justify-center space-y-4">
                            <div class="w-16 h-16 rounded-full bg-zinc-50 flex items-center justify-center text-zinc-400">
                                <svg class="w-8 h-8 stroke-[1.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M17 8h1a4 4 0 0 1 0 8h-1" />
                                    <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Tidak ada cafe di sekitar</h3>
                            <p class="text-sm text-zinc-400 max-w-xs leading-relaxed font-normal">Tidak ada cafe yang memenuhi kriteria pencarian dalam radius yang Anda pilih.</p>
                        </div>
                    `;
                } else {
                    data.cafes.forEach((cafe, index) => {
                        const isRank1 = (index === 0);
                        
                        // Pick image (cycle mock files, or match known simulated names)
                        const imgMap = {
                            'The Brew Lab': '/images/brew_lab.png',
                            'Kaffeine': '/images/kaffeine.png',
                            'Ozone Coffee': '/images/ozone_coffee.png'
                        };
                        const imgSrc = imgMap[cafe.name] || 
                            (index % 3 === 0 ? '/images/brew_lab.png' : 
                            (index % 3 === 1 ? '/images/kaffeine.png' : '/images/ozone_coffee.png'));

                        // Setup descriptions to look high-end and detailed
                        let description = "Tempat populer dengan kopi luar biasa, fasilitas lengkap, dan suasana dinamis yang cocok untuk bekerja atau bersantai.";
                        if (cafe.name === 'The Brew Lab') {
                            description = "Roastery artisan dengan area tenang khusus dan Wi-Fi super cepat. Ideal untuk sesi kerja yang lama.";
                        } else if (cafe.name === 'Kaffeine') {
                            description = "Ruang modern yang rapi dengan fokus pada kopi single-origin pour-over. Pencahayaan yang bagus tetapi colokan listrik terbatas.";
                        } else if (cafe.name === 'Ozone Coffee') {
                            description = "Tempat industrial-chic yang ramai. Fasilitas luar biasa tetapi jarak dan tingkat kebisingan menurunkan skornya.";
                        } else if (cafe.facilities_score > 4.0 && cafe.distance < 1.5) {
                            description = "Ruang kerja kelas atas dengan internet ultra-cepat dan tempat duduk yang nyaman dekat dengan pusat pencarian Anda.";
                        } else if (cafe.facilities_score > 3.8) {
                            description = "Kedai kopi modern dan ramai dengan fasilitas luar biasa. Sangat direkomendasikan untuk kerja jarak jauh.";
                        } else if (cafe.price_level === 1) {
                            description = "Tempat nongkrong lingkungan sekitar yang ramah di kantong, menyajikan minuman luar biasa dengan harga yang sangat terjangkau.";
                        }

                        // Custom render tags
                        const tagsHtml = (cafe.tags || []).map(tag => {
                            let displayTag = tag;
                            if (tag === 'Fast Wi-Fi') displayTag = 'Wi-Fi Cepat';
                            else if (tag === 'WiFi Available') displayTag = 'Wi-Fi Tersedia';
                            else if (tag === 'Good Wi-Fi') displayTag = 'Wi-Fi Bagus';
                            else if (tag === 'Plentiful Seating') displayTag = 'Banyak Tempat Duduk';
                            else if (tag === 'Large Tables') displayTag = 'Meja Besar';
                            else if (tag === 'Work spaces') displayTag = 'Area Kerja';
                            else if (tag === 'Quiet') displayTag = 'Tenang';
                            else if (tag === 'Limited Outlets') displayTag = 'Colokan Terbatas';
                            else if (tag === 'Noisy') displayTag = 'Ramai/Bising';
                            else if (tag === 'Single Origin') displayTag = 'Single Origin';
                            else if (tag === 'Quiet Work') displayTag = 'Bekerja dengan Tenang';
                            else if (tag === 'AC') displayTag = 'AC';
                            else if (tag === 'Good Vibe') displayTag = 'Vibe Bagus';
                            else if (tag === 'Outdoor Seating') displayTag = 'Area Outdoor';
                            else if (tag === 'Premium Beans') displayTag = 'Biji Kopi Premium';
                            else if (tag === 'Comfortable Chairs') displayTag = 'Kursi Nyaman';

                            if (tag.startsWith('Rp') || tag.startsWith('> Rp')) {
                                return `
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="2" y="6" width="20" height="12" rx="2" />
                                            <circle cx="12" cy="12" r="2" />
                                            <line x1="6" y1="12" x2="6.01" y2="12" />
                                            <line x1="18" y1="12" x2="18.01" y2="12" />
                                        </svg>
                                        <span>${displayTag}</span>
                                    </span>
                                `;
                            }

                            if (tag === 'Fast Wi-Fi' || tag === 'WiFi Available' || tag === 'Good Wi-Fi') {
                                return `
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded bg-brand-50 text-brand-700 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 20h.01M8.5 16.5a5 5 0 017 0M5 13a10 10 0 0114 0M1.5 9.5a15 15 0 0121 0" />
                                        </svg>
                                        <span>${displayTag}</span>
                                    </span>
                                `;
                            }
                            if (tag === 'Plentiful Seating' || tag === 'Large Tables' || tag === 'Work spaces') {
                                return `
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded bg-zinc-100 text-zinc-600 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="4" y="4" width="16" height="16" rx="2" />
                                            <line x1="9" y1="9" x2="9" y2="15" />
                                            <line x1="15" y1="9" x2="15" y2="15" />
                                        </svg>
                                        <span>${displayTag}</span>
                                    </span>
                                `;
                            }
                            return `<span class="text-xs font-semibold px-2.5 py-1 rounded bg-zinc-100 text-zinc-600">${displayTag}</span>`;
                        }).join('');

                        // Star and ranking badges
                        const badgeHtml = isRank1 ? `
                            <div class="absolute top-4 left-4 z-10">
                                <span class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-brand-500 text-white text-xs font-bold shadow-md uppercase tracking-wider">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                    </svg>
                                    <span>Pilihan Terbaik</span>
                                </span>
                            </div>
                        ` : `
                            <div class="absolute top-4 left-4 z-10">
                                <span class="px-3.5 py-1.5 rounded-full bg-zinc-800 text-white text-xs font-bold shadow-md">
                                    #${index + 1}
                                </span>
                            </div>
                        `;

                        const cardClass = isRank1 ? 
                            "bg-emerald-50/10 border-2 border-brand-500 rounded-[12px] overflow-hidden flex flex-col md:flex-row shadow-md relative hover:shadow-lg transition-all duration-300" :
                            "bg-white border border-zinc-200 rounded-[12px] overflow-hidden flex flex-col md:flex-row shadow-sm hover:shadow-md transition-all duration-300 relative";

                        const cardHtml = `
                            <div class="${cardClass}">
                                ${badgeHtml}
                                
                                <!-- Left: Cafe Image -->
                                <div class="w-full md:w-80 h-52 md:h-auto shrink-0 relative overflow-hidden bg-zinc-100 block">
                                    <img src="${imgSrc}" alt="${cafe.name} interior" class="w-full h-full object-cover">
                                </div>

                                <!-- Right: Details content -->
                                <div class="flex-1 p-6 md:p-8 flex flex-col justify-between space-y-4">
                                    <div class="space-y-2">
                                        <!-- Title & Rating -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5">
                                                <h4 class="text-2xl font-bold text-slate-900 tracking-tight">${cafe.name}</h4>
                                            </div>
                                            <div class="flex items-center gap-1 text-sm font-semibold text-slate-800">
                                                <svg class="w-4 h-4 text-amber-500 fill-current" viewBox="0 0 24 24">
                                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                                </svg>
                                                <span>${cafe.rating.toFixed(1)}</span>
                                            </div>
                                        </div>

                                        <!-- Address & Distance -->
                                        <div class="flex items-center gap-2 text-zinc-400 text-sm font-semibold">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span>${cafe.distance} km dari lokasi Anda • ${cafe.address}</span>
                                        </div>

                                        <!-- Description -->
                                        <p class="text-sm text-zinc-500 leading-relaxed max-w-2xl font-medium">
                                            ${description}
                                        </p>
                                    </div>

                                    <!-- Amenities Tags -->
                                    <div class="flex flex-wrap items-center gap-2">
                                        ${tagsHtml}
                                    </div>

                                    <!-- SAW Score Progress Bar -->
                                    <div class="pt-4 border-t border-zinc-100">
                                        <div class="flex items-center justify-between text-sm font-bold text-slate-800 mb-2">
                                            <span class="uppercase tracking-wider text-zinc-400 text-xs font-bold">Skor Kecocokan</span>
                                            <span class="text-brand-600 text-base font-extrabold">${cafe.match_score}%</span>
                                        </div>
                                        <div class="w-full bg-zinc-100 rounded-full h-2 overflow-hidden">
                                            <div class="bg-brand-500 h-full rounded-full transition-all duration-1000 ease-out" id="score-bar-${index}" style="width: 0%"></div>
                                        </div>
                                        <!-- Rank Details -->
                                        <div class="flex items-center justify-between text-[11px] font-bold text-zinc-400 uppercase tracking-widest mt-2">
                                            <span>Peringkat ${index + 1}</span>
                                            <span class="text-slate-700">Skor: ${cafe.raw_score.toFixed(2)}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        `;
                        resultsList.insertAdjacentHTML('beforeend', cardHtml);
                    });
                }

                // 3. Transition views to display final results
                loadingState.classList.add('hidden');

                resultsViewContainer.classList.remove('hidden');

                // 4. Trigger progress bars width animations
                setTimeout(() => {
                    data.cafes.forEach((cafe, index) => {
                        const bar = document.getElementById(`score-bar-${index}`);
                        if (bar) {
                            bar.style.width = `${cafe.match_score}%`;
                        }
                    });
                }, 100);
            }

            // Interactive state toggle on Form Submit
            form.addEventListener('submit', (e) => {
                e.preventDefault(); 
                const params = new URLSearchParams({
                    min_rating: document.querySelector('input[name="min_rating"]:checked')?.value || 'all',
                    max_distance: document.querySelector('input[name="max_distance"]:checked')?.value || '5',
                    price_importance: document.getElementById('price_importance').value,
                    facilities_importance: document.getElementById('facilities_importance').value,
                    distance_importance: document.getElementById('distance_importance').value,
                    ambience_importance: document.getElementById('ambience_importance').value
                });

                // Append geolocation if captured
                if (userLat !== null && userLon !== null) {
                    params.append('lat', userLat);
                    params.append('lon', userLon);
                }

                // Append search query from search bar if entered
                const searchQuery = searchInput.value;
                if (searchQuery) {
                    params.append('search', searchQuery);
                }

                searchViewContainer.classList.add('hidden');
                loadingState.classList.remove('hidden');

                fetch(`/api/cafes?${params.toString()}`)
                    .then(response => response.json())
                    .then(data => renderCafesList(data))
                    .catch(err => {
                        console.error(err);
                        loadingState.classList.add('hidden');
                        searchViewContainer.classList.remove('hidden');
                    });
            });

            // Export Calculations to XLSX (ExcelJS Styled Workbook)
            btnExportExcel.addEventListener('click', async () => {
                if (!lastCalculatedData) return;
                
                try {
                    const workbook = new ExcelJS.Workbook();
                    const sheet = workbook.addWorksheet('AHP-SAW Report');
                    
                    // Enable gridlines
                    sheet.views = [{ showGridLines: true }];
                    
                    // Styles
                    const titleFont = { name: 'Segoe UI', size: 16, bold: true, color: { argb: 'FFFFFF' } };
                    const subtitleFont = { name: 'Segoe UI', size: 11, italic: true, color: { argb: 'E2E8F0' } };
                    const metaFont = { name: 'Segoe UI', size: 10, color: { argb: 'F1F5F9' } };
                    const sectionFont = { name: 'Segoe UI', size: 12, bold: true, color: { argb: '0D9E69' } };
                    const headerFont = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FFFFFF' } };
                    const boldFont = { name: 'Segoe UI', size: 10, bold: true };
                    const regularFont = { name: 'Segoe UI', size: 10 };
                    
                    const headerFill = { type: 'pattern', pattern: 'solid', fgColor: { argb: '0D9E69' } };
                    const subHeaderFill = { type: 'pattern', pattern: 'solid', fgColor: { argb: '1E293B' } };
                    const titleFill = { type: 'pattern', pattern: 'solid', fgColor: { argb: '064F34' } };
                    const zebraFill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'F8FAFC' } };
                    const highlightFill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'E6F7F0' } };
                    
                    const thinBorder = {
                        top: { style: 'thin', color: { argb: 'CBD5E1' } },
                        left: { style: 'thin', color: { argb: 'CBD5E1' } },
                        bottom: { style: 'thin', color: { argb: 'CBD5E1' } },
                        right: { style: 'thin', color: { argb: 'CBD5E1' } }
                    };

                    // Header Banner Block
                    sheet.mergeCells('A1:G1');
                    sheet.mergeCells('A2:G2');
                    sheet.mergeCells('A3:G3');
                    
                    const r1 = sheet.getCell('A1');
                    r1.value = 'SPK REKOMENDASI KAFE - METODE HYBRID AHP-SAW';
                    r1.font = titleFont;
                    r1.fill = titleFill;
                    r1.alignment = { horizontal: 'center', vertical: 'middle' };
                    
                    const r2 = sheet.getCell('A2');
                    r2.value = 'Laporan Perhitungan Sistem Pendukung Keputusan';
                    r2.font = subtitleFont;
                    r2.fill = titleFill;
                    r2.alignment = { horizontal: 'center', vertical: 'middle' };
                    
                    const r3 = sheet.getCell('A3');
                    r3.value = `Lokasi: ${lastCalculatedData.center.address} | Koordinat: ${lastCalculatedData.center.lat.toFixed(4)}, ${lastCalculatedData.center.lon.toFixed(4)}`;
                    r3.font = metaFont;
                    r3.fill = titleFill;
                    r3.alignment = { horizontal: 'center', vertical: 'middle' };
                    
                    sheet.getRow(1).height = 30;
                    sheet.getRow(2).height = 20;
                    sheet.getRow(3).height = 20;
                    
                    let currentRow = 5;
                    
                    // Section 1: AHP weights
                    sheet.getCell(`A${currentRow}`).value = '1. BOBOT KRITERIA (METODE AHP)';
                    sheet.getCell(`A${currentRow}`).font = sectionFont;
                    currentRow++;
                    
                    const weightHeaders = ['Kriteria', 'Jenis Kriteria', 'Nilai Kepentingan (1-5)', 'Bobot Hasil AHP'];
                    const wRow = sheet.addRow(weightHeaders);
                    wRow.eachCell(c => {
                        c.font = headerFont;
                        c.fill = subHeaderFill;
                        c.alignment = { horizontal: 'center', vertical: 'middle' };
                        c.border = thinBorder;
                    });
                    wRow.height = 24;
                    currentRow++;
                    
                    const ahpData = [
                        ['Price', 'Cost (Semakin murah semakin baik)', lastCalculatedData.importances.price, lastCalculatedData.weights.price / 100],
                        ['Facilities', 'Benefit (Semakin lengkap semakin baik)', lastCalculatedData.importances.facilities, lastCalculatedData.weights.facilities / 100],
                        ['Distance', 'Cost (Semakin dekat semakin baik)', lastCalculatedData.importances.distance, lastCalculatedData.weights.distance / 100],
                        ['Ambience', 'Benefit (Semakin nyaman semakin baik)', lastCalculatedData.importances.ambience, lastCalculatedData.weights.ambience / 100]
                    ];
                    
                    ahpData.forEach(row => {
                        const r = sheet.addRow(row);
                        r.getCell(1).font = boldFont;
                        r.getCell(1).border = thinBorder;
                        r.getCell(2).font = regularFont;
                        r.getCell(2).border = thinBorder;
                        r.getCell(3).font = regularFont;
                        r.getCell(3).alignment = { horizontal: 'center' };
                        r.getCell(3).border = thinBorder;
                        
                        const cellWeight = r.getCell(4);
                        cellWeight.font = boldFont;
                        cellWeight.numFormat = '0%';
                        cellWeight.alignment = { horizontal: 'center' };
                        cellWeight.border = thinBorder;
                        cellWeight.fill = highlightFill;
                        
                        r.height = 20;
                        currentRow++;
                    });
                    
                    currentRow += 2;
                    
                    // Section 2: Raw Decision Matrix
                    sheet.getCell(`A${currentRow}`).value = '2. MATRIKS KEPUTUSAN AWAL (RAW DATA)';
                    sheet.getCell(`A${currentRow}`).font = sectionFont;
                    currentRow++;
                    
                    const rawHeaders = ['Rank', 'Nama Kafe', 'Price Level (1-4)', 'Facilities (1-5)', 'Distance (km)', 'Ambience (1-5)', 'OSM Rating'];
                    const rawRow = sheet.addRow(rawHeaders);
                    rawRow.eachCell(c => {
                        c.font = headerFont;
                        c.fill = subHeaderFill;
                        c.alignment = { horizontal: 'center', vertical: 'middle' };
                        c.border = thinBorder;
                    });
                    rawRow.height = 24;
                    currentRow++;
                    
                    lastCalculatedData.cafes.forEach((c, idx) => {
                        const r = sheet.addRow([
                            idx + 1,
                            c.name,
                            c.price_level,
                            c.facilities_score,
                            c.distance,
                            c.ambience_score,
                            c.rating
                        ]);
                        
                        r.eachCell((cell, colIdx) => {
                            cell.font = colIdx === 2 ? boldFont : regularFont;
                            cell.border = thinBorder;
                            if (idx % 2 === 1) {
                                cell.fill = zebraFill;
                            }
                            if (colIdx !== 2) {
                                cell.alignment = { horizontal: 'center' };
                            }
                            if (colIdx === 5) {
                                cell.numFormat = '0.0 "km"';
                            } else if (colIdx === 4 || colIdx === 6 || colIdx === 7) {
                                cell.numFormat = '0.00';
                            }
                        });
                        r.height = 20;
                        currentRow++;
                    });
                    
                    currentRow += 2;
                    
                    // Section 3: Normalized Matrix
                    sheet.getCell(`A${currentRow}`).value = '3. MATRIKS TERNORMALISASI (NORMALIZATION)';
                    sheet.getCell(`A${currentRow}`).font = sectionFont;
                    currentRow++;
                    
                    const normHeaders = ['Rank', 'Nama Kafe', 'Price (Cost)', 'Facilities (Benefit)', 'Distance (Cost)', 'Ambience (Benefit)'];
                    const normRow = sheet.addRow(normHeaders);
                    normRow.eachCell(c => {
                        c.font = headerFont;
                        c.fill = subHeaderFill;
                        c.alignment = { horizontal: 'center', vertical: 'middle' };
                        c.border = thinBorder;
                    });
                    normRow.height = 24;
                    currentRow++;
                    
                    lastCalculatedData.cafes.forEach((c, idx) => {
                        const r = sheet.addRow([
                            idx + 1,
                            c.name,
                            c.norm_price,
                            c.norm_facilities,
                            c.norm_distance,
                            c.norm_ambience
                        ]);
                        
                        r.eachCell((cell, colIdx) => {
                            cell.font = colIdx === 2 ? boldFont : regularFont;
                            cell.border = thinBorder;
                            if (idx % 2 === 1) {
                                cell.fill = zebraFill;
                            }
                            if (colIdx !== 2) {
                                cell.alignment = { horizontal: 'center' };
                            }
                            if (colIdx >= 3) {
                                cell.numFormat = '0.0000';
                            }
                        });
                        r.height = 20;
                        currentRow++;
                    });
                    
                    currentRow += 2;
                    
                    // Section 4: Final Scores and Rank
                    sheet.getCell(`A${currentRow}`).value = '4. PERINGKAT & SKOR AKHIR (SAW SCORE)';
                    sheet.getCell(`A${currentRow}`).font = sectionFont;
                    currentRow++;
                    
                    const rankHeaders = ['Rank', 'Nama Kafe', 'Skor Akhir (SAW)', 'Persentase Match'];
                    const rankRow = sheet.addRow(rankHeaders);
                    rankRow.eachCell(c => {
                        c.font = headerFont;
                        c.fill = headerFill;
                        c.alignment = { horizontal: 'center', vertical: 'middle' };
                        c.border = thinBorder;
                    });
                    rankRow.height = 24;
                    currentRow++;
                    
                    lastCalculatedData.cafes.forEach((c, idx) => {
                        const isRank1 = idx === 0;
                        const r = sheet.addRow([
                            idx + 1,
                            c.name,
                            c.raw_score,
                            c.match_score / 100
                        ]);
                        
                        r.eachCell((cell, colIdx) => {
                            cell.font = (isRank1 || colIdx === 2) ? boldFont : regularFont;
                            cell.border = thinBorder;
                            
                            if (isRank1) {
                                cell.fill = highlightFill;
                            } else if (idx % 2 === 1) {
                                cell.fill = zebraFill;
                            }
                            
                            if (colIdx !== 2) {
                                cell.alignment = { horizontal: 'center' };
                            }
                            
                            if (colIdx === 3) {
                                cell.numFormat = '0.0000';
                            } else if (colIdx === 4) {
                                cell.numFormat = '0%';
                            }
                        });
                        r.height = 20;
                        currentRow++;
                    });
                    
                    // Set column widths
                    sheet.columns.forEach((col, colIdx) => {
                        let maxLen = 12;
                        col.eachCell({ includeEmpty: false }, cell => {
                            // Don't calculate width from the title rows (which are merged)
                            if (cell.row > 3 && cell.value) {
                                const len = cell.value.toString().length;
                                if (len > maxLen) maxLen = len;
                            }
                        });
                        col.width = maxLen + 4;
                    });
                    
                    // Generate and Download
                    const buffer = await workbook.xlsx.writeBuffer();
                    const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                    const link = document.createElement("a");
                    link.href = URL.createObjectURL(blob);
                    
                    const cleanAddress = lastCalculatedData.center.address.replace(/[^a-zA-Z0-9]/g, '_');
                    link.download = `Laporan_Rekomendasi_Kafe_${cleanAddress}.xlsx`;
                    link.click();
                } catch (error) {
                    console.error("Failed to generate Excel file: ", error);
                    alert("Gagal membuat file Excel. Silakan coba kembali.");
                }
            });


            if (brandLogo) {
                brandLogo.addEventListener('click', (e) => {
                    e.preventDefault();
                    resultsList.innerHTML = '';
                    resultsViewContainer.classList.add('hidden');
                    searchViewContainer.classList.remove('hidden');
                });
            }
        });
    </script>
</body>
</html>
