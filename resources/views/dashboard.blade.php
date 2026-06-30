<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Portal Mahasiswa</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        <div class="w-64 bg-indigo-950 text-slate-300 flex flex-col hidden md:flex">
            <div class="h-16 flex items-center justify-center bg-indigo-900 text-white font-bold text-xl tracking-wider border-b border-indigo-800">
                <i class="fa-solid fa-graduation-cap mr-2 text-amber-400"></i> PORTAL MHS
            </div>
            <div class="flex-1 overflow-y-auto py-4 px-3">
                <div class="text-xs font-semibold text-indigo-400 uppercase px-3 mb-2 tracking-wider">Menu Akademik</div>
                <nav class="space-y-1" id="sidebar-nav">
                    <button onclick="switchTab('profil')" id="btn-profil" class="w-full flex items-center px-3 py-2.5 rounded-lg text-sm font-medium bg-indigo-800 text-white transition-all text-left">
                        <i class="fa-solid fa-gauge mr-3 text-amber-400 text-base w-5 text-center"></i> Ringkasan Profil
                    </button>
                    <button onclick="switchTab('krs')" id="btn-krs" class="w-full flex items-center px-3 py-2.5 rounded-lg text-sm font-medium hover:bg-indigo-900 hover:text-white transition-all text-left">
                        <i class="fa-solid fa-file-invoice mr-3 text-slate-400 text-base w-5 text-center"></i> Kartu Rencana Studi (KRS)
                    </button>
                    <button onclick="switchTab('nilai')" id="btn-nilai" class="w-full flex items-center px-3 py-2.5 rounded-lg text-sm font-medium hover:bg-indigo-900 hover:text-white transition-all text-left">
                        <i class="fa-solid fa-chart-simple mr-3 text-slate-400 text-base w-5 text-center"></i> Transkrip Nilai
                    </button>
                </nav>
            </div>
            <div class="p-4 bg-indigo-900 border-t border-indigo-800">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-indigo-950 font-bold text-sm">
                        M
                    </div>
                    <div class="ml-3">
                        <p class="text-xs font-medium text-white truncate w-36">{{ $user->name }}</p>
                        <p class="text-[10px] text-indigo-300 uppercase font-semibold">{{ $user->role }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10 border-b border-slate-200">
                <button class="text-slate-500 md:hidden"><i class="fa-solid fa-bars text-xl"></i></button>
                <div class="flex items-center space-x-4 ml-auto">
                    <div class="text-right hidden sm:block">
                        <span class="text-xs text-slate-400 block">Tahun Akademik</span>
                        <span class="text-xs font-semibold text-slate-700 bg-slate-100 px-2 py-0.5 rounded">2024/2025 Genap</span>
                    </div>
                    <div class="h-8 w-px bg-slate-200"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-rose-600 hover:text-rose-800 transition-all flex items-center bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg">
                            <i class="fa-solid fa-right-from-bracket mr-1.5"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                <div class="max-w-5xl mx-auto">
                    
                    <div id="tab-profil" class="tab-content space-y-6">
                        <div class="bg-gradient-to-r from-indigo-800 to-indigo-950 rounded-2xl shadow-md p-6 text-white relative overflow-hidden">
                            <div class="z-10 relative">
                                <span class="bg-indigo-700/60 text-amber-400 text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Portal Akademik</span>
                                <h1 class="text-2xl md:text-3xl font-extrabold mt-2 tracking-tight">Selamat Datang Kembali, {{ $user->name }}!</h1>
                                <p class="text-indigo-200 text-sm mt-1 max-w-xl">Akses info rencana studi, jadwal kuliah, dan pantau bimbingan dosen wali secara berkala di sini.</p>
                            </div>
                            <i class="fa-solid fa-graduation-cap absolute -right-6 -bottom-8 text-9xl text-indigo-700/20 transform -rotate-12"></i>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                                    <h3 class="font-bold text-slate-800 flex items-center"><i class="fa-solid fa-id-card mr-2 text-indigo-600"></i> Informasi Identitas</h3>
                                    <span class="text-xs bg-emerald-50 text-emerald-700 font-semibold px-2.5 py-0.5 rounded-full border border-emerald-100">Status Aktif</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-xs text-slate-400 block uppercase font-medium">Nama Lengkap</span>
                                        <span class="font-semibold text-slate-800">{{ $mahasiswa ? $mahasiswa->nama : $user->name }}</span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-slate-400 block uppercase font-medium">Nomor Pokok Mahasiswa (NPM)</span>
                                        <span class="font-mono font-bold text-indigo-600 text-base">{{ $mahasiswa ? $mahasiswa->npm : 'Belum Disinkronkan' }}</span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-slate-400 block uppercase font-medium">Alamat Email</span>
                                        <span class="font-medium text-slate-600">{{ $user->email }}</span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-slate-400 block uppercase font-medium">Dosen Wali (Relasi Eloquent)</span>
                                        <span class="inline-flex items-center font-semibold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-100 mt-0.5">
                                            <i class="fa-solid fa-user-tie mr-1 text-xs"></i>
                                            {{ $mahasiswa && $mahasiswa->dosen ? $mahasiswa->dosen->nama : 'Belum ditentukan' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4 flex items-center">
                                        <i class="fa-solid fa-chart-line mr-2 text-amber-500"></i> Ringkasan SKS
                                    </h3>
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-center bg-slate-50 p-2.5 rounded-lg">
                                            <span class="text-xs font-medium text-slate-500">Beban KRS Semester Ini</span>
                                            <span class="text-sm font-bold text-slate-800">24 SKS</span>
                                        </div>
                                        <div class="flex justify-between items-center bg-slate-50 p-2.5 rounded-lg">
                                            <span class="text-xs font-medium text-slate-500">Total SKS Diambil</span>
                                            <span class="text-sm font-bold text-slate-800">24 SKS</span>
                                        </div>
                                    </div>
                                </div>
                                <button onclick="switchTab('krs')" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-xs py-2 rounded-lg transition-all mt-4">
                                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Lihat Detail KRS
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="tab-krs" class="tab-content hidden space-y-4">
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                            <h2 class="text-xl font-bold text-slate-800 mb-2"><i class="fa-solid fa-file-invoice text-indigo-600 mr-2"></i> Kartu Rencana Studi (KRS)</h2>
                            <p class="text-sm text-slate-500 mb-4">Daftar mata kuliah yang kamu kontrak pada semester ini berjalan.</p>
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                                        <th class="p-3">Kode MK</th>
                                        <th class="p-3">Mata Kuliah</th>
                                        <th class="p-3">SKS</th>
                                        <th class="p-3">Dosen Pengampu</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr>
                                        <td class="p-3 font-mono">INF2401</td>
                                        <td class="p-3 font-medium text-slate-900">Pemrograman Web Lanjut (PWL)</td>
                                        <td class="p-3">4 SKS</td>
                                        <td class="p-3">{{ $mahasiswa && $mahasiswa->dosen ? $mahasiswa->dosen->nama : 'Dosen Pengampu' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div id="tab-nilai" class="tab-content hidden space-y-4">
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                            <h2 class="text-xl font-bold text-slate-800 mb-2"><i class="fa-solid fa-chart-simple text-indigo-600 mr-2"></i> Hasil Studi & Transkrip</h2>
                            <p class="text-sm text-slate-500 mb-4">Pantau perkembangan nilai indeks prestasi kumulatif akademik kamu.</p>
                            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 max-w-sm">
                                <span class="text-xs uppercase font-bold text-slate-400 tracking-wider">Indeks Prestasi Kumulatif (IPK)</span>
                                <h4 class="text-3xl font-black text-indigo-600 mt-1">4.00</h4>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <script>
        function switchTab(tabId) {
            // Sembunyikan semua konten tab
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            
            // Tampilkan tab yang dipilih
            document.getElementById('tab-' + tabId).classList.remove('hidden');
            
            // Reset style semua button navigasi
            document.querySelectorAll('#sidebar-nav button').forEach(btn => {
                btn.classList.remove('bg-indigo-800', 'text-white');
                btn.classList.add('hover:bg-indigo-900', 'hover:text-white');
                btn.querySelector('i').className = btn.querySelector('i').className.replace('text-amber-400', 'text-slate-400');
            });
            
            // Beri style aktif ke button yang sedang diklik
            const activeBtn = document.getElementById('btn-' + tabId);
            activeBtn.classList.add('bg-indigo-800', 'text-white');
            activeBtn.classList.remove('hover:bg-indigo-900', 'hover:text-white');
            activeBtn.querySelector('i').className = activeBtn.querySelector('i').className.replace('text-slate-400', 'text-amber-400');
        }
    </script>
</body>
</html>