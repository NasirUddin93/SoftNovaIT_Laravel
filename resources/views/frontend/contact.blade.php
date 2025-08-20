{{-- resources/views/contact.blade.php --}}
@extends('layouts.app')

@section('title', 'Contact | SoftNovaIT')

@section('content')
    {{-- Hero / Banner Section --}}
    <section class="relative h-[60vh] flex items-center justify-center bg-blue-900 text-white mb-12">
        <img src="{{ asset('images/about-banner.jpg') }}" alt="Contact Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
        <div class="relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-2 drop-shadow-lg">Contact Us</h1>
            <p class="text-xl mb-4">We’d love to hear from you! Reach out for project inquiries, support, or just to say hello.</p>
        </div>
    </section>
    <section class="relative max-w-5xl mx-auto px-4 py-24 bg-gradient-to-br from-blue-50 via-white to-green-100 rounded-3xl shadow-2xl overflow-hidden animate-fade-in">
        <div class="absolute -top-16 -left-16 w-72 h-72 bg-blue-200 opacity-20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-green-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
        <div class="flex flex-col items-center z-10">
            <h1 class="text-5xl font-extrabold mb-6 text-green-900 drop-shadow-lg animate-fade-in-up">Contact <span class="text-blue-500">Us</span></h1>
            <p class="text-lg text-gray-700 mb-12 max-w-2xl text-center animate-fade-in-up">We’d love to hear from you! Reach out for project inquiries, support, or just to say hello.</p>
        </div>
        <div class="flex flex-col md:flex-row gap-16 z-10">
            <div class="flex-1 flex flex-col justify-center items-center text-center md:text-left md:items-start">
                <h3 class="text-2xl font-bold text-green-800 mb-4">Get in Touch</h3>
                <div class="flex flex-col gap-4 text-lg mb-8">
                    <div class="flex items-center gap-3"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 01-8 0 4 4 0 018 0z" /></svg> info@softnovait.com</div>
                    <div class="flex items-center gap-3"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8" /></svg> +1 234 567 8900</div>
                    <div class="flex items-center gap-3"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5" /></svg> 123 Main St, City, Country</div>
                </div>
                <div class="flex gap-4 mt-4">
                    <a href="#" class="text-blue-600 hover:underline">LinkedIn</a>
                    <a href="#" class="text-blue-400 hover:underline">Twitter</a>
                    <a href="#" class="text-green-600 hover:underline">Facebook</a>
                </div>
            </div>
            <div class="flex-1 bg-white rounded-2xl shadow-lg p-10 animate-fade-in-up">
                <form class="space-y-6" id="contactForm">
                    <div>
                        <label for="name" class="block text-green-700 font-semibold mb-1">Name</label>
                        <input type="text" id="name" name="name" required class="w-full px-4 py-3 border border-green-200 rounded-lg focus:ring-2 focus:ring-green-400 outline-none transition" />
                    </div>
                    <div>
                        <label for="email" class="block text-green-700 font-semibold mb-1">Email</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-green-200 rounded-lg focus:ring-2 focus:ring-green-400 outline-none transition" />
                    </div>
                    <div>
                        <label for="message" class="block text-green-700 font-semibold mb-1">Message</label>
                        <textarea id="message" name="message" rows="4" required class="w-full px-4 py-3 border border-green-200 rounded-lg focus:ring-2 focus:ring-green-400 outline-none transition"></textarea>
                    </div>
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-green-500 to-blue-500 text-white font-bold rounded-lg shadow-lg hover:scale-105 transition-transform duration-300 animate-bounce">Send Message</button>
                </form>
                <div id="contactSuccess" class="hidden mt-6 text-green-700 font-bold text-center animate-fade-in-up">Thank you! Your message has been sent.</div>
            </div>
        </div>
        <!-- Map Section -->
        <div class="mt-20 z-10 animate-fade-in-up flex justify-center">
            <iframe class="rounded-2xl shadow-lg w-full max-w-2xl h-72 border-0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509374!2d144.9537363153169!3d-37.8162797797517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d43f1f1f1f1%3A0x5045675218ce6e0!2s123%20Main%20St%2C%20City%2C%20Country!5e0!3m2!1sen!2s!4v1620000000000!5m2!1sen!2s" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
