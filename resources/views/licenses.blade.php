@extends('layouts.app')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-indigo-900 to-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-4">Licenses & <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Certifications</span></h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">{{ $hero_subtitle }}</p>
        </div>
    </div>
</section>

<!-- Certifications Grid -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($sertifikat as $cert)
            <!-- Certificate Card -->
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-600 transition duration-300 group">
                <div class="h-40 flex items-center justify-center relative overflow-hidden" style="background: linear-gradient(135deg, {{ $cert['gradient_start'] }}, {{ $cert['gradient_end'] }})">
                    <div class="absolute inset-0 bg-black opacity-20 group-hover:opacity-0 transition duration-300"></div>
                    <div class="relative z-10 text-center">
                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-semibold">{{ $cert['badge_text'] }}</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $cert['nama'] }}</h3>
                    <p class="text-sm font-semibold mb-3" style="color: {{ $cert['issuer_color'] }}">{{ $cert['issuer'] }} | {{ $cert['tahun'] }}</p>
                    <p class="text-gray-400 text-sm mb-4">{{ $cert['deskripsi'] }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">{{ $cert['credential_id'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-gradient-to-br from-indigo-900 to-purple-900 rounded-2xl p-12 text-center">
            <h2 class="text-4xl font-bold mb-6">{{ $stats_title }}</h2>
            <p class="text-xl text-gray-300 mb-12 max-w-3xl mx-auto">
                {{ $stats_desc }}
            </p>
            <div class="grid md:grid-cols-4 gap-8">
                @foreach($stats as $stat)
                <div>
                    <div class="text-5xl font-bold mb-2" style="color: {{ $stat['color'] }}">{{ $stat['value'] }}</div>
                    <p class="text-gray-300">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection