<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        <div class="w-64 bg-slate-900 text-slate-300 hidden md:flex flex-col">
            <div class="h-16 flex items-center justify-center bg-slate-950 text-white font-bold text-xl tracking-wider">
                <i class="fa-solid fa-graduation-cap mr-2 text-indigo-400"></i> SIAKAD UNSUR
            </div>
            <div class="flex-1 overflow-y-auto py-4 px-3">
                <div class="text-xs font-semibold text-slate-500 uppercase px-3 mb-2">Menu Utama</div>
                <nav class="space-y-1">
                    
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ Request::is('admin/dashboard') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800 hover:text-white' }} transition-all">
                        <i class="fa-solid fa-chart-pie mr-3 {{ Request::is('admin/dashboard') ? 'text-indigo-400' : 'text-slate-400' }} text-base w-5 text-center"></i> Dashboard
                    </a>
                    
                    <a href="{{ route('mahasiswa.index') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ Request::is('admin/mahasiswa*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800 hover:text-white' }} transition-all">
                        <i class="fa-solid fa-users mr-3 {{ Request::is('admin/mahasiswa*') ? 'text-indigo-400' : 'text-slate-400' }} text-base w-5 text-center"></i> Data Mahasiswa
                    </a>
                    
                    <a href="{{ route('dosen.index') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ Request::is('admin/dosen*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800 hover:text-white' }} transition-all">
                        <i class="fa-solid fa-user-tie mr-3 {{ Request::is('admin/dosen*') ? 'text-indigo-400' : 'text-slate-400' }} text-base w-5 text-center"></i> Data Dosen
                    </a>
                    
                    <a href="{{ route('matakuliah.index') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ Request::is('admin/matakuliah*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800 hover:text-white' }} transition-all">
                        <i class="fa-solid fa-book mr-3 {{ Request::is('admin/matakuliah*') ? 'text-indigo-400' : 'text-slate-400' }} text-base w-5 text-center"></i> Mata Kuliah
                    </a>

                    <a href="{{ route('jadwal.index') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ Request::is('admin/jadwal*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800 hover:text-white' }} transition-all">
                        <i class="fa-solid fa-calendar-days mr-3 {{ Request::is('admin/jadwal*') ? 'text-indigo-400' : 'text-slate-400' }} text-base w-5 text-center"></i> Jadwal Kuliah
                    </a>

                    <a href="{{ route('krs.index') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium {{ Request::is('admin/krs*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800 hover:text-white' }} transition-all">
                        <i class="fa-solid fa-graduation-cap mr-3 {{ Request::is('admin/krs*') ? 'text-indigo-400' : 'text-slate-400' }} text-base w-5 text-center"></i> KRS Mahasiswa
                    </a>

                </nav>
            </div>
            <div class="p-4 border-t border-slate-800 bg-slate-950">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold text-sm">
                        MB
                    </div>
                    <div class="ml-3">
                        <p class="text-xs font-medium text-white">Moch Baariq</p>
                        <p class="text-[10px] text-slate-500">Administrator</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10">
                <button class="text-slate-500 md:hidden"><i class="fa-solid fa-bars text-xl"></i></button>
                <div class="flex items-center space-x-4 ml-auto">
                    <span class="text-sm font-medium text-slate-700">Selamat Datang, Admin</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-700 transition-all flex items-center">
                            <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>