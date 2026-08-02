<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-300 leading-tight">
            🌸 MyJournal Dashboard
        </h2>
    </x-slot>


    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">


            {{-- Welcome Card --}}

            <div class="bg-amber-300 shadow-lg rounded-2xl border border-amber-400">

                <div class="p-8">

                    <h3 class="text-3xl font-bold text-slate-900 mb-2">
                        Halo, {{ Auth::user()->name }} 💙
                    </h3>

                    <p class="text-slate-700 mb-6">
                        Bagaimana harimu hari ini? Yuk tulis cerita kecilmu 📖
                    </p>

                    <a href="{{ route('journals.create') }}"
                       class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-amber-200 font-semibold px-6 py-3 rounded-xl transition duration-200 shadow-md">
                        ✍️ Tulis Jurnal
                    </a>


                </div>

            </div>



            {{-- Mood & Total Journal Card --}}
            <div class="bg-amber-300 shadow-lg rounded-2xl mt-6">
            

                <div class="p-6">

                    <div class="flex justify-between items-center">


                        {{-- Mood --}}
                        <div>

                            <p class="text-sm font-semibold text-slate-500">
                                😊 Mood Hari Ini
                            </p>


                            @if($todayMood)

                            <div class="flex items-center gap-3 mt-3">

                                <div class="flex items-center justify-center w-14 h-14 rounded-full bg-amber-100">
                                <span class="text-3xl">
                                    {{ Str::before($todayMood->mood, ' ') }}
                                </span>
                                </div>

                                <span class="text-xl font-bold text-slate-800">
                                    {{ Str::after($todayMood->mood, ' ') }}
                                </span>

                            </div>
                            @else

                                 <p class="text-slate-400 mt-3">
                                    Belum ada mood
                                </p>

                            @endif


                        </div>




                        {{-- Total --}}
                        <div class="text-right">

                            <p class="text-sm font-semibold text-slate-500">
                                📖 Total Journal
                            </p>


                            <p class="text-4xl font-bold text-slate-800 mt-2">
                                {{ $totalJournals }}
                            </p>


                        </div>


                    </div>


                </div>


            </div>





            {{-- Jurnal Terbaru Card --}}
            <div class="bg-amber-300 shadow-lg rounded-2xl mt-6">
            

                <div class="p-6">


                    <h3 class="text-xl font-bold mb-4">
                        📖 Jurnal Terbaru
                    </h3>



                    @forelse($journals as $journal)


                        <div class="border-b py-4">


                            <h4 class="font-semibold text-lg">
                                {{ $journal->title }}
                            </h4>


                            <p class="text-gray-500">
                                {{ $journal->mood }}
                            </p>


                            <p class="mt-2">
                                {{ Str::limit($journal->content, 120) }}
                            </p>


                            <small class="text-gray-400">
                                {{ $journal->created_at->format('d M Y') }}
                            </small>



                            <div class="mt-3 flex gap-4">


                                <a href="{{ route('journals.edit', $journal->id) }}"
                                   class="text-blue-600 hover:text-blue-800">
                                    ✏️ Edit
                                </a>



                                <form action="{{ route('journals.destroy', $journal->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')


                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus jurnal ini?')"
                                            class="text-red-600 hover:text-red-800">
                                        🗑️ Hapus
                                    </button>


                                </form>


                            </div>


                        </div>


                    @empty

                        <p class="text-gray-500">
                            Belum ada jurnal. Yuk mulai menulis ✨
                        </p>


                    @endforelse



                </div>


            </div>


        </div>


    </div>


</x-app-layout>