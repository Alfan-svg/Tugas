<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa, Prodi, Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="max-w-7xl mx-auto py-10 px-4 space-y-8">
        <header class="flex items-center justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-indigo-600">Dashboard</p>
                <h1 class="text-3xl font-bold">Halaman CRUD Berdasarkan Data</h1>
                <p class="text-slate-600 mt-2">Menampilkan data mahasiswa, program studi, dan dosen dari database.</p>
            </div>
            <a href="/" class="px-4 py-2 rounded-lg bg-slate-800 text-white hover:bg-slate-700">Kembali</a>
        </header>

        <section class="grid md:grid-cols-3 gap-6">
            <article class="bg-white rounded-2xl shadow p-6 border border-slate-200">
                <p class="text-sm text-slate-500">Jumlah Mahasiswa</p>
                <h2 class="text-3xl font-bold mt-2">{{ $mahasiswa->count() }}</h2>
            </article>
            <article class="bg-white rounded-2xl shadow p-6 border border-slate-200">
                <p class="text-sm text-slate-500">Jumlah Prodi</p>
                <h2 class="text-3xl font-bold mt-2">{{ $prodi->count() }}</h2>
            </article>
            <article class="bg-white rounded-2xl shadow p-6 border border-slate-200">
                <p class="text-sm text-slate-500">Jumlah Dosen</p>
                <h2 class="text-3xl font-bold mt-2">{{ $dosen->count() }}</h2>
            </article>
        </section>

        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <section class="grid xl:grid-cols-2 gap-8">
            <article class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-xl font-semibold">Data Mahasiswa</h3>
                    <span class="text-xs uppercase tracking-[0.25em] text-indigo-500">CRUD</span>
                </div>
                <div class="p-6 border-b border-slate-100 bg-slate-50">
                    <form action="{{ isset($editingMahasiswa) ? route('crud.update', $editingMahasiswa->nim) : route('crud.store') }}" method="POST" class="grid md:grid-cols-2 gap-4">
                        @csrf
                        @if(isset($editingMahasiswa))
                            @method('PUT')
                        @endif
                        <div>
                            <label class="text-xs uppercase tracking-wide text-slate-500">NIM</label>
                            <input type="text" name="nim" value="{{ old('nim', $editingMahasiswa->nim ?? '') }}" class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2" required>
                        </div>
                        <div>
                            <label class="text-xs uppercase tracking-wide text-slate-500">Nama</label>
                            <input type="text" name="nama" value="{{ old('nama', $editingMahasiswa->nama ?? '') }}" class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2" required>
                        </div>
                        <div>
                            <label class="text-xs uppercase tracking-wide text-slate-500">Alamat</label>
                            <input type="text" name="alamat" value="{{ old('alamat', $editingMahasiswa->alamat ?? '') }}" class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
                        </div>
                        <div>
                            <label class="text-xs uppercase tracking-wide text-slate-500">KD Prodi</label>
                            <select name="KD_PRODI" class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2" required>
                                <option value="">-- Pilih Prodi --</option>
                                @foreach($prodi as $item)
                                    <option value="{{ $item->KD_PRODI }}" {{ old('KD_PRODI', $editingMahasiswa->KD_PRODI ?? '') == $item->KD_PRODI ? 'selected' : '' }}>{{ $item->KD_PRODI }} - {{ $item->NAMA_PRODI }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2 flex gap-3">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">{{ isset($editingMahasiswa) ? 'Update' : 'Tambah' }}</button>
                            @if(isset($editingMahasiswa))
                                <a href="{{ route('crud.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100">Batal</a>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="text-left px-6 py-3">NIM</th>
                                <th class="text-left px-6 py-3">Nama</th>
                                <th class="text-left px-6 py-3">Alamat</th>
                                <th class="text-left px-6 py-3">Prodi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mahasiswa as $item)
                                <tr class="border-t border-slate-100 hover:bg-slate-50">
                                    <td class="px-6 py-3 font-medium">{{ $item->nim }}</td>
                                    <td class="px-6 py-3">{{ $item->nama }}</td>
                                    <td class="px-6 py-3">{{ $item->alamat }}</td>
                                    <td class="px-6 py-3">{{ $item->NAMA_PRODI }}</td>
                                    <td class="px-6 py-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('crud.edit', $item->nim) }}" class="px-3 py-1 rounded bg-amber-500 text-white text-xs">Edit</a>
                                            <form action="{{ route('crud.destroy', $item->nim) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 rounded bg-rose-600 text-white text-xs">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-xl font-semibold">Data Prodi</h3>
                    <span class="text-xs uppercase tracking-[0.25em] text-emerald-500">List</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="text-left px-6 py-3">KD_PRODI</th>
                                <th class="text-left px-6 py-3">Nama Prodi</th>
                                <th class="text-left px-6 py-3">KD_DOSEN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prodi as $item)
                                <tr class="border-t border-slate-100 hover:bg-slate-50">
                                    <td class="px-6 py-3 font-medium">{{ $item->KD_PRODI }}</td>
                                    <td class="px-6 py-3">{{ $item->NAMA_PRODI }}</td>
                                    <td class="px-6 py-3">{{ $item->KD_DOSEN }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden xl:col-span-2">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-xl font-semibold">Data Dosen</h3>
                    <span class="text-xs uppercase tracking-[0.25em] text-amber-500">Referensi</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="text-left px-6 py-3">KD_DOSEN</th>
                                <th class="text-left px-6 py-3">Nama Dosen</th>
                                <th class="text-left px-6 py-3">Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dosen as $item)
                                <tr class="border-t border-slate-100 hover:bg-slate-50">
                                    <td class="px-6 py-3 font-medium">{{ $item->KD_DOSEN }}</td>
                                    <td class="px-6 py-3">{{ $item->NAMA_DOSEN }}</td>
                                    <td class="px-6 py-3">{{ $item->ALAMAT }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </div>
</body>
</html>
