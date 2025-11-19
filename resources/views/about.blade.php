@extends('layouts.app')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-indigo-900 to-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold mb-4">About <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Me</span></h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">{{ $profesi }}</p>
        </div>
    </div>
</section>

<!-- Main About Section -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl blur-3xl opacity-20"></div>
                    <div class="relative bg-gray-800 rounded-2xl p-8 border border-gray-700">
                        <img src="{{ asset('images/fotoku.JPG') }}" alt="{{ $nama }}" class="w-full h-full object-contain">
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <h2 class="text-4xl font-bold">Hello! I'm <span class="text-indigo-400">{{ $nama }}</span></h2>
                
                @foreach($deskripsi_paragraf as $paragraf)
                <p class="text-gray-300 text-lg leading-relaxed">
                    {{ $paragraf }}
                </p>
                @endforeach

                <div class="grid grid-cols-2 gap-6 pt-6">
                    @foreach($info_personal as $info)
                    <div class="space-y-2">
                        <p class="text-gray-500 text-sm uppercase tracking-wider">{{ $info['label'] }}</p>
                        <p class="text-white font-semibold">{{ $info['nilai'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What I Do Section -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">What <span class="text-indigo-400">I Do</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">{{ $what_i_do_desc }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($keahlian as $skill)
            <div class="bg-gray-900 p-8 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 5a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2h-2.22l.123.489.804.804A1 1 0 0113 18H7a1 1 0 01-.707-1.707l.804-.804L7.22 15H5a2 2 0 01-2-2V5zm5.771 7H5V5h10v7H8.771z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ $skill['judul'] }}</h3>
                <p class="text-gray-400">{{ $skill['deskripsi'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Skills & Tools -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Skills & <span class="text-indigo-400">Technologies</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">{{ $skills_desc }}</p>
        </div>
        <div class="grid md:grid-cols-4 gap-6">
            @foreach($skills_list as $skill)
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 text-center hover:border-indigo-600 transition duration-300">
                <div class="text-3xl mb-3">{{ $skill['emoji'] }}</div>
                <h4 class="font-bold mb-2">{{ $skill['nama'] }}</h4>
                <div class="w-full bg-gray-700 rounded-full h-2 mb-2">
                    <div class="h-2 rounded-full" style="width: {{ $skill['persen'] }}%; background: {{ $skill['warna'] }};"></div>
                </div>
                <span class="text-sm text-gray-400">{{ $skill['level'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">My <span class="text-indigo-400">Values</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">{{ $values_desc }}</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($nilai as $value)
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl">{{ $value['emoji'] }}</span>
                </div>
                <h3 class="text-xl font-bold mb-2">{{ $value['judul'] }}</h3>
                <p class="text-gray-400">{{ $value['deskripsi'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection