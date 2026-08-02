@php
use Illuminate\Support\Str;
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-300 leading-tight">
            Tulis Jurnal Baru
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto bg-amber-200 shadow-lg rounded-2xl p-8">

            <form action="{{ route('journals.store') }}" method="POST">
                @csrf

                <!-- Judul -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">Judul</label>
                    <input type="text"
                           name="title"
                           class="w-full border rounded-lg p-2"
                           placeholder="Masukkan judul jurnal..."
                           required>
                </div>

                <!-- Mood -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">Mood Hari Ini</label>

                    <select name="mood" class="w-full border rounded-lg p-2" required>
                        <option value="">-- Pilih Mood --</option>
                        <option value="😊 Senang">😊 Senang</option>
                        <option value="😌 Tenang">😌 Tenang</option>
                        <option value="🥲 Sedih">🥲 Sedih</option>
                        <option value="😴 Lelah">😴 Lelah</option>
                        <option value="😡 Kesal">😡 Kesal</option>
                    </select>
                </div>

                <!-- Isi -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">Isi Jurnal</label>

                    <textarea
                        name="content"
                        rows="8"
                        class="w-full border rounded-lg p-2"
                        placeholder="Tulis cerita hari ini..."
                        required></textarea>
                </div>

                <button
                    type="submit"
                    class="bg-slate-800 text-amber-200 font-semibold px-6 py-3 rounded-xl hover:bg-slate-900 transition duration-200 shadow-md">
                    💾 Simpan Jurnal
                </button>

            </form>

        </div>
    </div>
</x-app-layout>