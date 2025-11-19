@extends('layouts.app')

@section('title', 'Experience - Portfolio')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-indigo-900 to-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-4">Work <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Experience</span></h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">Building innovative solutions and contributing to meaningful projects</p>
        </div>
    </div>
</section>

<!-- Experience Timeline -->
<section class="py-20 bg-gray-900">
    <div class="max-w-6xl mx-auto px-6">
        <div class="space-y-12">
            <!-- Experience Item 1 -->
            <div class="relative">
                <div class="absolute left-8 top-20 bottom-0 w-0.5 bg-gradient-to-b from-indigo-600 to-transparent hidden md:block"></div>
                <div class="flex flex-col md:flex-row items-start space-y-4 md:space-y-0 md:space-x-8">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-full flex items-center justify-center z-10 relative">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 bg-gray-800 rounded-xl p-8 border border-gray-700 hover:border-indigo-600 transition duration-300">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold mb-2">Software Engineering</h3>
                                <p class="text-indigo-400 font-semibold text-lg">GitHub. Self-employed.</p>
                                <p class="text-gray-400 text-sm">Remote</p>
                            </div>
                            <div class="mt-2 md:mt-0">
                                <span class="bg-indigo-600 text-white px-4 py-2 rounded-full text-sm font-semibold inline-block">2023 - Present</span>
                                <p class="text-gray-400 text-sm mt-1 text-right">2 year +</p>
                            </div>
                        </div>
                        <p class="text-gray-300 mb-6 leading-relaxed">
                        Developed and maintained multiple personal projects on GitHub using HTML, CSS, and Java fundamentals.
                        </p>
                        <div class="space-y-3 mb-6">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Created responsive web structures, explored algorithm problem-solving, and practiced version control workflows using Git and GitHub.</span>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Actively applied software engineering principles through small-scale projects and code collaboration simulations.</span>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Demonstrated continuous learning and consistency by publishing open-source repositories focused on design and front-end logic.</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-gray-900 text-indigo-400 px-3 py-1 rounded-full text-sm">Laravel</span>
                            <span class="bg-gray-900 text-purple-400 px-3 py-1 rounded-full text-sm">HTML</span>
                            <span class="bg-gray-900 text-blue-400 px-3 py-1 rounded-full text-sm">CSS</span>
                            <span class="bg-gray-900 text-green-400 px-3 py-1 rounded-full text-sm">C#</span>
                            <span class="bg-gray-900 text-pink-400 px-3 py-1 rounded-full text-sm">MySQL</span>
                            <span class="bg-gray-900 text-yellow-400 px-3 py-1 rounded-full text-sm">Problem Solving</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Experience Item 2 -->
            <div class="relative">
                <div class="absolute left-8 top-20 bottom-0 w-0.5 bg-gradient-to-b from-purple-600 to-transparent hidden md:block"></div>
                <div class="flex flex-col md:flex-row items-start space-y-4 md:space-y-0 md:space-x-8">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-pink-600 rounded-full flex items-center justify-center z-10 relative">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 bg-gray-800 rounded-xl p-8 border border-gray-700 hover:border-indigo-600 transition duration-300">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold mb-2">Video Editor</h3>
                                <p class="text-purple-400 font-semibold text-lg">Dinas Lingkungan Hidup Provinsi Sulawesi Selatan.</p>
                                <p class="text-gray-400 text-sm">Makassar, Indonesia</p>
                            </div>
                            <div class="mt-2 md:mt-0">
                                <span class="bg-purple-600 text-white px-4 py-2 rounded-full text-sm font-semibold inline-block">2021 - 2023</span>
                                <p class="text-gray-400 text-sm mt-1 text-right">2 years</p>
                            </div>
                        </div>
                        <p class="text-gray-300 mb-6 leading-relaxed">
                        Assisted in producing environmental campaign videos and short documentaries for the Department of Environment..
                        </p>
                        <div class="space-y-3 mb-6">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Edited and enhanced footage using Adobe Premiere Pro and CapCut to support public awareness projects.</span>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Collaborated with the communications team to ensure consistent storytelling and alignment with government messaging.
                                </span>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Contributed to concept development, scene arrangement, and sound design for social media content distribution.</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-gray-900 text-purple-400 px-3 py-1 rounded-full text-sm">Photography</span>
                            <span class="bg-gray-900 text-pink-400 px-3 py-1 rounded-full text-sm">Videography</span>
                            <span class="bg-gray-900 text-blue-400 px-3 py-1 rounded-full text-sm">Graphic Deisgn</span>
                            <span class="bg-gray-900 text-cyan-400 px-3 py-1 rounded-full text-sm">Video Production</span>
                            <span class="bg-gray-900 text-green-400 px-3 py-1 rounded-full text-sm">Ideas Development</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Experience Item 3 -->
            <div class="relative">
                <div class="flex flex-col md:flex-row items-start space-y-4 md:space-y-0 md:space-x-8">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-600 to-red-600 rounded-full flex items-center justify-center z-10 relative">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 bg-gray-800 rounded-xl p-8 border border-gray-700 hover:border-indigo-600 transition duration-300">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold mb-2">Public Relations Staff</h3>
                                <p class="text-pink-400 font-semibold text-lg">Paskibra SMAN 1 Pangkep</p>
                                <p class="text-gray-400 text-sm">Pangkajene, Indonesia</p>
                            </div>
                            <div class="mt-2 md:mt-0">
                                <span class="bg-pink-600 text-white px-4 py-2 rounded-full text-sm font-semibold inline-block">2020 - 2021</span>
                                <p class="text-gray-400 text-sm mt-1 text-right">1 year</p>
                            </div>
                        </div>
                        <p class="text-gray-300 mb-6 leading-relaxed">
                        Managed communication between the organization and external communities to support event promotions.
                        </p>
                        <div class="space-y-3 mb-6">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Created visual content and handled publication designs for announcements and activities.</span>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Collaborated with team members to plan, design, and execute promotional materials using Canva and Microsoft Office tools.</span>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">management skills through organizational projects and events.</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-gray-900 text-pink-400 px-3 py-1 rounded-full text-sm">Content Creation</span>
                            <span class="bg-gray-900 text-red-400 px-3 py-1 rounded-full text-sm">Poster Deisgn</span>
                            <span class="bg-gray-900 text-orange-400 px-3 py-1 rounded-full text-sm">Managed Communication</span>
                            <span class="bg-gray-900 text-yellow-400 px-3 py-1 rounded-full text-sm">Creative Communicationy</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills & Expertise -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Core <span class="text-indigo-400">Competencies</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Key skills developed through professional experience</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="text-4xl mb-4">💻</div>
                <h3 class="text-lg font-bold mb-2">Full Stack Development</h3>
                <p class="text-gray-400 text-sm">End-to-end application development with modern frameworks</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="text-4xl mb-4">🎨</div>
                <h3 class="text-lg font-bold mb-2">UI/UX Implementation</h3>
                <p class="text-gray-400 text-sm">Pixel-perfect, responsive interfaces with great UX</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="text-4xl mb-4">📊</div>
                <h3 class="text-lg font-bold mb-2">Data Analysis</h3>
                <p class="text-gray-400 text-sm">Extract insights from data to drive decisions</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="text-4xl mb-4">⚡</div>
                <h3 class="text-lg font-bold mb-2">Performance Optimization</h3>
                <p class="text-gray-400 text-sm">Speed improvements and efficient code</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="text-4xl mb-4">🎥</div>
                <h3 class="text-lg font-bold mb-2">Video Editor</h3>
                <p class="text-gray-400 text-sm">Editing video Content</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="text-4xl mb-4">🚀</div>
                <h3 class="text-lg font-bold mb-2">CI/CD & DevOps</h3>
                <p class="text-gray-400 text-sm">Automated deployment pipelines</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="text-4xl mb-4">🤝</div>
                <h3 class="text-lg font-bold mb-2">Team Leadership</h3>
                <p class="text-gray-400 text-sm">Mentoring and guiding development teams</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="text-4xl mb-4">📱</div>
                <h3 class="text-lg font-bold mb-2">API Development</h3>
                <p class="text-gray-400 text-sm">RESTful APIs and microservices architecture</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-gradient-to-br from-indigo-900 to-purple-900 rounded-2xl p-12">
            <h2 class="text-4xl font-bold text-center mb-12">By The Numbers</h2>
            <div class="grid md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-5xl font-bold text-indigo-400 mb-2">3+</div>
                    <p class="text-gray-300">Years Experience</p>
                </div>
                <div>
                    <div class="text-5xl font-bold text-purple-400 mb-2">10+</div>
                    <p class="text-gray-300">Projects Completed</p>
                </div>
                <div>
                    <div class="text-5xl font-bold text-pink-400 mb-2">3K+</div>
                    <p class="text-gray-300">Lines of Code</p>
                </div>
                <div>
                    <div class="text-5xl font-bold text-blue-400 mb-2">90%</div>
                    <p class="text-gray-300">Client Satisfaction</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection