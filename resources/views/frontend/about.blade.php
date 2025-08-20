{{-- resources/views/about.blade.php --}}
@extends('layouts.app')

@section('title', 'About | SoftNovaIT')

@section('content')
    {{-- Hero / Banner Section --}}
    <section class="relative h-[60vh] flex items-center justify-center bg-gray-900 text-white mb-12">
        <img src="{{ asset('images/about-banner.jpg') }}" alt="About Us Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
        <div class="relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-2 drop-shadow-lg">About Us</h1>
            <p class="text-xl mb-4">Empowering businesses with innovative IT solutions</p>
        </div>
    </section>
    <section class="relative max-w-7xl mx-auto px-4 py-24 bg-gradient-to-br from-blue-50 via-white to-indigo-100 rounded-3xl shadow-2xl overflow-hidden animate-fade-in">
        <div class="absolute -top-16 -left-16 w-72 h-72 bg-blue-200 opacity-20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
        <div class="flex flex-col md:flex-row items-center gap-16 z-10">
            <div class="flex-1 flex flex-col items-center md:items-start">
                <h1 class="text-5xl font-extrabold mb-6 text-indigo-900 drop-shadow-lg animate-fade-in-up">About <span class="text-blue-500">SoftNovaIT</span></h1>
                <p class="text-lg text-gray-700 mb-6 max-w-xl animate-fade-in-up">We are a passionate team of innovators, technologists, and strategists dedicated to delivering world-class IT solutions. With over 20 years of combined experience, we empower businesses to thrive in the digital era through creativity, expertise, and a client-first approach.</p>
                <div class="flex flex-wrap gap-6 mb-8 animate-fade-in-up">
                    <div class="bg-blue-100 border-l-4 border-blue-500 px-6 py-4 rounded-xl shadow flex items-center gap-4">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                        <span class="text-indigo-900 font-bold text-lg">20+ Years Experience</span>
                    </div>
                    <div class="bg-blue-100 border-l-4 border-blue-500 px-6 py-4 rounded-xl shadow flex items-center gap-4">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2z" /></svg>
                        <span class="text-indigo-900 font-bold text-lg">100+ Trusted Clients</span>
                    </div>
                    <div class="bg-blue-100 border-l-4 border-blue-500 px-6 py-4 rounded-xl shadow flex items-center gap-4">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" /></svg>
                        <span class="text-indigo-900 font-bold text-lg">Award-Winning Team</span>
                    </div>
                    <div class="bg-blue-100 border-l-4 border-blue-500 px-6 py-4 rounded-xl shadow flex items-center gap-4">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                        <span class="text-indigo-900 font-bold text-lg">Global Delivery & Support</span>
                    </div>
                </div>
                <a href="{{ url('/contact') }}" class="inline-block px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-bold rounded-full shadow-lg hover:scale-105 hover:from-indigo-500 hover:to-blue-500 transition-all duration-300 animate-bounce">Get in Touch</a>
            </div>
            <div class="flex-1 flex justify-center items-center relative animate-fade-in-up">
                <div class="relative w-80 h-80">
                    <img src="{{ asset('images/about-hero.jpg') }}" alt="About SoftNovaIT" class="rounded-3xl shadow-2xl w-full h-full object-cover border-4 border-blue-400 animate-float" />
                    <svg class="absolute -top-8 -left-8 w-24 h-24 text-blue-200 animate-spin-slow" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 48 48"><circle cx="24" cy="24" r="20" stroke-dasharray="8 8" /></svg>
                    <svg class="absolute -bottom-8 -right-8 w-24 h-24 text-indigo-200 animate-spin-slow" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 48 48"><circle cx="24" cy="24" r="20" stroke-dasharray="8 8" /></svg>
                </div>
            </div>
        </div>
        <div class="mt-20 grid grid-cols-1 md:grid-cols-2 gap-12 z-10 animate-fade-in-up">
            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col gap-4 border-l-4 border-blue-400">
                <h3 class="text-2xl font-bold text-indigo-800 mb-2">Our Mission</h3>
                <p class="text-gray-700">To empower organizations with innovative technology solutions that drive growth, efficiency, and digital transformation.</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col gap-4 border-l-4 border-blue-400">
                <h3 class="text-2xl font-bold text-indigo-800 mb-2">Our Vision</h3>
                <p class="text-gray-700">To be a global leader in IT services, recognized for our creativity, reliability, and client success stories.</p>
            </div>
        </div>
        <div class="mt-20 flex flex-col md:flex-row gap-12 z-10 animate-fade-in-up">
            <div class="flex-1 bg-blue-100 rounded-2xl shadow-lg p-8 flex flex-col gap-4 border-l-4 border-blue-400">
                <h3 class="text-2xl font-bold text-indigo-800 mb-2">Why Choose Us?</h3>
                <ul class="list-disc list-inside text-gray-700 space-y-2">
                    <li>Client-centric approach with tailored solutions</li>
                    <li>Cutting-edge technology and best practices</li>
                    <li>Transparent communication and agile delivery</li>
                    <li>Proven track record of success</li>
                </ul>
            </div>
            <div class="flex-1 bg-blue-100 rounded-2xl shadow-lg p-8 flex flex-col gap-4 border-l-4 border-blue-400">
                <h3 class="text-2xl font-bold text-indigo-800 mb-2">Our Values</h3>
                <ul class="list-disc list-inside text-gray-700 space-y-2">
                    <li>Innovation & Excellence</li>
                    <li>Integrity & Trust</li>
                    <li>Collaboration & Respect</li>
                    <li>Continuous Learning</li>
                </ul>
            </div>
        </div>
        <!-- New: Leadership Section -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h3 class="text-3xl font-extrabold text-center text-indigo-900 mb-10">Leadership</h3>
            <div class="flex flex-col md:flex-row gap-10 justify-center items-center">
                <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-blue-400 w-full md:w-1/3">
                    <img src="{{ asset('images/team1.jpg') }}" alt="Jane Doe" class="w-28 h-28 rounded-full mb-4 border-4 border-blue-400 object-cover" />
                    <h4 class="text-xl font-bold text-indigo-800">Jane Doe</h4>
                    <p class="text-blue-700 font-medium mb-2">CEO & Founder</p>
                    <p class="text-gray-600 text-center">Visionary leader with 15+ years in IT and business strategy.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-blue-400 w-full md:w-1/3">
                    <img src="{{ asset('images/team2.jpg') }}" alt="John Smith" class="w-28 h-28 rounded-full mb-4 border-4 border-blue-400 object-cover" />
                    <h4 class="text-xl font-bold text-indigo-800">John Smith</h4>
                    <p class="text-blue-700 font-medium mb-2">Lead Developer</p>
                    <p class="text-gray-600 text-center">Tech innovator and architect, leading our development teams.</p>
                </div>
            </div>
        </div>
        <!-- New: Our Process Section -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h3 class="text-3xl font-extrabold text-center text-indigo-900 mb-10">Our Process</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="bg-blue-50 rounded-2xl shadow-lg p-6 flex flex-col items-center border-b-4 border-blue-400">
                    <span class="text-4xl font-bold text-blue-500 mb-2">1</span>
                    <h4 class="text-lg font-bold text-indigo-800 mb-1">Discovery</h4>
                    <p class="text-gray-600 text-center">We listen to your needs and analyze your business goals.</p>
                </div>
                <div class="bg-blue-50 rounded-2xl shadow-lg p-6 flex flex-col items-center border-b-4 border-blue-400">
                    <span class="text-4xl font-bold text-blue-500 mb-2">2</span>
                    <h4 class="text-lg font-bold text-indigo-800 mb-1">Planning</h4>
                    <p class="text-gray-600 text-center">We design a tailored solution and roadmap for your project.</p>
                </div>
                <div class="bg-blue-50 rounded-2xl shadow-lg p-6 flex flex-col items-center border-b-4 border-blue-400">
                    <span class="text-4xl font-bold text-blue-500 mb-2">3</span>
                    <h4 class="text-lg font-bold text-indigo-800 mb-1">Execution</h4>
                    <p class="text-gray-600 text-center">Our expert team develops, tests, and delivers your solution.</p>
                </div>
                <div class="bg-blue-50 rounded-2xl shadow-lg p-6 flex flex-col items-center border-b-4 border-blue-400">
                    <span class="text-4xl font-bold text-blue-500 mb-2">4</span>
                    <h4 class="text-lg font-bold text-indigo-800 mb-1">Support</h4>
                    <p class="text-gray-600 text-center">We provide ongoing support and continuous improvement.</p>
                </div>
            </div>
        </div>
        <!-- New: Partners Section -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h3 class="text-3xl font-extrabold text-center text-indigo-900 mb-10">Our Partners</h3>
            <div class="flex flex-wrap justify-center gap-8">
                <img src="{{ asset('images/partner1.png') }}" alt="Partner 1" class="h-16 grayscale hover:grayscale-0 transition duration-300" />
                <img src="{{ asset('images/partner2.png') }}" alt="Partner 2" class="h-16 grayscale hover:grayscale-0 transition duration-300" />
                <img src="{{ asset('images/partner3.png') }}" alt="Partner 3" class="h-16 grayscale hover:grayscale-0 transition duration-300" />
                <img src="{{ asset('images/partner4.png') }}" alt="Partner 4" class="h-16 grayscale hover:grayscale-0 transition duration-300" />
            </div>
        </div>
        <!-- New: Testimonials Section -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h3 class="text-3xl font-extrabold text-center text-indigo-900 mb-10">Testimonials</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-blue-400">
                    <p class="text-gray-700 italic mb-4">“SoftNovaIT delivered our project on time and exceeded our expectations. Their team is highly professional and responsive.”</p>
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/client1.jpg') }}" alt="Client 1" class="w-12 h-12 rounded-full object-cover border-2 border-blue-400" />
                        <div>
                            <div class="font-bold text-indigo-800">Emily R.</div>
                            <div class="text-sm text-gray-500">CEO, Acme Corp</div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-blue-400">
                    <p class="text-gray-700 italic mb-4">“Their innovative solutions helped us grow our business. We highly recommend SoftNovaIT!”</p>
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/client2.jpg') }}" alt="Client 2" class="w-12 h-12 rounded-full object-cover border-2 border-blue-400" />
                        <div>
                            <div class="font-bold text-indigo-800">Michael S.</div>
                            <div class="text-sm text-gray-500">CTO, BetaTech</div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-blue-400">
                    <p class="text-gray-700 italic mb-4">“Excellent support and communication throughout our project. We look forward to working with them again.”</p>
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/client3.jpg') }}" alt="Client 3" class="w-12 h-12 rounded-full object-cover border-2 border-blue-400" />
                        <div>
                            <div class="font-bold text-indigo-800">Sara L.</div>
                            <div class="text-sm text-gray-500">Manager, Gamma Solutions</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
