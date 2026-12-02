@extends('layouts.admin')
<<<<<<< HEAD

@section('title', 'Tambah Tipe Kamar')

@section('content')
<div class="max-w-2xl bg-white p-6 rounded-xl shadow-sm border border-stone-200">
    <h2 class="text-xl font-bold text-stone-800 mb-4">Tambah Tipe Kamar Baru</h2>

    <form action="{{ route('admin.room-types.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nama Tipe Kamar</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
=======
@section('title', 'Tambah Tipe Kamar — Hotel California')
@section('header', 'Tambah Tipe Kamar Baru')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <form action="{{ route('admin.room-types.store') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Tipe Kamar</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Presidential Suite" required class="w-full text-sm border border-slate-300 rounded-xl px-4 py-2.5">
>>>>>>> backup/main
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
<<<<<<< HEAD
                <label class="block text-sm font-medium mb-1">Harga per Malam (Rp)</label>
                <input type="number" name="price_per_night" value="{{ old('price_per_night') }}" required min="0" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kapasitas Tamu (Orang)</label>
                <input type="number" name="capacity" value="{{ old('capacity', 2) }}" required min="1" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
=======
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Harga per Malam (Rp)</label>
                <input type="number" name="price_per_night" value="{{ old('price_per_night') }}" placeholder="1500000" required class="w-full text-sm border border-slate-300 rounded-xl px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kapasitas Maksimal (Orang)</label>
                <input type="number" name="capacity" value="{{ old('capacity', 2) }}" min="1" required class="w-full text-sm border border-slate-300 rounded-xl px-4 py-2.5">
>>>>>>> backup/main
            </div>
        </div>

        <div>
<<<<<<< HEAD
            <label class="block text-sm font-medium mb-1">Fasilitas</label>
            <input type="text" name="facilities" value="{{ old('facilities') }}" placeholder="Contoh: WiFi, AC, TV, Sarapan" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Foto Kamar</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm">
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.room-types.index') }}" class="px-4 py-2 bg-stone-200 text-stone-800 rounded-lg text-sm">Batal</a>
            <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-medium">Simpan</button>
        </div>
    </form>
</div>
@endsection
=======
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Ringkasan Fasilitas</label>
            <input type="text" name="facilities" value="{{ old('facilities') }}" placeholder="King Bed, Jacuzzi, Smart TV 55&quot;, Sarapan 2 Orang" required class="w-full text-sm border border-slate-300 rounded-xl px-4 py-2.5">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Lengkap (WYSIWYG Editor)</label>
            <textarea id="summernote" name="description" required>{{ old('description') }}</textarea>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3 rounded-xl">
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.room-types.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-medium text-slate-600 hover:bg-slate-100">Batal</a>
            <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-6 py-2.5 rounded-xl transition">
                Simpan Tipe Kamar
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 180,
            placeholder: 'Tulis deskripsi detail kamar dan keunggulannya...'
        });
    });
</script>
@endpush
>>>>>>> backup/main
