

{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Home | SoftNovaIT')

@section('content')
    {{-- Hero / Banner Section --}}
    <section class="relative h-[60vh] flex items-center justify-center bg-gray-900 text-white mb-16">
        <img src="{{ asset('images/home-banner.jpg') }}" alt="Hero Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
        <div class="relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-4 drop-shadow-lg">Empowering Your Business with IT Innovation</h1>
            <p class="text-xl mb-6">SoftNovaIT – Your Partner in Digital Transformation</p>
            <a href="/contact" class="bg-blue-600 text-white px-8 py-3 rounded text-lg font-semibold shadow hover:bg-blue-700">Get Started</a>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="relative max-w-6xl mx-auto mb-20 px-4 py-16 bg-white rounded-3xl shadow-xl animate-fade-in overflow-hidden">
        <div class="absolute top-0 left-0 w-32 h-32 bg-blue-200 opacity-30 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-48 h-48 bg-blue-300 opacity-20 rounded-full blur-3xl animate-pulse"></div>
        <div class="relative z-10 flex flex-col items-center text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-3 text-blue-900 drop-shadow-lg">About Us</h2>
            <p class="text-lg md:text-xl text-blue-700 font-semibold mb-2">Driven by Innovation, Focused on You</p>
            <p class="mb-10 text-gray-700 max-w-2xl mx-auto">At SoftNovaIT, we blend creativity, technology, and expertise to deliver solutions that help businesses grow and adapt in a digital world. Our team is passionate about building lasting partnerships and making a real impact for our clients.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full mt-6">
                <div class="bg-blue-50 rounded-2xl shadow px-6 py-8 flex flex-col items-center border-t-4 border-blue-400 hover:scale-105 transition-transform duration-300">
                    <div class="bg-blue-100 p-4 rounded-full mb-4"><svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" /></svg></div>
                    <h3 class="font-bold text-blue-800 mb-2 text-xl">Mission</h3>
                    <p class="text-gray-600 text-base">Empower businesses with innovative IT solutions and exceptional service.</p>
                </div>
                <div class="bg-blue-50 rounded-2xl shadow px-6 py-8 flex flex-col items-center border-t-4 border-blue-400 hover:scale-105 transition-transform duration-300">
                    <div class="bg-blue-100 p-4 rounded-full mb-4"><svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2z" /></svg></div>
                    <h3 class="font-bold text-blue-800 mb-2 text-xl">Vision</h3>
                    <p class="text-gray-600 text-base">To be a trusted global leader in digital transformation and technology innovation.</p>
                </div>
                <div class="bg-blue-50 rounded-2xl shadow px-6 py-8 flex flex-col items-center border-t-4 border-blue-400 hover:scale-105 transition-transform duration-300">
                    <div class="bg-blue-100 p-4 rounded-full mb-4"><svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg></div>
                    <h3 class="font-bold text-blue-800 mb-2 text-xl">Values</h3>
                    <ul class="list-disc list-inside text-gray-600 text-base mt-2 space-y-1 text-left">
                        <li>Integrity</li>
                        <li>Collaboration</li>
                        <li>Innovation</li>
                        <li>Excellence</li>
                    </ul>
                </div>
            </div>
        </div>
            <!-- Call to Action centered under both columns -->
    <div class="w-full flex justify-center mt-8 mb-4">
        <a href="/contact" class="inline-block px-10 py-4 bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-bold rounded-full shadow-lg hover:scale-105 hover:from-indigo-500 hover:to-blue-500 transition-all duration-300 animate-bounce">Let’s Work Together</a>
    </div>
    </section>

    </div>
    <!-- Right column (empty or for future content) -->
    <div class="flex-1"></div>
    </section>

    {{-- Services Section (Modern Style) --}}
    <section class="relative max-w-7xl mx-auto mb-20 px-4 py-20 bg-gradient-to-br from-blue-100 via-white to-blue-200 rounded-3xl shadow-2xl animate-fade-in overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-blue-200 opacity-30 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-60 h-60 bg-blue-400 opacity-20 rounded-full blur-3xl animate-pulse"></div>
        <h2 class="text-5xl font-extrabold mb-6 text-center text-blue-900 drop-shadow-lg z-10 tracking-tight">Our Services</h2>
        <p class="text-xl text-center text-blue-700 mb-12 z-10 max-w-2xl mx-auto">Explore our comprehensive suite of IT solutions designed to help your business thrive in a digital world.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 z-10">
            <div class="group bg-white rounded-3xl shadow-2xl px-8 py-12 flex flex-col items-center border-b-4 border-blue-400 hover:border-blue-600 hover:shadow-blue-200 transition-all duration-300 cursor-pointer relative overflow-hidden">
                <div class="absolute -top-8 -right-8 w-20 h-20 bg-blue-100 rounded-full blur-2xl opacity-30 group-hover:scale-110 transition-transform"></div>
                <img src="{{ asset('images/icons/web.svg') }}" alt="Website Solutions" class="mb-5 w-16 h-16 group-hover:animate-bounce" />
                <h3 class="font-bold text-blue-800 mb-2 text-2xl group-hover:text-blue-600 transition-colors">Website Solutions</h3>
                <p class="text-gray-600 text-lg text-center">Custom website design and development for your business needs.</p>
            </div>
            <div class="group bg-white rounded-3xl shadow-2xl px-8 py-12 flex flex-col items-center border-b-4 border-blue-400 hover:border-blue-600 hover:shadow-blue-200 transition-all duration-300 cursor-pointer relative overflow-hidden">
                <div class="absolute -top-8 -right-8 w-20 h-20 bg-blue-100 rounded-full blur-2xl opacity-30 group-hover:scale-110 transition-transform"></div>
                <img src="{{ asset('images/icons/software.svg') }}" alt="Software Solutions" class="mb-5 w-16 h-16 group-hover:animate-spin" />
                <h3 class="font-bold text-blue-800 mb-2 text-2xl group-hover:text-blue-600 transition-colors">Software Solutions</h3>
                <p class="text-gray-600 text-lg text-center">Desktop, mobile apps, ERP, CRM systems tailored for you.</p>
            </div>
            <div class="group bg-white rounded-3xl shadow-2xl px-8 py-12 flex flex-col items-center border-b-4 border-blue-400 hover:border-blue-600 hover:shadow-blue-200 transition-all duration-300 cursor-pointer relative overflow-hidden">
                <div class="absolute -top-8 -right-8 w-20 h-20 bg-blue-100 rounded-full blur-2xl opacity-30 group-hover:scale-110 transition-transform"></div>
                <img src="{{ asset('images/icons/ai.svg') }}" alt="AI Solutions" class="mb-5 w-16 h-16 group-hover:animate-pulse" />
                <h3 class="font-bold text-blue-800 mb-2 text-2xl group-hover:text-blue-600 transition-colors">AI Solutions</h3>
                <p class="text-gray-600 text-lg text-center">Machine Learning, Computer Vision, NLP projects and more.</p>
            </div>
            <div class="group bg-white rounded-3xl shadow-2xl px-8 py-12 flex flex-col items-center border-b-4 border-blue-400 hover:border-blue-600 hover:shadow-blue-200 transition-all duration-300 cursor-pointer relative overflow-hidden">
                <div class="absolute -top-8 -right-8 w-20 h-20 bg-blue-100 rounded-full blur-2xl opacity-30 group-hover:scale-110 transition-transform"></div>
                <img src="{{ asset('images/icons/network.svg') }}" alt="Networking Solutions" class="mb-5 w-16 h-16 group-hover:animate-bounce" />
                <h3 class="font-bold text-blue-800 mb-2 text-2xl group-hover:text-blue-600 transition-colors">Networking Solutions</h3>
                <p class="text-gray-600 text-lg text-center">LAN/WAN setup, server management, networking services.</p>
            </div>
            <div class="group bg-white rounded-3xl shadow-2xl px-8 py-12 flex flex-col items-center border-b-4 border-blue-400 hover:border-blue-600 hover:shadow-blue-200 transition-all duration-300 cursor-pointer relative overflow-hidden">
                <div class="absolute -top-8 -right-8 w-20 h-20 bg-blue-100 rounded-full blur-2xl opacity-30 group-hover:scale-110 transition-transform"></div>
                <img src="{{ asset('images/icons/security.svg') }}" alt="Security Control" class="mb-5 w-16 h-16 group-hover:animate-pulse" />
                <h3 class="font-bold text-blue-800 mb-2 text-2xl group-hover:text-blue-600 transition-colors">Security Control</h3>
                <p class="text-gray-600 text-lg text-center">CCTV, access control, biometric systems for your safety.</p>
            </div>
            <div class="group bg-white rounded-3xl shadow-2xl px-8 py-12 flex flex-col items-center border-b-4 border-blue-400 hover:border-blue-600 hover:shadow-blue-200 transition-all duration-300 cursor-pointer relative overflow-hidden">
                <div class="absolute -top-8 -right-8 w-20 h-20 bg-blue-100 rounded-full blur-2xl opacity-30 group-hover:scale-110 transition-transform"></div>
                <img src="{{ asset('images/icons/ml.svg') }}" alt="Machine Learning" class="mb-5 w-16 h-16 group-hover:animate-spin" />
                <h3 class="font-bold text-blue-800 mb-2 text-2xl group-hover:text-blue-600 transition-colors">Machine Learning</h3>
                <p class="text-gray-600 text-lg text-center">Fingerprint machines, barcode readers, computer accessory integration.</p>
            </div>
        </div>
        <div class="mt-14 flex flex-wrap justify-center gap-8 z-10">
            <div class="bg-blue-50 border-l-4 border-blue-500 px-8 py-5 rounded-xl shadow flex items-center gap-4 animate-fade-in-up transition-transform duration-300 hover:scale-105 group cursor-pointer">
                <svg class="w-10 h-10 text-blue-500 transition-transform duration-300 group-hover:animate-spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                <span class="text-blue-900 font-bold text-lg">Comprehensive IT Solutions</span>
            </div>
            <div class="bg-blue-50 border-l-4 border-blue-500 px-8 py-5 rounded-xl shadow flex items-center gap-4 animate-fade-in-up transition-transform duration-300 hover:scale-105 group cursor-pointer">
                <svg class="w-10 h-10 text-blue-500 transition-transform duration-300 group-hover:animate-bounce" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2z" /></svg>
                <span class="text-blue-900 font-bold text-lg">24/7 Support & Maintenance</span>
            </div>
            <div class="bg-blue-50 border-l-4 border-blue-500 px-8 py-5 rounded-xl shadow flex items-center gap-4 animate-fade-in-up transition-transform duration-300 hover:scale-105 group cursor-pointer">
                <svg class="w-10 h-10 text-blue-500 transition-transform duration-300 group-hover:animate-pulse" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" /></svg>
                <span class="text-blue-900 font-bold text-lg">Cutting-Edge Technologies</span>
            </div>
            <div class="bg-blue-50 border-l-4 border-blue-500 px-8 py-5 rounded-xl shadow flex items-center gap-4 animate-fade-in-up transition-transform duration-300 hover:scale-105 group cursor-pointer">
                <svg class="w-10 h-10 text-blue-500 transition-transform duration-300 group-hover:animate-ping" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 018 0v2" /></svg>
                <span class="text-blue-900 font-bold text-lg">Custom Solutions for Every Client</span>
            </div>
        </div>
    </section>

        <!-- Client Testimonial Section (after Our Services) -->
    <section class="relative max-w-5xl mx-auto mb-20 px-4 py-16 bg-gradient-to-br from-blue-50 via-white to-blue-100 rounded-3xl shadow-xl animate-fade-in overflow-hidden">
        <div class="absolute top-0 left-0 w-24 h-24 bg-blue-200 opacity-20 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-32 h-32 bg-blue-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
        <div class="relative z-10 flex flex-col items-center text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold mb-3 text-blue-900 drop-shadow-lg">What Our Clients Say</h2>
            <p class="text-lg text-blue-700 font-medium mb-8">Real feedback from our valued partners</p>
            <div class="w-full max-w-3xl mx-auto" x-data="{
                testimonials: [
                    {
                        quote: 'SoftNovaIT delivered our project on time and exceeded our expectations. Their team is highly skilled and responsive.',
                        name: 'Sarah Johnson',
                        company: 'Acme Corp',
                        image: 'https://randomuser.me/api/portraits/women/44.jpg'
                    },
                    {
                        quote: 'The best IT partner we have worked with. Their innovative solutions helped us grow our business.',
                        name: 'Michael Lee',
                        company: 'TechWave Solutions',
                        image: 'https://randomuser.me/api/portraits/men/32.jpg'
                    },
                    {
                        quote: 'Professional, creative, and always available. We highly recommend SoftNovaIT for any digital project.',
                        name: 'Priya Patel',
                        company: 'BrightStart Inc.',
                        image: 'https://randomuser.me/api/portraits/women/68.jpg'
                    }
                ],
                current: 0,
                next() { this.current = (this.current + 1) % this.testimonials.length },
                prev() { this.current = (this.current === 0) ? this.testimonials.length - 1 : this.current - 1 },
            }" x-init="setInterval(() => { next() }, 6000)">
                <div class="relative min-h-[220px]">
                    <template x-for="(testimonial, idx) in testimonials" :key="idx">
                        <div x-show="current === idx" class="flex flex-col items-center absolute left-0 top-0 w-full transition-all duration-500" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                            <svg class="w-10 h-10 text-blue-300 mb-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a4 4 0 014-4h1V7a4 4 0 00-8 0v2a4 4 0 004 4h1v2a4 4 0 01-4 4H5" /></svg>
                            <p class="text-xl text-gray-700 font-medium mb-6" x-text="testimonial.quote"></p>
                            <div class="flex items-center gap-4 mt-2">
                                <img :src="testimonial.image" alt="Client photo" class="w-14 h-14 rounded-full border-4 border-blue-200 shadow">
                                <div class="text-left">
                                    <div class="font-bold text-blue-800 text-lg" x-text="testimonial.name"></div>
                                    <div class="text-blue-500 text-sm" x-text="testimonial.company"></div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <button @click="prev" class="absolute left-0 top-1/2 -translate-y-1/2 bg-blue-100 hover:bg-blue-300 text-blue-900 rounded-full p-2 shadow transition-all duration-200"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg></button>
                    <button @click="next" class="absolute right-0 top-1/2 -translate-y-1/2 bg-blue-100 hover:bg-blue-300 text-blue-900 rounded-full p-2 shadow transition-all duration-200"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg></button>
                </div>
            </div>
        </div>
    </section>

    {{-- Portfolio Section --}}
    <section class="relative max-w-7xl mx-auto mb-20 px-4 py-20 bg-white rounded-3xl shadow-2xl animate-fade-in overflow-hidden">
        <div class="absolute top-0 left-0 w-40 h-40 bg-blue-100 opacity-20 rounded-full blur-2xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-60 h-60 bg-blue-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
        <h2 class="text-5xl font-extrabold mb-12 text-center text-blue-900 drop-shadow-lg z-10">Portfolio</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 z-10">
            <div class="relative group overflow-hidden rounded-2xl shadow-xl bg-gradient-to-br from-blue-50 to-blue-200 hover:from-blue-200 hover:to-blue-400 transition-all duration-500">
                <img src="{{ asset('images/project1.jpg') }}" alt="Project 1" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500" />
                <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                    <h3 class="text-2xl font-bold text-white mb-2">E-Commerce Platform</h3>
                    <p class="text-white text-base mb-2">A scalable online store with real-time inventory and payment integration.</p>
                    <span class="inline-block bg-blue-200 text-blue-900 px-3 py-1 rounded-full text-xs font-semibold mb-2">Web Development</span>
                    <a href="#" class="text-white underline font-semibold mt-2">View Details</a>
                </div>
            </div>
            <div class="relative group overflow-hidden rounded-2xl shadow-xl bg-gradient-to-br from-yellow-50 to-yellow-200 hover:from-yellow-200 hover:to-yellow-400 transition-all duration-500">
                <img src="{{ asset('images/project2.jpg') }}" alt="Project 2" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500" />
                <div class="absolute inset-0 bg-gradient-to-t from-yellow-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                    <h3 class="text-2xl font-bold text-white mb-2">Mobile Logistics App</h3>
                    <p class="text-white text-base mb-2">Mobile app for logistics management and real-time tracking.</p>
                    <span class="inline-block bg-yellow-200 text-yellow-900 px-3 py-1 rounded-full text-xs font-semibold mb-2">Mobile Apps</span>
                    <a href="#" class="text-white underline font-semibold mt-2">View Details</a>
                </div>
            </div>
            <div class="relative group overflow-hidden rounded-2xl shadow-xl bg-gradient-to-br from-green-50 to-green-200 hover:from-green-200 hover:to-green-400 transition-all duration-500">
                <img src="{{ asset('images/project3.jpg') }}" alt="Project 3" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500" />
                <div class="absolute inset-0 bg-gradient-to-t from-green-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                    <h3 class="text-2xl font-bold text-white mb-2">AI Analytics Dashboard</h3>
                    <p class="text-white text-base mb-2">AI-powered analytics dashboard for business intelligence.</p>
                    <span class="inline-block bg-green-200 text-green-900 px-3 py-1 rounded-full text-xs font-semibold mb-2">AI Solutions</span>
                    <a href="#" class="text-white underline font-semibold mt-2">View Details</a>
                </div>
            </div>
            <div class="relative group overflow-hidden rounded-2xl shadow-xl bg-gradient-to-br from-pink-50 to-pink-200 hover:from-pink-200 hover:to-pink-400 transition-all duration-500">
                <img src="{{ asset('images/project4.jpg') }}" alt="Project 4" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500" />
                <div class="absolute inset-0 bg-gradient-to-t from-pink-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                    <h3 class="text-2xl font-bold text-white mb-2">Custom ERP Solution</h3>
                    <p class="text-white text-base mb-2">A robust ERP system tailored for enterprise resource planning.</p>
                    <span class="inline-block bg-pink-200 text-pink-900 px-3 py-1 rounded-full text-xs font-semibold mb-2">Enterprise</span>
                    <a href="#" class="text-white underline font-semibold mt-2">View Details</a>
                </div>
            </div>
        </div>
        <div class="mt-14 flex flex-wrap justify-center gap-8 z-10">
            <div class="bg-blue-100 border-l-4 border-blue-500 px-8 py-5 rounded-xl shadow flex items-center gap-4 animate-fade-in-up transition-transform duration-300 hover:scale-105 group cursor-pointer">
                <svg class="w-10 h-10 text-blue-500 transition-transform duration-300 group-hover:animate-spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                <span class="text-blue-900 font-bold text-lg">50+ Projects Delivered</span>
            </div>
            <div class="bg-blue-100 border-l-4 border-blue-500 px-8 py-5 rounded-xl shadow flex items-center gap-4 animate-fade-in-up transition-transform duration-300 hover:scale-105 group cursor-pointer">
                <svg class="w-10 h-10 text-blue-500 transition-transform duration-300 group-hover:animate-bounce" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2z" /></svg>
                <span class="text-blue-900 font-bold text-lg">Award-Winning Solutions</span>
            </div>
            <div class="bg-blue-100 border-l-4 border-blue-500 px-8 py-5 rounded-xl shadow flex items-center gap-4 animate-fade-in-up transition-transform duration-300 hover:scale-105 group cursor-pointer">
                <svg class="w-10 h-10 text-blue-500 transition-transform duration-300 group-hover:animate-pulse" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" /></svg>
                <span class="text-blue-900 font-bold text-lg">Global Clientele</span>
            </div>
        </div>
    </section>

    {{-- Team Section --}}
    @include('components.team-section', ['showCulture' => false])
                </div>
            </div>
            <div class="flex-1 bg-white rounded-2xl shadow-lg p-8 animate-fade-in-up">
                <form class="space-y-4 max-w-md mx-auto" id="contactForm">
                    <div>
                        <label for="name" class="block text-green-700 font-semibold mb-1">Name</label>
                        <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-green-200 rounded-lg focus:ring-2 focus:ring-green-400 outline-none transition" />
                    </div>
                    <div>
                        <label for="email" class="block text-green-700 font-semibold mb-1">Email</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-green-200 rounded-lg focus:ring-2 focus:ring-green-400 outline-none transition" />
                    </div>
                    <div>
                        <label for="message" class="block text-green-700 font-semibold mb-1">Message</label>
                        <textarea id="message" name="message" rows="4" required class="w-full px-4 py-2 border border-green-200 rounded-lg focus:ring-2 focus:ring-green-400 outline-none transition"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2 bg-gradient-to-r from-green-500 to-blue-500 text-white font-bold rounded-lg shadow-lg hover:scale-105 transition-transform duration-300 animate-bounce">Send Message</button>
                </form>
                <div id="contactSuccess" class="hidden mt-6 text-green-700 font-bold text-center animate-fade-in-up">Thank you! Your message has been sent.</div>
            </div>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('#contactForm').on('submit', function(e) {
                e.preventDefault();
                $('#contactForm').fadeOut(400, function() {
                    $('#contactSuccess').fadeIn(600);
                });
            });
        });
        </script>
    </section>
@endsection
