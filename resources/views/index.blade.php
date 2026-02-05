<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI-RecruitX | Smart Hiring </title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-900">

<!-- Navbar -->
<header class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-2xl font-bold text-yellow-400">AI RecruitX</a>

        <!-- Navbar Links -->
        <nav class="space-x-6 hidden md:flex items-center" 
             x-data="{ openFeatures: false, openSolutions: false, userMenu: false }">
            
            <!-- Features Dropdown -->
            <div class="relative" @mouseenter="openFeatures = true" @mouseleave="openFeatures = false">
                <button @click="openFeatures = !openFeatures" class="flex items-center space-x-1 hover:text-yellow-400">
                    <span>Features</span>
                    <span x-text="openFeatures ? '▲' : '▼'"></span>
                </button>
                <div x-show="openFeatures" x-transition
                     class="absolute left-0 mt-2 w-96 bg-white text-gray-900 rounded-lg shadow-lg border border-gray-200 p-4 grid grid-cols-2 gap-4 z-50">
                    
                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/resume.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Application Tracking System</h4>
                            <p class="text-sm text-gray-500">Streamline your hiring process easily.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/task.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Recruitment CRM</h4>
                            <p class="text-sm text-gray-500">Manage candidate relationships efficiently.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/analytics.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Interview Analytics</h4>
                            <p class="text-sm text-gray-500">Analyze interviews with smart metrics.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/document.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Resume Parser</h4>
                            <p class="text-sm text-gray-500">Extract candidate info automatically.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/job.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Job Posting</h4>
                            <p class="text-sm text-gray-500">Post jobs to multiple platforms at once.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/customer-support.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Support</h4>
                            <p class="text-sm text-gray-500">24/7 assistance available.</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Solutions Dropdown -->
            <div class="relative" @mouseenter="openSolutions = true" @mouseleave="openSolutions = false">
                <button @click="openSolutions = !openSolutions" class="flex items-center space-x-1 hover:text-yellow-400">
                    <span>Solutions</span>
                    <span x-text="openSolutions ? '▲' : '▼'"></span>
                </button>
                <div x-show="openSolutions" x-transition
                     class="absolute left-0 mt-2 w-96 bg-white text-gray-900 rounded-lg shadow-lg border border-gray-200 p-4 grid grid-cols-2 gap-4 z-50">
                    
                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/task.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Recruitment Tasks</h4>
                            <p class="text-sm text-gray-500">Track and manage recruitment tasks easily.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/calendar.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Automated Scheduler</h4>
                            <p class="text-sm text-gray-500">Automatically schedule interviews.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/laptop.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Freelance Recruiters</h4>
                            <p class="text-sm text-gray-500">Manage freelance hiring efficiently.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/business.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">High Volume Recruiting</h4>
                            <p class="text-sm text-gray-500">Scale your recruitment process effectively.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/organization.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Industries use</h4>
                            <p class="text-sm text-gray-500">AI Tech Businesses, Healthcare, Manufturing, Insurance, Finance.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
                        <img src="https://img.icons8.com/fluency/48/000000/company.png" class="h-6 w-6 mt-1"/>
                        <div>
                            <h4 class="font-semibold text-gray-900">Small and Medium Size Businesses</h4>
                            <p class="text-sm text-gray-500">Smart Hirig for Growing Companies.</p>
                        </div>
                    </a>

                </div>
            </div>

            <a href="{{ route('pricing') }}" class="hover:text-yellow-400">Pricing</a>
            <a href="#" class="hover:text-yellow-400">Contact</a>

            <!-- User Auth -->
            @auth
                <!-- Avatar Dropdown -->
                <div class="relative" @mouseenter="userMenu = true" @mouseleave="userMenu = false">
                    <button @click="userMenu = !userMenu" class="flex items-center space-x-2">
                        <img src="{{ asset('storage/images/user-avatar.png') }}" 
                             alt="User Avatar" class="w-8 h-8 rounded-full border-2 border-yellow-400">
                        <span class="font-medium">{{ Auth::user()->name }}</span>
                    </button>

                    <div x-show="userMenu" x-transition 
                         class="absolute right-0 mt-2 w-48 bg-white text-gray-900 rounded-lg shadow-lg border border-gray-200 z-50">
                        {{-- <a href="{{ route('company.dashboard', auth()->id()) }}" 
                        class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Dashboard</a> --}}
                        <a href="{{ auth()->check() ? route('company.dashboard', ['companyId' => auth()->user()->currentCompany()->id]) : route('home') }}" 
                        class="block px-4 py-2 hover:bg-gray-100 rounded-lg">
                        Dashboard
                        </a>

                        <a href="{{ route('profile') }}" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 rounded-lg">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" 
                   class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold px-5 py-2 rounded-lg shadow-md transition">
                    Sign In
                </a>
            @endauth
        </nav>
    </div>
