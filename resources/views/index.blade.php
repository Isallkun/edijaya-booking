<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Edi Jaya Sports - Lapangan Terbaik Patuguran</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#A9001F",
                        secondary: "#2D3748",
                        "background-light": "#FFFFFF",
                        "background-dark": "#1A202C",
                        "surface-light": "#F7FAFC",
                        "surface-dark": "#2D3748",
                    },
                    fontFamily: {
                        display: ['Inter', 'sans-serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                        'xl': '0.75rem',
                        '2xl': '1rem',
                    },
                    backgroundImage: {
                        'hero-gradient': 'linear-gradient(to right, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.3) 100%)',
                    }
                },
            },
        };
    </script>
</head>
<body class="font-sans text-gray-800 bg-background-light dark:bg-background-dark dark:text-gray-100 transition-colors duration-200">
    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <span class="material-icons-outlined text-primary text-3xl">sports_soccer</span>
                    <span class="font-display font-bold text-2xl tracking-tight text-primary">
                        Edi Jaya <span class="text-gray-800 dark:text-white font-medium">Sports</span>
                    </span>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors" href="#facilities">Fasilitas</a>
                    <a class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors" href="#schedule">Jadwal</a>
                    <a class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors" href="#gallery">Galeri</a>
                    <a class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-colors" href="#contact">Kontak</a>
                </div>
                <div class="hidden md:flex items-center gap-4">
                    <a class="bg-primary hover:bg-red-700 text-white px-6 py-2.5 rounded-full text-sm font-semibold transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center gap-2" href="#">
                        <span class="material-icons-outlined text-lg">event_available</span>
                        Pesan Sekarang
                    </a>
                </div>
                <div class="md:hidden flex items-center">
                    <button class="text-gray-600 dark:text-gray-300 hover:text-primary p-2">
                        <span class="material-icons-outlined text-2xl">menu</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative h-screen min-h-[600px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img alt="Lapangan Futsal Edi Jaya Sports view" class="w-full h-full object-cover object-center" src="{{ asset('images/lapangan-edijaya.jpg') }}"/>
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/50 to-black/70"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-16">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white text-xs font-semibold uppercase tracking-wider mb-6 animate-fade-in-up">
                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                    Buka 24 Jam
                </div>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-display font-extrabold text-white leading-tight mb-6 drop-shadow-sm">
                    Lapangan Edi Jaya, <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-300">Patuguran</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-xl font-light leading-relaxed">
                    Main nyaman di lapangan terbaik Patuguran. Rumput sintetis berkualitas internasional, fasilitas lengkap, dan parkir luas. Booking jadwalmu sekarang, tanpa ribet.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a class="group bg-primary hover:bg-red-700 text-white px-8 py-4 rounded-xl text-base font-semibold transition-all shadow-lg hover:shadow-primary/30 flex items-center justify-center gap-2 transform hover:-translate-y-1" href="#schedule">
                        <span class="material-icons-outlined group-hover:animate-bounce">calendar_today</span>
                        Lihat Jadwal Tersedia
                    </a>
                    <a class="bg-white hover:bg-gray-100 text-gray-900 px-8 py-4 rounded-xl text-base font-semibold transition-all shadow-lg flex items-center justify-center gap-2 transform hover:-translate-y-1" href="#facilities">
                        <span class="material-icons-outlined">info</span>
                        Info Fasilitas
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section id="facilities" class="py-20 bg-surface-light dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-primary font-bold tracking-wider uppercase text-sm">Kenapa Edi Jaya Sports?</span>
                <h2 class="mt-3 text-3xl md:text-4xl font-display font-bold text-gray-900 dark:text-white">Main Lebih Seru, Fasilitas Juara</h2>
                <p class="mt-4 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">
                    Kami menyediakan pengalaman bermain olahraga terbaik di Patuguran dengan standar fasilitas yang terjamin kebersihannya dan kualitasnya.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 dark:border-gray-700 group">
                    <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-icons-outlined text-primary text-3xl">grass</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Rumput Sintetis Premium</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Menggunakan rumput sintetis standar FIFA yang empuk dan aman, meminimalisir cedera saat bermain intens.
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 dark:border-gray-700 group">
                    <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-icons-outlined text-primary text-3xl">lightbulb</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Penerangan LED Terang</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Main malam serasa siang dengan sistem pencahayaan LED merata di seluruh sudut lapangan tanpa silau.
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 dark:border-gray-700 group">
                    <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-icons-outlined text-primary text-3xl">local_cafe</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Kantin &amp; Area Santai</h3>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                        Istirahat nyaman setelah main di area kantin yang luas dengan berbagai pilihan minuman dingin dan snack.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section id="schedule" class="py-20 bg-white dark:bg-background-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-primary font-bold tracking-wider uppercase text-sm">Jadwal Lapangan</span>
                <h2 class="mt-3 text-3xl md:text-4xl font-display font-bold text-gray-900 dark:text-white">Jadwal Hari Ini</h2>
                <p class="mt-4 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">
                    Cek ketersediaan lapangan dan booking slot yang masih kosong
                </p>
            </div>

            <!-- Schedule Header -->
            <div class="bg-primary rounded-t-2xl p-6 mb-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-icons-outlined text-white text-3xl">sports_soccer</span>
                        <div>
                            <h3 class="text-white font-bold text-xl">Lapangan Futsal Edi Jaya</h3>
                            <p class="text-white/80 text-sm">{{ date('l, d F Y') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-white/80 text-xs uppercase tracking-wide">Harga per Jam</p>
                        <p class="text-white font-bold text-xl">Rp 150.000</p>
                    </div>
                </div>
            </div>

            <!-- Marquee Schedule Cards -->
            <div class="bg-surface-light dark:bg-gray-800 rounded-b-2xl shadow-lg border-x border-b border-gray-200 dark:border-gray-700 p-6 overflow-hidden">
                <style>
                    @keyframes marquee {
                        0% { transform: translateX(0); }
                        100% { transform: translateX(-50%); }
                    }
                    .marquee-container {
                        display: flex;
                        animation: marquee 30s linear infinite;
                    }
                    .marquee-container:hover {
                        animation-play-state: paused;
                    }
                </style>
                
                <div class="flex gap-4 marquee-container">
                    <!-- First Set -->
                    <div class="flex gap-4 flex-shrink-0">
                    <!-- Time Slot 1 - Booked -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-red-200 dark:border-red-900 min-w-[280px] hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">08:00</span>
                            <span class="bg-red-100 dark:bg-red-900/30 text-primary px-3 py-1 rounded-full text-xs font-bold">Sedang Main</span>
                        </div>
                        <div class="space-y-2">
                            <p class="font-semibold text-gray-900 dark:text-white text-sm">FC Patuguran vs Edi Jaya FC</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Dibooking: Ahmad Rizki</p>
                        </div>
                    </div>

                    <!-- Time Slot 2 - Available -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-green-200 dark:border-green-900 min-w-[280px] hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">09:00</span>
                            <span class="bg-green-100 dark:bg-green-900/30 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                        </div>
                        <div class="space-y-2 mb-3">
                            <p class="font-semibold text-green-600 text-sm">Lapangan Kosong</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Siap untuk dibooking</p>
                        </div>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">
                            Booking Sekarang
                        </button>
                    </div>

                    <!-- Time Slot 3 - Booked -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-blue-200 dark:border-blue-900 min-w-[280px] hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">10:00</span>
                            <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">Akan Datang</span>
                        </div>
                        <div class="space-y-2">
                            <p class="font-semibold text-gray-900 dark:text-white text-sm">Garuda FC vs Nusantara United</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Dibooking: Budi Santoso</p>
                        </div>
                    </div>

                    <!-- Time Slot 4 - Available -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-green-200 dark:border-green-900 min-w-[280px] hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">11:00</span>
                            <span class="bg-green-100 dark:bg-green-900/30 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                        </div>
                        <div class="space-y-2 mb-3">
                            <p class="font-semibold text-green-600 text-sm">Lapangan Kosong</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Siap untuk dibooking</p>
                        </div>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">
                            Booking Sekarang
                        </button>
                    </div>

                    <!-- Time Slot 5 - Booked -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-blue-200 dark:border-blue-900 min-w-[280px] hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">13:00</span>
                            <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">Akan Datang</span>
                        </div>
                        <div class="space-y-2">
                            <p class="font-semibold text-gray-900 dark:text-white text-sm">Juventus FC vs Real Madrid</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Dibooking: Dedi Kurniawan</p>
                        </div>
                    </div>

                    <!-- Time Slot 6 - Available -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-green-200 dark:border-green-900 min-w-[280px] hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">14:00</span>
                            <span class="bg-green-100 dark:bg-green-900/30 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                        </div>
                        <div class="space-y-2 mb-3">
                            <p class="font-semibold text-green-600 text-sm">Lapangan Kosong</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Siap untuk dibooking</p>
                        </div>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">
                            Booking Sekarang
                        </button>
                    </div>

                    <!-- Time Slot 7 - Booked -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-blue-200 dark:border-blue-900 min-w-[280px] hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">15:00</span>
                            <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">Akan Datang</span>
                        </div>
                        <div class="space-y-2">
                            <p class="font-semibold text-gray-900 dark:text-white text-sm">Barcelona FC vs Chelsea FC</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Dibooking: Eko Prasetyo</p>
                        </div>
                    </div>

                    <!-- Time Slot 8 - Available -->
                    <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-green-200 dark:border-green-900 w-[280px] hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">16:00</span>
                            <span class="bg-green-100 dark:bg-green-900/30 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                        </div>
                        <div class="space-y-2 mb-3">
                            <p class="font-semibold text-green-600 text-sm">Lapangan Kosong</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Siap untuk dibooking</p>
                        </div>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">
                            Booking Sekarang
                        </button>
                    </div>
                    </div>

                    <!-- Duplicate Set for Seamless Loop -->
                    <div class="flex gap-4 flex-shrink-0">
                        <!-- Duplicate all 8 slots -->
                        <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-red-200 dark:border-red-900 w-[280px] hover:shadow-lg transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">08:00</span>
                                <span class="bg-red-100 dark:bg-red-900/30 text-primary px-3 py-1 rounded-full text-xs font-bold">Sedang Main</span>
                            </div>
                            <div class="space-y-2">
                                <p class="font-semibold text-gray-900 dark:text-white text-sm">FC Patuguran vs Edi Jaya FC</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Dibooking: Ahmad Rizki</p>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-green-200 dark:border-green-900 w-[280px] hover:shadow-lg transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">09:00</span>
                                <span class="bg-green-100 dark:bg-green-900/30 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                            </div>
                            <div class="space-y-2 mb-3">
                                <p class="font-semibold text-green-600 text-sm">Lapangan Kosong</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Siap untuk dibooking</p>
                            </div>
                            <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">
                                Booking Sekarang
                            </button>
                        </div>
                        <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-blue-200 dark:border-blue-900 w-[280px] hover:shadow-lg transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">10:00</span>
                                <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">Akan Datang</span>
                            </div>
                            <div class="space-y-2">
                                <p class="font-semibold text-gray-900 dark:text-white text-sm">Garuda FC vs Nusantara United</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Dibooking: Budi Santoso</p>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-green-200 dark:border-green-900 w-[280px] hover:shadow-lg transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">11:00</span>
                                <span class="bg-green-100 dark:bg-green-900/30 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                            </div>
                            <div class="space-y-2 mb-3">
                                <p class="font-semibold text-green-600 text-sm">Lapangan Kosong</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Siap untuk dibooking</p>
                            </div>
                            <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">
                                Booking Sekarang
                            </button>
                        </div>
                        <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-blue-200 dark:border-blue-900 w-[280px] hover:shadow-lg transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">13:00</span>
                                <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">Akan Datang</span>
                            </div>
                            <div class="space-y-2">
                                <p class="font-semibold text-gray-900 dark:text-white text-sm">Juventus FC vs Real Madrid</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Dibooking: Dedi Kurniawan</p>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-green-200 dark:border-green-900 w-[280px] hover:shadow-lg transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">14:00</span>
                                <span class="bg-green-100 dark:bg-green-900/30 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                            </div>
                            <div class="space-y-2 mb-3">
                                <p class="font-semibold text-green-600 text-sm">Lapangan Kosong</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Siap untuk dibooking</p>
                            </div>
                            <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">
                                Booking Sekarang
                            </button>
                        </div>
                        <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-blue-200 dark:border-blue-900 w-[280px] hover:shadow-lg transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">15:00</span>
                                <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">Akan Datang</span>
                            </div>
                            <div class="space-y-2">
                                <p class="font-semibold text-gray-900 dark:text-white text-sm">Barcelona FC vs Chelsea FC</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Dibooking: Eko Prasetyo</p>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-gray-700 rounded-xl p-4 border-2 border-green-200 dark:border-green-900 w-[280px] hover:shadow-lg transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">16:00</span>
                                <span class="bg-green-100 dark:bg-green-900/30 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                            </div>
                            <div class="space-y-2 mb-3">
                                <p class="font-semibold text-green-600 text-sm">Lapangan Kosong</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Siap untuk dibooking</p>
                            </div>
                            <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-sm font-semibold transition-colors">
                                Booking Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white px-8 py-3.5 rounded-xl font-bold transition-all shadow-md hover:shadow-lg" href="#">
                    Lihat Jadwal Minggu Ini
                    <span class="material-icons-outlined text-lg">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-20 bg-white dark:bg-background-dark overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                <div>
                    <span class="text-primary font-bold tracking-wider uppercase text-sm">Galeri Lapangan</span>
                    <h2 class="mt-2 text-3xl md:text-4xl font-display font-bold text-gray-900 dark:text-white">Suasana di Edi Jaya Sports</h2>
                </div>
                <a class="text-primary font-semibold flex items-center gap-1 hover:gap-3 transition-all" href="#">
                    Lihat Semua Foto 
                    <span class="material-icons-outlined text-sm">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 h-96 md:h-[500px]">
                <div class="lg:col-span-2 lg:row-span-2 relative group overflow-hidden rounded-2xl cursor-pointer">
                    <img alt="Lapangan Futsal Edi Jaya - View Utama" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://images.unsplash.com/photo-1624880357913-a8539238245b?w=800&q=80"/>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-80"></div>
                    <div class="absolute bottom-6 left-6">
                        <span class="bg-primary text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block">Lapangan Futsal</span>
                        <h3 class="text-white text-xl font-bold">Rumput Sintetis Premium</h3>
                    </div>
                </div>
                <div class="relative group overflow-hidden rounded-2xl cursor-pointer">
                    <img alt="Suasana Pertandingan" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=400&q=80"/>
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
                    <div class="absolute bottom-4 left-4">
                        <span class="bg-white/90 text-gray-900 text-xs font-bold px-2 py-1 rounded">Pertandingan</span>
                    </div>
                </div>
                <div class="relative group overflow-hidden rounded-2xl cursor-pointer">
                    <img alt="Penerangan LED Terang" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://images.unsplash.com/photo-1551958219-acbc608c6377?w=400&q=80"/>
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
                    <div class="absolute bottom-4 left-4">
                        <span class="bg-white/90 text-gray-900 text-xs font-bold px-2 py-1 rounded">Lighting</span>
                    </div>
                </div>
                <div class="relative group overflow-hidden rounded-2xl cursor-pointer">
                    <img alt="Fasilitas Tribun" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://images.unsplash.com/photo-1459865264687-595d652de67e?w=400&q=80"/>
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
                    <div class="absolute bottom-4 left-4">
                        <span class="bg-white/90 text-gray-900 text-xs font-bold px-2 py-1 rounded">Tribun</span>
                    </div>
                </div>
                <div class="relative group overflow-hidden rounded-2xl cursor-pointer">
                    <img alt="Area Kantin & Parkir" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?w=400&q=80"/>
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
                    <div class="absolute bottom-4 left-4">
                        <span class="bg-white/90 text-gray-900 text-xs font-bold px-2 py-1 rounded">Fasilitas</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8">
                <div class="flex items-center gap-2 mb-4 md:mb-0">
                    <span class="material-icons-outlined text-primary text-3xl">sports_soccer</span>
                    <span class="font-display font-bold text-2xl tracking-tight text-gray-900 dark:text-white">
                        Edi Jaya <span class="text-gray-500">Sports</span>
                    </span>
                </div>
                <div class="flex gap-6">
                    <a class="text-gray-400 hover:text-primary transition-colors" href="#">
                        <span class="sr-only">Instagram</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.072 3.269.156 5.023 1.938 5.18 5.181.06 1.264.07 1.645.07 4.849 0 3.205-.012 3.584-.072 4.849-.157 3.269-1.939 5.023-5.18 5.18-1.265.06-1.645.07-4.85.07-3.204 0-3.584-.012-4.849-.072-3.269-.156-5.023-1.938-5.181-5.18-.059-1.265-.069-1.645-.069-4.85 0-3.204.01-3.584.069-4.849.156-3.269 1.938-5.023 5.181-5.18 1.265-.06 1.644-.072 4.849-.072zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path>
                        </svg>
                    </a>
                    <a class="text-gray-400 hover:text-primary transition-colors" href="#">
                        <span class="sr-only">Facebook</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="border-t border-gray-200 dark:border-gray-800 pt-8 flex flex-col md:flex-row justify-between text-sm text-gray-500 dark:text-gray-400">
                <p>&copy; {{ date('Y') }} Edi Jaya Sports. All rights reserved.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a class="hover:text-gray-900 dark:hover:text-white" href="#">Privacy Policy</a>
                    <a class="hover:text-gray-900 dark:hover:text-white" href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
