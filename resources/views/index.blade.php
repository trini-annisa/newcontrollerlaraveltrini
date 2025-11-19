@extends('layouts.app')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-indigo-900 to-gray-900 py-32">
    <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-block">
                    <span class="bg-indigo-600 text-white px-4 py-2 rounded-full text-sm font-semibold">Welcome to My Portfolio</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold leading-tight">
                    Hi, I'm <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">{{ $nama }}</span>
                </h1>
                <p class="text-xl text-gray-300">{{ $profesi }} | {{ $tagline }}</p>
                <p class="text-gray-400">{{ $deskripsi }}</p>
                <div class="flex space-x-4">
                    <a href="{{ route('contact') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-300 transform hover:scale-105">
                        Get In Touch
                    </a>
                    <a href="{{ route('about') }}" class="border-2 border-indigo-600 text-indigo-400 hover:bg-indigo-600 hover:text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                        Learn More
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="w-80 h-80 mx-auto bg-gradient-to-br from-indigo-600 to-purple-600 rounded-full blur-3xl opacity-30 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></div>
                <div class="relative bg-gray-800 rounded-2xl p-8 shadow-2xl border border-gray-700">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Education</p>
                                <p class="font-semibold">{{ $education }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                    <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Experience</p>
                                <p class="font-semibold">{{ $experience }} Years</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-pink-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Certifications</p>
                                <p class="font-semibold">{{ $certification }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Technical <span class="text-indigo-400">Skills</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Proficient in modern technologies and frameworks for building robust applications</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($skills as $skill)
            <div class="bg-gray-800 p-8 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ $skill['kategori'] }}</h3>
                <p class="text-gray-400 mb-4">{{ $skill['deskripsi'] }}</p>
                <div class="space-y-2">
                    @foreach($skill['profisiensi'] as $prof)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">{{ $prof['nama'] }}</span>
                        <span class="text-indigo-400">{{ $prof['persen'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 h-2 rounded-full" style="width: {{ $prof['persen'] }}%;"></div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Recent Projects -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Featured <span class="text-indigo-400">Projects</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">A showcase of my recent work and achievements</p>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
            @foreach($projects as $project)
            <div class="group bg-gray-900 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="h-48 bg-gradient-to-br {{ $project['gradien'] }} relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-20 group-hover:opacity-0 transition duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $project['judul'] }}</h3>
                    <p class="text-gray-400 mb-4">{{ $project['deskripsi'] }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project['teknologi'] as $tech)
                        <span class="bg-gray-800 text-indigo-400 px-3 py-1 rounded-full text-sm">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-indigo-900 to-purple-900">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-6">Let's Build Something Amazing Together</h2>
        <p class="text-xl text-gray-300 mb-8">I'm always open to discussing new projects, creative ideas, or opportunities to be part of your vision.</p>
        <a href="{{ route('contact') }}" class="inline-block bg-white text-indigo-900 px-10 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition duration-300 transform hover:scale-105">
            Start a Conversation
        </a>
    </div>
</section>
@endsection