</header>
<!-- Hero Section -->
<section class="bg-gradient-to-r from-gray-900 to-indigo-900 text-white pt-28 pb-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 grid md:grid-cols-2 items-center gap-12">
        <div>
            <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                Hire Smarter, Faster, and Fairer with <span class="text-yellow-400">AI RecruitX</span>
            </h1>
            <p class="text-lg mb-8 text-gray-200">
                Transform your recruitment process using Smart resume parsing, automated candidate matching,
                and smart scheduling — all in one platform.
            </p>
            <div class="flex space-x-4">
                {{-- <a href="{{ route('company.dashboard', auth()->id()) }}"
                   class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold px-6 py-3 rounded-lg shadow-md transition">
                    Get Started
                </a> --}}
                <a href="{{ auth()->check() ? route('company.dashboard', ['companyId' => auth()->user()->currentCompany()->id]) : route('register') }}"
                    class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold px-6 py-3 rounded-lg shadow-md transition">
                    Get Started
                </a>

                <a href="{{ route('pricing') }}"
                   class="border border-yellow-400 text-yellow-400 px-6 py-3 rounded-lg hover:bg-yellow-400 hover:text-gray-900 transition">
                    View Pricing
                </a>
            </div>
        </div>
        <div class="hidden md:block">
            <img src="storage\images\ATS_2.svg"
                 alt="AI Recruitment Process Illustration"
                 class="rounded-xl shadow-lg">
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gray">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-12">Why Choose AI-RecruitX?</h2>
        <div class="grid md:grid-cols-3 gap-10">
            <div class="p-8 border rounded-2xl shadow hover:shadow-lg transition">
                <img src="https://img.icons8.com/fluency/96/000000/resume.png" class="mx-auto mb-4"/>
                <h3 class="font-bold text-xl mb-2">AI-Powered Screening</h3>
                <p class="text-gray-600">Automatically parse and evaluate resumes to find top candidates instantly.</p>
            </div>
            <div class="p-8 border rounded-2xl shadow hover:shadow-lg transition">
                <img src="https://img.icons8.com/color/96/000000/artificial-intelligence.png" class="mx-auto mb-4"/>
                <h3 class="font-bold text-xl mb-2">Smart Matching</h3>
                <p class="text-gray-600">Match applicants to job criteria using intelligent NLP and skill extraction.</p>
            </div>
            <div class="p-8 border rounded-2xl shadow hover:shadow-lg transition">
                <img src="https://img.icons8.com/color/96/000000/calendar--v1.png" class="mx-auto mb-4"/>
                <h3 class="font-bold text-xl mb-2">Automated Scheduling</h3>
                <p class="text-gray-600">Set interview slots and let the system handle candidate communication.</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->

<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">How It Works</h2>
        <div class="grid md:grid-cols-3 gap-10 text-center">
            <div class="p-6 border-l-8 border-yellow-400 rounded-xl shadow hover:shadow-lg transition">
                <div class="text-4xl mb-4 text-yellow-400 font-bold">1</div>
                <h3 class="text-xl font-semibold mb-2">Create Job Post</h3>
                <p class="text-gray-600">Set job title, skills, experience, and age limits for your openings.</p>
            </div>
            <div class="p-6 border-l-8 border-red-400 rounded-xl shadow hover:shadow-lg transition">
                <div class="text-4xl mb-4 text-yellow-400 font-bold">2</div>
                <h3 class="text-xl font-semibold mb-2">Upload Resumes</h3>
                <p class="text-gray-600">Candidates apply with their resumes — our AI extracts skills and experience. AI parses, ranks, and filters candidates based on skills and experience.</p>
            </div>
            <div class="p-6 border-l-8 border-blue-400 rounded-xl shadow hover:shadow-lg transition">
                <div class="text-4xl mb-4 text-yellow-400 font-bold">3</div>
                <h3 class="text-xl font-semibold mb-2">Schedule Interview</h3>
                <p class="text-gray-600"> Saving hours of manual screening Set interview slots and let AI notify candidates automatically.</p>
            </div>
        </div>
    </div>
</section>


<!-- CTA Section -->
<section class="py-10 bg-indigo-900 text-white text-center">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <h2 class="text-4xl font-bold mb-6">Ready to Transform Your Hiring Process?</h2>
        <p class="text-lg mb-8 text-gray-200">Get started with AI RecruitX today and make recruitment smarter and faster.</p>
        {{-- <a href="{{ route('company.dashboard', auth()->id()) }}"
           class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold px-8 py-4 rounded-lg shadow-md transition">
            Get Started
        </a> --}}
        {{-- <a href="{{ auth()->check() ? route('company.dashboard', ['companyId' => auth()->id()]) : route('register') }}"
            class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold px-8 py-4 rounded-lg shadow-md transition">
            Get Started
        </a> --}}
        <a href="{{ auth()->check() ? route('company.dashboard', ['companyId' => auth()->user()->currentCompany()->id]) : route('register') }}"
   class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold px-8 py-4 rounded-lg shadow-md transition">
   Get Started
</a>

    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-10 mt-2">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 grid md:grid-cols-3 gap-8">
        <div>
            <h3 class="font-bold text-xl mb-4">AI RecruitX</h3>
            <p class="text-gray-400">Smart AI-powered recruitment platform that saves time and finds the right candidates efficiently.</p>
        </div>
        <div>
            <h3 class="font-bold text-xl mb-4">Quick Links</h3>
            <ul class="space-y-2">
                <li><a href="#" class="hover:text-yellow-400">Features</a></li>
                <li><a href="#" class="hover:text-yellow-400">Solutions</a></li>
                <li><a href="#" class="hover:text-yellow-400">Pricing</a></li>
                <li><a href="#" class="hover:text-yellow-400">Contact</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold text-xl mb-4">Contact</h3>
            <p class="text-gray-400">support@airecruitx.com</p>
            <p class="text-gray-400">+1 234 567 890</p>
        </div>
    </div>
    <div class="mt-10 text-center text-gray-500">© 2025 AI RecruitX. All rights reserved.</div>
</footer>

</body>
</html>
