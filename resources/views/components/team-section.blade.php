{{-- resources/views/components/team-section.blade.php --}}
<section class="relative max-w-7xl mx-auto px-4 py-24 bg-gradient-to-br from-blue-50 via-white to-indigo-100 rounded-3xl shadow-2xl overflow-hidden animate-fade-in">
    <div class="absolute -top-16 -left-16 w-72 h-72 bg-blue-200 opacity-20 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-300 opacity-10 rounded-full blur-3xl animate-pulse"></div>
    <div class="flex flex-col items-center z-10">
        <h1 class="text-5xl font-extrabold mb-6 text-indigo-900 drop-shadow-lg animate-fade-in-up">Meet Our <span class="text-blue-500">Team</span></h1>
        <p class="text-lg text-gray-700 mb-12 max-w-2xl text-center animate-fade-in-up">Our talented professionals bring passion, expertise, and innovation to every project. Get to know the people behind SoftNovaIT’s success.</p>
    </div>
    @php
        $teamMembers = [
            ['img' => 'team_member_1.png', 'name' => 'Animesh Kumar Paul', 'role' => 'Executive Member', 'desc' => 'Visionary leader with 15+ years in IT and business strategy.', 'linkedin' => '#'],
            ['img' => 'team_member_2.png', 'name' => 'Anwar Hossain Hiron', 'role' => 'Senior Network and Server Engineer', 'desc' => 'Tech innovator and architect, leading our development teams.', 'linkedin' => '#'],
            ['img' => 'team_member_3.jpg', 'name' => 'MD TAREK AHAMED', 'role' => 'Network Specialist', 'desc' => 'Expert in agile delivery and client success management.', 'linkedin' => '#', 'twitter' => '#'],
            ['img' => 'team_member_4.png', 'name' => 'Abdul Aziz', 'role' => 'Database Specialist', 'desc' => 'Creates stunning, user-friendly interfaces and experiences.', 'linkedin' => '#', 'twitter' => '#'],
            ['img' => 'team_member_5.jpg', 'name' => 'Nasir Uddin', 'role' => 'Software Engineer', 'desc' => 'Ensures top-notch quality and smooth project delivery.', 'linkedin' => '#'],
            ['img' => 'team_member_6.png', 'name' => 'Md. Ashragul Islam Emad', 'role' => 'Senior Web Developer', 'desc' => 'Automates, optimizes, and secures our infrastructure.', 'linkedin' => '#', 'twitter' => '#'],
            ['img' => 'team_member_7.png', 'name' => 'Syed Mominul Islam', 'role' => 'Web Developer', 'desc' => 'Bridges client needs and technical solutions.', 'linkedin' => '#'],
            ['img' => 'team_member_8.png', 'name' => 'Joy krishna Mondal', 'role' => 'Marketing Strategist', 'desc' => 'Drives brand growth and digital presence.', 'linkedin' => '#', 'twitter' => '#'],
        ];
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 z-10 animate-fade-in-up">
        @foreach ($teamMembers as $member)
            @php $imgPath = isset($member['img']) ? (str_starts_with($member['img'], 'http') ? $member['img'] : asset('images/' . $member['img'])) : ''; @endphp
            <div class="relative group bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center hover:scale-105 hover:bg-blue-50 transition-transform duration-300 cursor-pointer border-t-4 border-blue-400 animate-fade-in-up">
                <img src="{{ $imgPath }}" alt="{{ $member['name'] }}" class="rounded-full mb-4 w-32 h-32 object-cover border-4 border-blue-400 group-hover:border-blue-600 transition-all duration-300 group-hover:shadow-lg group-hover:scale-110" />
                <h3 class="text-2xl font-bold text-blue-800 mb-1">{{ $member['name'] }}</h3>
                <p class="text-blue-700 font-medium mb-1">{{ $member['role'] }}</p>
                <div class="flex gap-2 mt-1">
                    <a href="{{ $member['linkedin'] }}" class="text-blue-600 hover:underline">LinkedIn</a>
                    @if(isset($member['twitter']))<a href="{{ $member['twitter'] }}" class="text-blue-400 hover:underline">Twitter</a>@endif
                </div>
                <div class="absolute inset-0 bg-blue-900/90 flex flex-col items-center justify-center text-white text-center px-6 py-8 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none group-hover:pointer-events-auto z-20 animate-fade-in-up">
                    <h4 class="text-xl font-bold mb-2">{{ $member['name'] }}</h4>
                    <p class="mb-2 font-semibold">{{ $member['role'] }}</p>
                    <p class="text-base">{{ $member['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
    @if (!empty($showCulture) && $showCulture)
    <div class="mt-20 z-10 animate-fade-in-up">
        <h3 class="text-3xl font-extrabold text-center text-indigo-900 mb-10">Our Culture</h3>
        <div class="flex flex-col md:flex-row gap-10 justify-center items-center">
            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-blue-400 w-full md:w-1/3">
                <svg class="w-12 h-12 text-blue-500 mb-4 animate-bounce" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3" /></svg>
                <h4 class="text-xl font-bold text-indigo-800 mb-2">Collaboration</h4>
                <p class="text-gray-600 text-center">We believe in teamwork, open communication, and shared success.</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-blue-400 w-full md:w-1/3">
                <svg class="w-12 h-12 text-blue-500 mb-4 animate-spin-slow" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-dasharray="6 6" /></svg>
                <h4 class="text-xl font-bold text-indigo-800 mb-2">Growth</h4>
                <p class="text-gray-600 text-center">Continuous learning and development are at the heart of our team.</p>
            </div>
        </div>
    </div>
    @endif
</section>
