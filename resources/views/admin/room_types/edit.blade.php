@extends('layouts.admin')

@section('title', 'Edit Tipe Kamar')
@section('header', 'Edit Tipe Kamar')

@section('content')
<div class="max-w-2xl bg-white p-6 rounded-xl shadow-sm border border-stone-200">
    <h2 class="text-xl font-bold text-stone-800 mb-4">
        Edit Tipe Kamar: {{ $roomType->name }}
    </h2>

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.room-types.update', $roomType) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Nama Tipe Kamar</label>
            <input type="text" name="name"
                   value="{{ old('name', $roomType->name) }}"
                   required
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Harga per Malam (Rp)</label>
                <input type="number" name="price_per_night"
                       value="{{ old('price_per_night', $roomType->price_per_night) }}"
                       required min="0"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kapasitas Tamu (Orang)</label>
                <input type="number" name="capacity"
                       value="{{ old('capacity', $roomType->capacity) }}"
                       required min="1"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Fasilitas</label>
            <input type="text" name="facilities"
                   value="{{ old('facilities', $roomType->facilities) }}"
                   class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="3"
                      class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $roomType->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Foto Kamar Saat Ini</label>

            @if($roomType->image)
                <img src="{{ asset('storage/' . $roomType->image) }}"
                     alt="Foto {{ $roomType->name }}"
                     class="w-40 h-28 object-cover rounded-lg mb-3">
            @else
                <p class="text-sm text-stone-500 mb-3">Belum ada foto.</p>
            @endif

            <label class="block text-sm font-medium mb-1">Ganti Foto (Opsional)</label>
            <input type="file" name="image"
                   accept="image/jpeg,image/png,image/webp"
                   class="w-full text-sm">
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.room-types.index') }}"
               class="px-4 py-2 bg-stone-200 text-stone-800 rounded-lg text-sm">
                Batal
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-medium">
                Perbarui
            </button>
        </div>
    </form>
</div>
@endsection
