@extends('layouts.app')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-indigo-900 to-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-4">My <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Education</span></h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">{{ $hero_subtitle }}</p>
        </div>
    </div>
</section>

<!-- Education Timeline -->
<section class="py-20 bg-gray-900">
    <div class="max-w-5xl mx-auto px-6">
        <div class="space-y-12">
            @foreach($pendidikan_timeline as $index => $edu)
            <!-- Education Item -->
            <div class="relative">
                <div class="flex items-start space-x-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br {{ $edu['gradient'] }} rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 bg-gray-800 rounded-xl p-8 border border-gray-700 hover:border-indigo-600 transition duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold mb-2">{{ $edu['degree'] }}</h3>
                                <p class="font-semibold text-lg" style="color: {{ $edu['color'] }}">{{ $edu['institution'] }}</p>
                                <p class="text-gray-400 text-sm mt-1">{{ $edu['detail'] }}</p>
                            </div>
                            <span class="px-4 py-2 rounded-full text-sm font-semibold" style="background: {{ $edu['badge_bg'] }}; color: white;">{{ $edu['periode'] }}</span>
                        </div>
                        <p class="text-gray-400 mb-4">
                            {{ $edu['deskripsi'] }}
                        </p>
                        
                        <!-- Achievements -->
                        <div class="space-y-3 mb-6">
                            @foreach($edu['achievements'] as $achievement)
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">{{ $achievement }}</span>
                            </div>
                            @endforeach
                        </div>

                        <!-- Relevant Coursework (jika ada) -->
                        @if(isset($edu['coursework']) && count($edu['coursework']) > 0)
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold mb-3 text-indigo-300">{{ $edu['coursework_label'] }}</h4>
                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-gray-300 text-sm">
                                @foreach($edu['coursework'] as $course)
                                <li class="flex items-center space-x-2">
                                    <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span>
                                    <span>{{ $course }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <!-- Skills Developed (jika ada) -->
                        @if(isset($edu['skills_developed']))
                        <div class="mb-4">
                            <h4 class="text-lg font-semibold mb-3 text-indigo-300">{{ $edu['skills_label'] }}</h4>
                            <p class="text-gray-300 text-sm">{{ $edu['skills_developed'] }}</p>
                        </div>
                        @endif

                        <!-- Tags/Badges -->
                        <div class="flex flex-wrap gap-2">
                            @foreach($edu['tags'] as $tag)
                            <span class="bg-gray-900 px-3 py-1 rounded-full text-sm" style="color: {{ $tag['color'] }}">{{ $tag['label'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Courses & Training -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Additional <span class="text-indigo-400">Learning</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">{{ $additional_learning_desc }}</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($kursus_training as $course)
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style="background: {{ $course['bg_color'] }}">
                        <span class="text-2xl">{{ $course['emoji'] }}</span>
                    </div>
                    <div>
                        <h3 class="font-bold">{{ $course['judul'] }}</h3>
                        <p class="text-sm text-gray-400">{{ $course['sumber'] }}</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm mb-3">{{ $course['deskripsi'] }}</p>
                <span class="text-xs font-semibold" style="color: {{ $course['text_color'] }}">{{ $course['periode'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Skills Development -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-gradient-to-br from-indigo-900 to-purple-900 rounded-2xl p-12 text-center">
            <h2 class="text-4xl font-bold mb-6">{{ $growth_title }}</h2>
            <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                {{ $growth_desc }}
            </p>
            <div class="grid md:grid-cols-4 gap-8">
                @foreach($stats as $stat)
                <div>
                    <div class="text-4xl font-bold mb-2" style="color: {{ $stat['color'] }}">{{ $stat['value'] }}</div>
                    <p class="text-gray-300">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection