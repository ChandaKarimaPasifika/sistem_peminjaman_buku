<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <!-- Topbar -->
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                    Sistem Peminjaman Buku
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Catat peminjaman dan pantau tanggal jatuh tempo secara otomatis
                </p>
            </div>
            <span class="hidden sm:inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                Total Data: {{ $peminjaman->count() }}
            </span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Flash Success -->
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold mb-1">Periksa kembali inputan kamu:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="text-base sm:text-lg font-semibold text-slate-900">Form Peminjaman</h2>
                <p class="text-xs sm:text-sm text-slate-500">
                    Masukkan detail peminjam; tanggal jatuh tempo dihitung otomatis dari lama pinjam.
                </p>
            </div>

            <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="nama_peminjam" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Nama Peminjam
                        </label>
                        <input
                            type="text"
                            id="nama_peminjam"
                            name="nama_peminjam"
                            value="{{ old('nama_peminjam') }}"
                            placeholder="Contoh: Chanda"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10"
                        >
                    </div>

                    <div>
                        <label for="judul_buku" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Judul Buku
                        </label>
                        <input
                            type="text"
                            id="judul_buku"
                            name="judul_buku"
                            value="{{ old('judul_buku') }}"
                            placeholder="Contoh: Lentera"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10"
                        >
                    </div>

                    <div>
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tanggal Pinjam
                        </label>
                        <input
                            type="date"
                            id="tanggal_pinjam"
                            name="tanggal_pinjam"
                            value="{{ old('tanggal_pinjam') }}"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10"
                        >
                    </div>

                    <div>
                        <label for="lama_pinjam" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Lama Pinjam (hari)
                        </label>
                        <input
                            type="number"
                            id="lama_pinjam"
                            name="lama_pinjam"
                            min="1"
                            value="{{ old('lama_pinjam') }}"
                            placeholder="7"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10"
                        >
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-slate-800 active:bg-slate-950 transition cursor-pointer"
                    >
                        Simpan Peminjaman
                    </button>
                </div>
            </form>
        </section>

        <!-- Table Card -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900">Daftar Peminjaman</h2>
                    <p class="text-xs sm:text-sm text-slate-500">Riwayat peminjaman buku terbaru</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4 sm:px-6">No</th>
                            <th class="py-3.5 px-4 sm:px-6">Nama Peminjam</th>
                            <th class="py-3.5 px-4 sm:px-6">Judul Buku</th>
                            <th class="py-3.5 px-4 sm:px-6">Tanggal Pinjam</th>
                            <th class="py-3.5 px-4 sm:px-6">Lama Pinjam (Hari)</th>
                            <th class="py-3.5 px-4 sm:px-6">Tanggal Jatuh Tempo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($peminjaman as $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4 sm:px-6 text-slate-500 font-medium">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 font-medium text-slate-900">
                                    {{ $item->nama_peminjam }}
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-slate-700">
                                    {{ $item->judul_buku }}
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-slate-700 whitespace-nowrap">
                                    {{ $item->tanggal_pinjam }}
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                        {{ $item->lama_pinjam }} hari
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-md bg-sky-50 border border-sky-200 px-2.5 py-1 text-xs font-semibold text-sky-800">
                                        {{ $item->tanggal_jatuh_tempo }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 px-6 text-center text-sm text-slate-500">
                                    Belum ada data peminjaman. Silakan isi form di atas untuk menambahkan data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>