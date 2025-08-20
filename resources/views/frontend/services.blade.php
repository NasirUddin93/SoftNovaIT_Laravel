{{-- resources/views/services.blade.php --}}
@extends('layouts.app')

@section('title', 'Services | SoftNovaIT')

@section('content')
    {{-- Hero / Banner Section --}}
    <section class="relative h-[60vh] flex items-center justify-center bg-blue-900 text-white mb-12">
        <img src="{{ asset('images/services-banner.jpg') }}" alt="Our Services Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
        <div class="relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-2 drop-shadow-lg">Our Services</h1>
            <p class="text-xl mb-4">Innovative IT solutions for your business</p>
            <a href="/contact" class="bg-blue-600 text-white px-8 py-3 rounded text-lg font-semibold shadow hover:bg-blue-700">Contact Us</a>
        </div>
    </section>
    <section class="max-w-4xl mx-auto mb-12 px-4 text-center">
        <h2 class="text-3xl font-semibold mb-2">What We Offer</h2>
        <p class="mb-2">SoftNovaIT delivers a full spectrum of IT services, from custom software and web development to AI, networking, and security solutions. Our expert team combines innovation, experience, and a client-first approach to help your business thrive in the digital age.</p>
    </section>
    <section class="relative max-w-7xl mx-auto px-4 py-24 bg-gradient-to-br from-cyan-50 via-white to-blue-100 rounded-3xl shadow-2xl overflow-hidden animate-fade-in">
        <div class="absolute -top-16 -left-16 w-72 h-72 bg-cyan-200 opacity-20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
        <div class="flex flex-col items-center z-10">
            <h1 class="text-5xl font-extrabold mb-6 text-blue-900 drop-shadow-lg animate-fade-in-up">Our <span class="text-cyan-500">Services</span></h1>
            <p class="text-lg text-gray-700 mb-12 max-w-2xl text-center animate-fade-in-up">Discover our wide range of IT solutions designed to help your business grow, innovate, and succeed in the digital world.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 z-10 animate-fade-in-up">
            <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center border-t-4 border-cyan-400 hover:scale-105 hover:bg-cyan-50 transition-transform duration-300">
                <div class="bg-cyan-100 p-4 rounded-full mb-4"><svg class="w-10 h-10 text-cyan-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m4 0h-1V7h-1m-4 0h1v4h1m-4 0h1v4h1" /></svg></div>
                <h3 class="text-2xl font-bold text-blue-800 mb-2">Custom Software Development</h3>
                <p class="text-gray-700 text-center mb-4">Tailored web, mobile, and desktop solutions to fit your unique business needs.</p>
                <a href="#" class="text-cyan-600 font-semibold hover:underline">Learn More →</a>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center border-t-4 border-cyan-400 hover:scale-105 hover:bg-cyan-50 transition-transform duration-300">
                <div class="bg-cyan-100 p-4 rounded-full mb-4"><svg class="w-10 h-10 text-cyan-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h2a4 4 0 014 4v2" /></svg></div>
                <h3 class="text-2xl font-bold text-blue-800 mb-2">Cloud Solutions</h3>
                <p class="text-gray-700 text-center mb-4">Scalable, secure cloud migration, integration, and management services.</p>
                <a href="#" class="text-cyan-600 font-semibold hover:underline">Learn More →</a>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center border-t-4 border-cyan-400 hover:scale-105 hover:bg-cyan-50 transition-transform duration-300">
                <div class="bg-cyan-100 p-4 rounded-full mb-4"><svg class="w-10 h-10 text-cyan-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg></div>
                <h3 class="text-2xl font-bold text-blue-800 mb-2">IT Consulting</h3>
                <p class="text-gray-700 text-center mb-4">Expert advice and strategy to optimize your technology investments.</p>
                <a href="#" class="text-cyan-600 font-semibold hover:underline">Learn More →</a>
            </div>
        </div>
        <!-- New: More Services Section -->
        <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-12 z-10 animate-fade-in-up">
            <div class="bg-cyan-50 rounded-2xl shadow-lg p-8 flex flex-col items-center border-b-4 border-cyan-400">
                <h4 class="text-lg font-bold text-blue-800 mb-2">UI/UX Design</h4>
                <p class="text-gray-600 text-center">Modern, user-focused design for web and mobile applications.</p>
            </div>
            <div class="bg-cyan-50 rounded-2xl shadow-lg p-8 flex flex-col items-center border-b-4 border-cyan-400">
                <h4 class="text-lg font-bold text-blue-800 mb-2">DevOps & Automation</h4>
                <p class="text-gray-600 text-center">Streamline your development and deployment processes for faster delivery.</p>
            </div>
            <div class="bg-cyan-50 rounded-2xl shadow-lg p-8 flex flex-col items-center border-b-4 border-cyan-400">
                <h4 class="text-lg font-bold text-blue-800 mb-2">Cybersecurity</h4>
                <p class="text-gray-600 text-center">Protect your business with advanced security solutions and monitoring.</p>
            </div>
        </div>
        <!-- New: How We Work Section -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h3 class="text-3xl font-extrabold text-center text-blue-900 mb-10">How We Work</h3>
            <div class="flex flex-col md:flex-row gap-10 justify-center items-center">
                <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-cyan-400 w-full md:w-1/3">
                    <svg class="w-12 h-12 text-cyan-500 mb-4 animate-bounce" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                    <h4 class="text-xl font-bold text-blue-800 mb-2">Collaborative Approach</h4>
                    <p class="text-gray-600 text-center">We work closely with clients to ensure every solution is a perfect fit.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-cyan-400 w-full md:w-1/3">
                    <svg class="w-12 h-12 text-cyan-500 mb-4 animate-spin-slow" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-dasharray="6 6" /></svg>
                    <h4 class="text-xl font-bold text-blue-800 mb-2">Agile Delivery</h4>
                    <p class="text-gray-600 text-center">We use agile methodologies for fast, flexible, and transparent delivery.</p>
                </div>
            </div>
        </div>
        <!-- New: Industries Served Section -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h3 class="text-3xl font-extrabold text-center text-blue-900 mb-10">Industries We Serve</h3>
            <div class="flex flex-wrap justify-center gap-8">
                <div class="bg-cyan-100 rounded-xl px-8 py-6 shadow flex flex-col items-center w-56 mb-4">
                    <svg class="w-10 h-10 text-cyan-500 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v4a1 1 0 001 1h3v2a1 1 0 001 1h2a1 1 0 001-1v-2h3a1 1 0 001-1V7" /></svg>
                    <span class="font-bold text-blue-800">Finance</span>
                </div>
                <div class="bg-cyan-100 rounded-xl px-8 py-6 shadow flex flex-col items-center w-56 mb-4">
                    <svg class="w-10 h-10 text-cyan-500 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                    <span class="font-bold text-blue-800">Healthcare</span>
                </div>
                <div class="bg-cyan-100 rounded-xl px-8 py-6 shadow flex flex-col items-center w-56 mb-4">
                    <svg class="w-10 h-10 text-cyan-500 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2z" /></svg>
                    <span class="font-bold text-blue-800">Retail</span>
                </div>
                <div class="bg-cyan-100 rounded-xl px-8 py-6 shadow flex flex-col items-center w-56 mb-4">
                    <svg class="w-10 h-10 text-cyan-500 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" /></svg>
                    <span class="font-bold text-blue-800">Education</span>
                </div>
                <div class="bg-cyan-100 rounded-xl px-8 py-6 shadow flex flex-col items-center w-56 mb-4">
                    <svg class="w-10 h-10 text-cyan-500 mb-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8" /></svg>
                    <span class="font-bold text-blue-800">Logistics</span>
                </div>
            </div>
        </div>
    </section>
@endsection
