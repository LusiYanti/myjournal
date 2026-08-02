<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Jurnal
        </h2>
    </x-slot>


    <div class="py-8">

        <div class="max-w-3xl mx-auto bg-amber-200 shadow-lg rounded-2xl p-8">

            <form action="{{ route('journals.update', $journal->id) }}" method="POST">

                @csrf
                @method('PUT')


                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Judul
                    </label>

                    <input type="text"
                           name="title"
                           value="{{ $journal->title }}"
                           class="w-full border rounded-lg p-2">
                </div>


                <div class="mb-4">

                    <label class="block font-medium mb-2">
                        Mood
                    </label>

                    <select name="mood" class="w-full border rounded-lg p-2">

                        <option value="😊 Senang"
                        {{ $journal->mood == '😊 Senang' ? 'selected' : '' }}>
                            😊 Senang
                        </option>

                        <option value="😌 Tenang"
                        {{ $journal->mood == '😌 Tenang' ? 'selected' : '' }}>
                            😌 Tenang
                        </option>

                        <option value="🥲 Sedih"
                        {{ $journal->mood == '🥲 Sedih' ? 'selected' : '' }}>
                            🥲 Sedih
                        </option>

                        <option value="😴 Lelah"
                        {{ $journal->mood == '😴 Lelah' ? 'selected' : '' }}>
                            😴 Lelah
                        </option>

                    </select>

                </div>


                <div class="mb-4">

                    <label class="block font-medium mb-2">
                        Isi Jurnal
                    </label>

                    <textarea name="content"
                              rows="8"
                              class="w-full border rounded-lg p-2">{{ $journal->content }}</textarea>

                </div>


                <button type="submit"
                        class="bg-slate-800 text-amber-200 font-semibold px-6 py-3 rounded-xl hover:bg-slate-900 transition duration-200 shadow-md">
                        💾 Simpan Perubahan
                </button>


            </form>

        </div>

    </div>

</x-app-layout>