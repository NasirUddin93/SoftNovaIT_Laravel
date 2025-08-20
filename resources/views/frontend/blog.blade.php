{{-- resources/views/blog.blade.php --}}
@extends('layouts.app')

@section('title', 'Blog | SoftNovaIT')

@section('content')
    {{-- Hero / Banner Section --}}
    <section class="relative h-[60vh] flex items-center justify-center bg-purple-900 text-white mb-12">
        <img src="{{ asset('images/portfolio-banner.jpg') }}" alt="Blog Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
        <div class="relative z-10 text-center">
            <h1 class="text-5xl font-bold mb-2 drop-shadow-lg">Our Blog</h1>
            <p class="text-xl mb-4">Insights, news, and tips from the SoftNovaIT team</p>
        </div>
    </section>
    <section class="relative max-w-7xl mx-auto px-4 py-24 bg-gradient-to-br from-pink-50 via-white to-purple-100 rounded-3xl shadow-2xl overflow-hidden animate-fade-in">
        <div class="absolute -top-16 -left-16 w-72 h-72 bg-pink-200 opacity-20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
        <div class="flex flex-col items-center z-10">
            <h1 class="text-5xl font-extrabold mb-6 text-purple-900 drop-shadow-lg animate-fade-in-up">Our <span class="text-pink-500">Blog</span></h1>
            <p class="text-lg text-gray-700 mb-12 max-w-2xl text-center animate-fade-in-up">Insights, news, and tips from the SoftNovaIT team. Stay updated with the latest in technology and innovation.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 z-10 animate-fade-in-up">
            @foreach ([
                ['img' => 'blog1.jpg', 'title' => 'The Future of AI in Business', 'desc' => 'How artificial intelligence is transforming industries and what it means for your company.', 'date' => 'Aug 2025', 'author' => 'Jane Doe'],
                ['img' => 'blog2.jpg', 'title' => 'Cloud Security Best Practices', 'desc' => 'Protect your data and infrastructure with these essential cloud security tips.', 'date' => 'Jul 2025', 'author' => 'John Smith'],
                ['img' => 'blog3.jpg', 'title' => 'UI/UX Trends for 2025', 'desc' => 'Discover the latest design trends that are shaping user experiences this year.', 'date' => 'Jun 2025', 'author' => 'Alice Lee'],
                ['img' => 'blog4.jpg', 'title' => 'DevOps for Modern Teams', 'desc' => 'Streamline your development and deployment with proven DevOps strategies.', 'date' => 'May 2025', 'author' => 'Michael Chen'],
                ['img' => 'blog5.jpg', 'title' => 'Building Scalable Cloud Apps', 'desc' => 'Key principles and tools for creating scalable, reliable cloud applications.', 'date' => 'Apr 2025', 'author' => 'Sara Patel'],
                ['img' => 'blog6.jpg', 'title' => 'Agile Project Management', 'desc' => 'How agile methodologies drive project success and client satisfaction.', 'date' => 'Mar 2025', 'author' => 'David Kim'],
            ] as $post)
            <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden cursor-pointer transform hover:scale-105 hover:bg-pink-50 transition-transform duration-300 border-t-4 border-purple-400 animate-fade-in-up">
                <div class="overflow-hidden h-48">
                    <img src="{{ asset('images/' . $post['img']) }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                </div>
                <div class="absolute top-4 left-4 bg-gradient-to-r from-pink-400 to-purple-400 text-white px-4 py-1 rounded-full text-xs font-bold shadow animate-bounce">{{ $post['date'] }}</div>
                <div class="p-6 flex flex-col gap-2">
                    <h3 class="text-xl font-bold text-purple-800 group-hover:text-pink-600 transition-colors duration-300">{{ $post['title'] }}</h3>
                    <p class="text-gray-700 mb-2">{{ $post['desc'] }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-xs text-gray-500">By {{ $post['author'] }}</span>
                    </div>
                    <a href="#" class="inline-block mt-2 text-pink-600 font-semibold hover:underline transition-all duration-300">Read More →</a>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-pink-200/80 to-purple-200/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none z-20 animate-fade-in"></div>
                <svg class="absolute -bottom-8 -right-8 w-32 h-32 text-pink-200 opacity-60 animate-spin-slow z-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 48 48"><circle cx="24" cy="24" r="20" stroke-dasharray="8 8" /></svg>
            </div>
            @endforeach
        </div>
        <!-- New: Blog Call to Action -->
        <div class="mt-20 flex justify-center z-10">
            <a href="#" class="px-8 py-4 bg-gradient-to-r from-pink-500 to-purple-500 text-white font-bold rounded-full shadow-lg hover:scale-105 hover:from-purple-500 hover:to-pink-500 transition-all duration-300 animate-fade-in-up">View All Posts</a>
        </div>
    </section>

    <!-- New: Featured Post Section -->
    <section class="max-w-5xl mx-auto mb-20 px-4">
        <div class="bg-gradient-to-br from-purple-100 to-pink-100 rounded-3xl shadow-2xl p-10 flex flex-col md:flex-row items-center gap-10 animate-fade-in-up">
            <img src="{{ asset('images/blog_featured.jpg') }}" alt="Featured Post" class="w-64 h-64 object-cover rounded-2xl shadow-lg mb-6 md:mb-0" />
            <div>
                <h2 class="text-3xl font-extrabold text-purple-900 mb-4">Featured: Embracing Digital Transformation</h2>
                <p class="text-gray-700 mb-4">Discover how leading organizations are leveraging digital transformation to drive innovation, efficiency, and growth. Learn actionable strategies and real-world examples from industry experts.</p>
                <a href="#" class="inline-block px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-500 text-white font-bold rounded-full shadow-lg hover:scale-105 transition-all duration-300">Read Full Story</a>
            </div>
        </div>
    </section>

    <!-- New: Categories Section -->
    <section class="max-w-4xl mx-auto mb-20 px-4">
        <h2 class="text-2xl font-bold mb-6 text-purple-900">Categories</h2>
        <div class="flex flex-wrap gap-4">
            <a href="#" class="px-6 py-2 bg-pink-100 text-pink-700 rounded-full font-semibold shadow hover:bg-pink-200 transition">AI & Machine Learning</a>
            <a href="#" class="px-6 py-2 bg-purple-100 text-purple-700 rounded-full font-semibold shadow hover:bg-purple-200 transition">Cloud Computing</a>
            <a href="#" class="px-6 py-2 bg-blue-100 text-blue-700 rounded-full font-semibold shadow hover:bg-blue-200 transition">UI/UX Design</a>
            <a href="#" class="px-6 py-2 bg-green-100 text-green-700 rounded-full font-semibold shadow hover:bg-green-200 transition">DevOps</a>
            <a href="#" class="px-6 py-2 bg-yellow-100 text-yellow-700 rounded-full font-semibold shadow hover:bg-yellow-200 transition">Project Management</a>
            <a href="#" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-full font-semibold shadow hover:bg-gray-200 transition">Security</a>
        </div>
    </section>

    <!-- New: Newsletter Signup Section -->
    <section class="max-w-3xl mx-auto mb-20 px-4">
        <div class="bg-white rounded-3xl shadow-xl p-10 flex flex-col items-center animate-fade-in-up">
            <h2 class="text-2xl font-bold text-purple-900 mb-4">Subscribe to Our Newsletter</h2>
            <p class="text-gray-700 mb-6 text-center">Get the latest news, insights, and resources delivered straight to your inbox.</p>
            <form class="w-full flex flex-col md:flex-row gap-4 justify-center items-center" id="newsletterForm">
                <input type="email" name="email" required placeholder="Your email address" class="flex-1 px-4 py-3 border border-purple-200 rounded-lg focus:ring-2 focus:ring-pink-400 outline-none transition" />
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-500 text-white font-bold rounded-lg shadow-lg hover:scale-105 transition-transform duration-300">Subscribe</button>
            </form>
            <div id="newsletterSuccess" class="hidden mt-6 text-green-700 font-bold text-center animate-fade-in-up">Thank you for subscribing!</div>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('#newsletterForm').on('submit', function(e) {
                e.preventDefault();
                $('#newsletterForm').fadeOut(400, function() {
                    $('#newsletterSuccess').fadeIn(600);
                });
            });
        });
        </script>
    </section>
@endsection
