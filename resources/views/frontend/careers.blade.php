{{-- resources/views/careers.blade.php --}}
@extends('layouts.app')

@section('title', 'Careers | SoftNovaIT')

@section('content')
    {{-- Hero / Banner Section --}}
    <section class="relative h-[60vh] flex items-center justify-center bg-green-900 text-white mb-12">
        <img src="{{ asset('images/services-banner.jpg') }}" alt="Careers Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
        <div class="relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-2 drop-shadow-lg">Careers at SoftNovaIT</h1>
            <p class="text-xl mb-4">Join our passionate team and help shape the future of technology</p>
        </div>
    </section>
    <section class="relative max-w-7xl mx-auto px-4 py-24 bg-gradient-to-br from-green-50 via-white to-blue-100 rounded-3xl shadow-2xl overflow-hidden animate-fade-in">
        <div class="absolute -top-16 -left-16 w-72 h-72 bg-green-200 opacity-20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
        <div class="flex flex-col items-center z-10">
            <h1 class="text-5xl font-extrabold mb-6 text-blue-900 drop-shadow-lg animate-fade-in-up">Careers at <span class="text-green-500">SoftNovaIT</span></h1>
            <p class="text-lg text-gray-700 mb-12 max-w-2xl text-center animate-fade-in-up">Join our passionate team and help shape the future of technology. Explore our open positions and discover how you can grow with us.</p>
        </div>
        <!-- Featured Benefits -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-20 animate-fade-in-up">
            <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center border-t-4 border-green-400">
                <svg class="w-10 h-10 text-green-500 mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                <h3 class="text-xl font-bold text-blue-800 mb-2">Growth & Learning</h3>
                <p class="text-gray-700 text-center">Continuous training, mentorship, and opportunities to advance your career.</p>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center border-t-4 border-green-400">
                <svg class="w-10 h-10 text-green-500 mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a5 5 0 00-10 0v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2z" /></svg>
                <h3 class="text-xl font-bold text-blue-800 mb-2">Flexible Work</h3>
                <p class="text-gray-700 text-center">Remote options, flexible hours, and a healthy work-life balance.</p>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center border-t-4 border-green-400">
                <svg class="w-10 h-10 text-green-500 mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" /></svg>
                <h3 class="text-xl font-bold text-blue-800 mb-2">Inclusive Culture</h3>
                <p class="text-gray-700 text-center">A diverse, supportive, and collaborative environment for everyone.</p>
            </div>
        </div>
        <!-- Open Positions -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h2 class="text-3xl font-extrabold text-center text-blue-900 mb-10">Open Positions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                @foreach ([
                    ['title' => 'Full Stack Developer', 'type' => 'Full Time', 'location' => 'Remote', 'desc' => 'Work on exciting web and mobile projects using the latest technologies.'],
                    ['title' => 'UI/UX Designer', 'type' => 'Full Time', 'location' => 'Remote', 'desc' => 'Design beautiful, user-friendly interfaces for our clients.'],
                    ['title' => 'QA Engineer', 'type' => 'Contract', 'location' => 'Remote', 'desc' => 'Ensure the quality and reliability of our software products.'],
                    ['title' => 'Project Manager', 'type' => 'Full Time', 'location' => 'Remote', 'desc' => 'Lead teams and deliver projects on time and within scope.'],
                ] as $job)
                <div class="bg-gradient-to-br from-green-100 to-blue-100 rounded-2xl shadow-xl p-8 flex flex-col gap-3 border-l-4 border-green-400 hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="px-4 py-1 bg-green-500 text-white rounded-full text-xs font-bold">{{ $job['type'] }}</span>
                        <span class="px-4 py-1 bg-blue-500 text-white rounded-full text-xs font-bold">{{ $job['location'] }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800">{{ $job['title'] }}</h3>
                    <p class="text-gray-700">{{ $job['desc'] }}</p>
                    <a href="#" class="mt-2 text-green-600 font-semibold hover:underline">Apply Now →</a>
                </div>
                @endforeach
            </div>
        </div>
        <!-- Life at SoftNovaIT -->
        <div class="mt-20 z-10 animate-fade-in-up">
            <h2 class="text-3xl font-extrabold text-center text-blue-900 mb-10">Life at SoftNovaIT</h2>
            <div class="flex flex-col md:flex-row gap-10 justify-center items-center">
                <img src="{{ asset('images/life1.jpg') }}" alt="Team Event" class="w-80 h-56 object-cover rounded-2xl shadow-lg mb-6 md:mb-0" />
                <div>
                    <p class="text-lg text-gray-700 mb-4">We believe in celebrating achievements, fostering creativity, and supporting each other. Our team enjoys regular events, hackathons, and opportunities to learn and grow together.</p>
                    <ul class="list-disc list-inside text-gray-700 space-y-2">
                        <li>Team-building activities & retreats</li>
                        <li>Hackathons & innovation days</li>
                        <li>Mentorship & learning programs</li>
                        <li>Recognition & rewards</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Application Call to Action -->
        <div class="mt-20 flex justify-center z-10">
            <a href="#" class="px-10 py-5 bg-gradient-to-r from-green-500 to-blue-500 text-white font-bold rounded-full shadow-lg hover:scale-105 hover:from-blue-500 hover:to-green-500 transition-all duration-300 animate-fade-in-up">See All Openings & Apply</a>
        </div>
    </section>
@endsection
