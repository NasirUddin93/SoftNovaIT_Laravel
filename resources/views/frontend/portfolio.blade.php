{{-- resources/views/portfolio.blade.php --}}
@extends('layouts.app')

@section('title', 'Portfolio | SoftNovaIT')

@section('content')
    {{-- Hero / Banner Section --}}
    <section class="relative h-[60vh] flex items-center justify-center bg-gray-900 text-white mb-12">
        <img src="{{ asset('images/portfolio-banner.jpg') }}" alt="Portfolio Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
        <div class="relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-2 drop-shadow-lg">Our Portfolio</h1>
            <p class="text-xl mb-4">Delivering innovative IT solutions across industries</p>
            <a href="/contact" class="bg-blue-600 text-white px-8 py-3 rounded text-lg font-semibold shadow hover:bg-blue-700">Contact Us</a>
        </div>
    </section>
    <section class="relative max-w-7xl mx-auto px-4 py-24 bg-gradient-to-br from-purple-50 via-white to-pink-100 rounded-3xl shadow-2xl overflow-hidden animate-fade-in">
        <div class="absolute -top-16 -left-16 w-72 h-72 bg-purple-200 opacity-20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-pink-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
        <div class="flex flex-col items-center z-10">
            <h1 class="text-5xl font-extrabold mb-6 text-pink-900 drop-shadow-lg animate-fade-in-up">Our <span class="text-purple-500">Portfolio</span></h1>
            <p class="text-lg text-gray-700 mb-12 max-w-2xl text-center animate-fade-in-up">Explore our recent projects and see how we’ve helped clients achieve digital excellence across industries.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 z-10 animate-fade-in-up">
            @foreach ([
                ['img' => 'portfolio1.jpg', 'title' => 'AI Analytics Platform', 'desc' => 'A scalable AI-powered analytics dashboard for enterprise clients.', 'tags' => ['AI', 'Analytics', 'Enterprise']],
                ['img' => 'portfolio2.jpg', 'title' => 'E-Commerce Solution', 'desc' => 'A modern, secure, and high-converting e-commerce website.', 'tags' => ['E-Commerce', 'Web', 'Retail']],
                ['img' => 'portfolio3.jpg', 'title' => 'Healthcare App', 'desc' => 'A HIPAA-compliant mobile app for patient engagement.', 'tags' => ['Mobile', 'Healthcare', 'Compliance']],
                ['img' => 'portfolio4.jpg', 'title' => 'Cloud Migration', 'desc' => 'Seamless migration of legacy systems to the cloud.', 'tags' => ['Cloud', 'Migration', 'DevOps']],
                ['img' => 'portfolio5.jpg', 'title' => 'Fintech Dashboard', 'desc' => 'A real-time dashboard for financial data visualization.', 'tags' => ['Fintech', 'Dashboard', 'Finance']],
                ['img' => 'portfolio6.jpg', 'title' => 'Education Portal', 'desc' => 'An interactive e-learning platform for global students.', 'tags' => ['Education', 'E-Learning', 'Web']],
            ] as $i => $project)
            <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden cursor-pointer transform hover:scale-105 hover:bg-pink-50 transition-transform duration-300 border-t-4 border-purple-400 animate-fade-in-up">
                <div class="absolute top-4 left-4 bg-gradient-to-r from-purple-400 to-pink-400 text-white px-4 py-1 rounded-full text-xs font-bold shadow animate-bounce">{{ $i + 1 }}</div>
                <div class="overflow-hidden h-48">
                    <img src="{{ asset('images/' . $project['img']) }}" alt="{{ $project['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                </div>
                <div class="p-6 flex flex-col gap-2">
                    <h3 class="text-xl font-bold text-purple-800 group-hover:text-pink-600 transition-colors duration-300">{{ $project['title'] }}</h3>
                    <p class="text-gray-700 mb-2">{{ $project['desc'] }}</p>
                    <div class="flex flex-wrap gap-2 mt-2">
                        @foreach ($project['tags'] as $tag)
                            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-purple-200/80 to-pink-200/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none z-20 animate-fade-in"></div>
                <svg class="absolute -bottom-8 -right-8 w-32 h-32 text-pink-200 opacity-60 animate-spin-slow z-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 48 48"><circle cx="24" cy="24" r="20" stroke-dasharray="8 8" /></svg>
            </div>
            @endforeach
        </div>
        <!-- New: Portfolio Process Section -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h3 class="text-3xl font-extrabold text-center text-pink-900 mb-10">How We Deliver Success</h3>
            <div class="flex flex-col md:flex-row gap-10 justify-center items-center">
                <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-purple-400 w-full md:w-1/3">
                    <svg class="w-12 h-12 text-purple-500 mb-4 animate-bounce" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                    <h4 class="text-xl font-bold text-pink-800 mb-2">Consultation</h4>
                    <p class="text-gray-600 text-center">We start with a deep understanding of your goals and challenges.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-purple-400 w-full md:w-1/3">
                    <svg class="w-12 h-12 text-purple-500 mb-4 animate-spin-slow" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-dasharray="6 6" /></svg>
                    <h4 class="text-xl font-bold text-pink-800 mb-2">Execution</h4>
                    <p class="text-gray-600 text-center">Our team delivers with precision, creativity, and transparency.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-purple-400 w-full md:w-1/3">
                    <svg class="w-12 h-12 text-purple-500 mb-4 animate-float" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" /></svg>
                    <h4 class="text-xl font-bold text-pink-800 mb-2">Results</h4>
                    <p class="text-gray-600 text-center">We measure success by your satisfaction and business growth.</p>
                </div>
            </div>
        </div>
        <!-- New: Portfolio Clients Section -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h3 class="text-3xl font-extrabold text-center text-pink-900 mb-10">Our Clients</h3>
            <div class="flex flex-wrap justify-center gap-8">
                <img src="{{ asset('images/client1.png') }}" alt="Client 1" class="h-16 grayscale hover:grayscale-0 transition duration-300" />
                <img src="{{ asset('images/client2.png') }}" alt="Client 2" class="h-16 grayscale hover:grayscale-0 transition duration-300" />
                <img src="{{ asset('images/client3.png') }}" alt="Client 3" class="h-16 grayscale hover:grayscale-0 transition duration-300" />
                <img src="{{ asset('images/client4.png') }}" alt="Client 4" class="h-16 grayscale hover:grayscale-0 transition duration-300" />
            </div>
        </div>
    </section>
@endsection
