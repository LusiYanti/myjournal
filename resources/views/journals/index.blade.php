@php
use Illuminate\Support\Str;
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My Journal
            </h2>

            <a href="{{ route('journals.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                + Tulis Jurnal
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @forelse($journals as $journal)

                <div class="bg-white shadow rounded-lg p-5 mb-4">

                    <div class="flex justify-between">

                        <div>

                            <h3 class="text-xl font-bold">
                                {{ $journal->title }}
                            </h3>

                            <p class="text-gray-500">
                                {{ $journal->mood }}
                            </p>

                        </div>

                        <small class="text-gray-400">
                            {{ $journal->created_at->format('d M Y') }}
                        </small>

                    </div>

                    <p class="mt-4 text-gray-700">
                        {{ Str::limit($journal->content, 150) }}
                    </p>

                </div>

            @empty

                <div class="bg-white shadow rounded-lg p-8 text-center">

                    <h2 class="text-xl font-semibold">
                        Belum ada jurnal.
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Yuk mulai menulis jurnal pertamamu 🌸
                    </p>

                </div>

            @endforelse

        </div>
    </div>

</x-app-layout>