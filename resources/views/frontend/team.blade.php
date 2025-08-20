{{-- resources/views/team.blade.php --}}
@extends('layouts.app')

@section('title', 'Team | SoftNovaIT')

@section('content')
    {{-- Hero / Banner Section --}}
    <section class="relative h-[60vh] flex items-center justify-center bg-indigo-900 text-white mb-12">
        <img src="{{ asset('images/about-banner.jpg') }}" alt="Team Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
        <div class="relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-2 drop-shadow-lg">Meet Our Team</h1>
            <p class="text-xl mb-4">Talented professionals driving innovation at SoftNovaIT</p>
        </div>
    </section>
    <main class="bg-white">
    @include('components.team-section', ['showCulture' => true])
        <section class="max-w-6xl mx-auto mb-20 px-4">
            <h2 class="text-4xl font-extrabold mb-14 text-center text-blue-900 tracking-tight">Our Departments</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                <div class="relative bg-white rounded-3xl shadow-2xl p-10 flex flex-col items-center border-0 hover:scale-105 hover:shadow-blue-200 transition-transform duration-300 overflow-hidden group">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-32 h-32 bg-gradient-to-br from-blue-400 via-indigo-300 to-blue-200 opacity-30 rounded-full blur-2xl group-hover:scale-110 transition-transform"></div>
                    <div class="z-10 flex flex-col items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 p-4 rounded-full mb-4 shadow-lg animate-float">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-indigo-800 mb-2">Development</h3>
                        <p class="text-gray-700 text-center">Our developers build robust, scalable, and innovative solutions for web, mobile, and cloud platforms.</p>
                    </div>
                </div>
                <div class="relative bg-white rounded-3xl shadow-2xl p-10 flex flex-col items-center border-0 hover:scale-105 hover:shadow-blue-200 transition-transform duration-300 overflow-hidden group">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-32 h-32 bg-gradient-to-br from-blue-400 via-indigo-300 to-blue-200 opacity-30 rounded-full blur-2xl group-hover:scale-110 transition-transform"></div>
                    <div class="z-10 flex flex-col items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 p-4 rounded-full mb-4 shadow-lg animate-float">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-indigo-800 mb-2">Design</h3>
                        <p class="text-gray-700 text-center">Our creative team crafts user-centric UI/UX for engaging and accessible digital experiences.</p>
                    </div>
                </div>
                <div class="relative bg-white rounded-3xl shadow-2xl p-10 flex flex-col items-center border-0 hover:scale-105 hover:shadow-blue-200 transition-transform duration-300 overflow-hidden group">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-32 h-32 bg-gradient-to-br from-blue-400 via-indigo-300 to-blue-200 opacity-30 rounded-full blur-2xl group-hover:scale-110 transition-transform"></div>
                    <div class="z-10 flex flex-col items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 p-4 rounded-full mb-4 shadow-lg animate-float">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-indigo-800 mb-2">Quality Assurance</h3>
                        <p class="text-gray-700 text-center">Our QA experts ensure every product is reliable, secure, and meets the highest standards.</p>
                    </div>
                </div>
                <div class="relative bg-white rounded-3xl shadow-2xl p-10 flex flex-col items-center border-0 hover:scale-105 hover:shadow-blue-200 transition-transform duration-300 overflow-hidden group">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-32 h-32 bg-gradient-to-br from-blue-400 via-indigo-300 to-blue-200 opacity-30 rounded-full blur-2xl group-hover:scale-110 transition-transform"></div>
                    <div class="z-10 flex flex-col items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 p-4 rounded-full mb-4 shadow-lg animate-float">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-indigo-800 mb-2">Project Management</h3>
                        <p class="text-gray-700 text-center">Our PMs drive projects forward with agile methods, clear communication, and client focus.</p>
                    </div>
                </div>
                <div class="relative bg-white rounded-3xl shadow-2xl p-10 flex flex-col items-center border-0 hover:scale-105 hover:shadow-blue-200 transition-transform duration-300 overflow-hidden group">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-32 h-32 bg-gradient-to-br from-blue-400 via-indigo-300 to-blue-200 opacity-30 rounded-full blur-2xl group-hover:scale-110 transition-transform"></div>
                    <div class="z-10 flex flex-col items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 p-4 rounded-full mb-4 shadow-lg animate-float">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h2a4 4 0 014 4v2" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-indigo-800 mb-2">DevOps</h3>
                        <p class="text-gray-700 text-center">Our DevOps team automates, monitors, and optimizes infrastructure for seamless delivery.</p>
                    </div>
                </div>
                <div class="relative bg-white rounded-3xl shadow-2xl p-10 flex flex-col items-center border-0 hover:scale-105 hover:shadow-blue-200 transition-transform duration-300 overflow-hidden group">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-32 h-32 bg-gradient-to-br from-blue-400 via-indigo-300 to-blue-200 opacity-30 rounded-full blur-2xl group-hover:scale-110 transition-transform"></div>
                    <div class="z-10 flex flex-col items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 p-4 rounded-full mb-4 shadow-lg animate-float">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-indigo-800 mb-2">Support</h3>
                        <p class="text-gray-700 text-center">Our support specialists provide ongoing help and guidance to ensure client success.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
