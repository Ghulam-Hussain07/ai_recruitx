<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-RecruitX | Smart Hiring Powered by AI</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>


<body class="bg-gray-50 text-gray-900">
    <!-- Include your Navbar -->

<!-- NOTE: mobile menu logic can be your existing component; this header dispatches 'toggle-mobile-menu' if you want to catch it. -->
{{-- 6 --}}
<header class="bg-teal-900 shadow-md">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <!-- Logo -->
    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-900">AI RecruitX</a>

    <!-- Navbar -->
    <nav class="space-x-6 hidden md:flex items-center" x-data="{ openFeatures: false, openSolutions: false }">
      
      <!-- Features Dropdown -->
      <div class="relative" @mouseenter="openFeatures = true" @mouseleave="openFeatures = false">
        <button @click="openFeatures = !openFeatures" class="flex items-center space-x-1 hover:text-blue-600">
          <span>Features</span>
          <span x-text="openFeatures ? '▲' : '▼'"></span>
        </button>

        <div x-show="openFeatures" x-transition
             class="absolute left-0 mt-2 w-96 bg-white rounded-lg shadow-lg border border-gray-200 p-4 grid grid-cols-2 gap-4 z-50">
          
          <!-- Feature 1 -->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Application Tracking System</h4>
              <p class="text-sm text-gray-500">Streamline your hiring process with easy-to-use features.</p>
            </div>
          </div>
          </a>

          <!-- Feature 2 -->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Recruitment CRM</h4>
              <p class="text-sm text-gray-500">Manage candidate relationships efficiently with AI insights.</p>
            </div>
          </div></a>

          <!-- Feature 3 -->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2H5v2h4zm0-4v-2H5v2h4zm0-4V7H5v2h4zM19 7h-6v10h6V7z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Interview Analytics</h4>
              <p class="text-sm text-gray-500">Analyze interviews with smart metrics.</p>
            </div>
          </div></a>

          <!-- Feature 4 -->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Resume Parser</h4>
              <p class="text-sm text-gray-500">Extract candidate info automatically.</p>
            </div>
          </div></a>

          <!-- Feature 5 -->
          <div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Job Posting</h4>
              <p class="text-sm text-gray-500">Post jobs to multiple platforms at once.</p>
            </div>
          </div>

          <!-- Feature 6 -->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Support</h4>
              <p class="text-sm text-gray-500">24/7 team support.</p>
            </div>
          </div>
        </div>
      </div></a>
      

      <!-- Solutions Dropdown -->
      <div class="relative" @mouseenter="openSolutions = true" @mouseleave="openSolutions = false">
        <button @click="openSolutions = !openSolutions" class="flex items-center space-x-1 hover:text-blue-600">
          <span>Solutions</span>
          <span x-text="openSolutions ? '▲' : '▼'"></span>
        </button>

        <div x-show="openSolutions" x-transition
             class="absolute left-0 mt-2 w-96 bg-white rounded-lg shadow-lg border border-gray-200 p-4 grid grid-cols-2 gap-4 z-50">
          
          <!-- Solution 1 -->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2H5v2h4zm0-4v-2H5v2h4zm0-4V7H5v2h4zM19 7h-6v10h6V7z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Track & Manage Recruitment Tasks</h4>
              <p class="text-sm text-gray-500">Track and manage recruitment tasks with AI-RecruitX.</p>
            </div>
          </div></a>

          <!-- Solution 2 -->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Automated Scheduler</h4>
              <p class="text-sm text-gray-500">Automate interview scheduling — just add date & time.</p>
            </div>
          </div></a>

          <!-- Solution 3-->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M25 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Freelance Recruiters</h4>
              <p class="text-sm text-gray-500">Cost efficient to manage your freelance business.</p>
            </div>
          </div></a>
          <!-- Solution 4-->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M600 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">High Volume Recruiting</h4>
              <p class="text-sm text-gray-500">Improve your high volume of recruitment.</p>
            </div>
          </div></a>
          <!-- Solution 5-->
         <a href=""> <div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M600 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Industries use</h4>
              <p class="text-sm text-gray-500">AI Tech Businesses, Healthcare, Manufturing, Insurance, Finance.</p>
            </div>
          </div></a>

          <!-- Solution 6-->
          <a href=""><div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M600 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Small and Medium Size Businesses</h4>
              <p class="text-sm text-gray-500">Smart Hirig for Growing Companies.</p>
            </div>
          </div></a>

        </div>
      </div>

      <!-- Other Links -->
      <a href="{{ route('pricing') }}" class="hover:text-blue-600">Pricing</a>
      <a href="#" class="hover:text-blue-600">Contact</a>

      <!-- Authenticated User -->
      @auth
      <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
          <img src="{{ asset('avatar.png') }}" alt="Avatar" class="w-8 h-8 rounded-full border border-gray-300 object-cover">
          <span class="font-medium text-gray-700">{{ auth()->user()->name }}</span>
        </button>
        <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg p-2 z-50">
          <a href="{{ route('profile') }}" class="block px-3 py-2 hover:bg-gray-100 rounded-md">Profile</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-full text-left px-3 py-2 hover:bg-gray-100 rounded-md">Logout</button>
          </form>
        </div>
      </div>
      @endauth

      <!-- Guest -->
      @guest
      <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Sign In</a>
      @endguest

    </nav>

    <!-- Mobile Menu Icon -->
    <div class="md:hidden">
      <button class="focus:outline-none">
        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>

  </div>
</header>
{{-- 7 --}}
{{-- <header class="bg-white shadow-md">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <!-- Logo -->
    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">AI RecruitX</a>

    <!-- Navbar -->
    <nav class="space-x-6 hidden md:flex items-center" x-data="{ openFeatures: false, openSolutions: false }">
      
      <!-- Features Dropdown -->
      <div class="relative" @mouseenter="openFeatures = true" @mouseleave="openFeatures = false">
        <button @click="openFeatures = !openFeatures" class="flex items-center space-x-1 hover:text-blue-600">
          <span>Features</span>
          <span x-text="openFeatures ? '▲' : '▼'"></span>
        </button>

        <div x-show="openFeatures" x-transition
             class="absolute left-0 mt-2 w-96 bg-white rounded-lg shadow-lg border border-gray-200 p-4 grid grid-cols-2 gap-4 z-50">

          <!-- Feature Cards -->
          <div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Application Tracking System</h4>
              <p class="text-sm text-gray-500">Streamline your hiring process with easy-to-use features.</p>
            </div>
          </div>

          <div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Recruitment CRM</h4>
              <p class="text-sm text-gray-500">Manage candidate relationships efficiently with AI insights.</p>
            </div>
          </div>

          <div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2H5v2h4zm0-4v-2H5v2h4zm0-4V7H5v2h4zM19 7h-6v10h6V7z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Interview Analytics</h4>
              <p class="text-sm text-gray-500">Analyze interviews with smart metrics.</p>
            </div>
          </div>

          <div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Resume Parser</h4>
              <p class="text-sm text-gray-500">Extract candidate info automatically.</p>
            </div>
          </div>

          <!-- Additional Links Section -->
          <div>
            <h4 class="font-semibold text-gray-700 mb-1">Support</h4>
            <ul class="space-y-1">
              <li><a href="#" class="hover:text-blue-600">24/7 Support & Assistance</a></li>
            </ul>
          </div>

          <div>
            <h4 class="font-semibold text-gray-900 mb-1">Job Posting</h4>
            <p class="text-sm text-gray-500">Post jobs to multiple platforms at once.</p>
          </div>

        </div>
      </div>

      <!-- Solutions Dropdown -->
      <div class="relative" @mouseenter="openSolutions = true" @mouseleave="openSolutions = false">
        <button @click="openSolutions = !openSolutions" class="flex items-center space-x-1 hover:text-blue-600">
          <span>Solutions</span>
          <span x-text="openSolutions ? '▲' : '▼'"></span>
        </button>

        <div x-show="openSolutions" x-transition
             class="absolute left-0 mt-2 w-96 bg-white rounded-lg shadow-lg border border-gray-200 p-4 grid grid-cols-2 gap-4 z-50">

          <!-- Solution Cards -->
          <div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2H5v2h4zm0-4v-2H5v2h4zm0-4V7H5v2h4zM19 7h-6v10h6V7z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Track & Manage Recruitment Tasks</h4>
              <p class="text-sm text-gray-500">Track and manage recruitment tasks with AI-RecruitX.</p>
            </div>
          </div>

          <div class="flex items-start space-x-3 hover:bg-gray-50 p-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h4 class="font-semibold text-gray-900">Automated Scheduler</h4>
              <p class="text-sm text-gray-500">Automate interview scheduling — just add date & time.</p>
            </div>
          </div>

          <!-- Additional Sections -->
          <div>
            <h4 class="font-semibold text-gray-700 mb-1">Recruitment Partners</h4>
            <ul class="space-y-1">
              <li><a href="#" class="hover:text-blue-600">Recruitment Agencies</a></li>
              <li><a href="#" class="hover:text-blue-600">Staffing Agencies</a></li>
              <li><a href="#" class="hover:text-blue-600">Freelance Recruiters</a></li>
            </ul>
            <p class="text-sm text-gray-500 mt-1">Cost efficient to manage your freelance business</p>
          </div>

          <div>
            <h4 class="font-semibold text-gray-700 mb-1">For Companies</h4>
            <ul class="space-y-1">
              <li><a href="#" class="hover:text-blue-600">Small & Medium Sized</a></li>
              <li><a href="#" class="hover:text-blue-600">Startup & Growing Companies</a></li>
              <li><a href="#" class="hover:text-blue-600">High Volume Recruiting</a></li>
              <li><a href="#" class="hover:text-blue-600">Centralized Candidate Management</a></li>
            </ul>
            <p class="text-sm text-gray-500 mt-1">Improve your high volume of recruitment</p>
          </div>

        </div>
      </div>

      <!-- Other Links -->
      <a href="{{ route('pricing') }}" class="hover:text-blue-600">Pricing</a>
      <a href="#" class="hover:text-blue-600">Contact</a>

      <!-- Authenticated User -->
      @auth
      <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
          <img src="{{ asset('avatar.png') }}" alt="Avatar" class="w-8 h-8 rounded-full border border-gray-300 object-cover">
          <span class="font-medium text-gray-700">{{ auth()->user()->name }}</span>
        </button>
        <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg p-2 z-50">
          <a href="{{ route('profile') }}" class="block px-3 py-2 hover:bg-gray-100 rounded-md">Profile</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-full text-left px-3 py-2 hover:bg-gray-100 rounded-md">Logout</button>
          </form>
        </div>
      </div>
      @endauth

      <!-- Guest -->
      @guest
      <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Sign In</a>
      @endguest

    </nav>

    <!-- Mobile Menu Icon -->
    <div class="md:hidden">
      <button class="focus:outline-none">
        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>

  </div>
</header> --}}


    <!-- Hero Section -->
    <section class="bg-indigo-700 text-white pt-28 pb-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid md:grid-cols-2 items-center gap-12">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                    Hire Smarter, Faster, and Fairer with <span class="text-yellow-300">AI-RecruitX</span>
                </h1>
                <p class="text-lg mb-8 text-indigo-100">
                    Transform your recruitment process using AI-powered resume parsing, automated candidate matching,
                    and smart scheduling — all in one platform.
                </p>
                <div class="flex space-x-4">
                    <a href="{{ route('company.dashboard', auth()->id()) }}"
                       class="bg-yellow-400 hover:bg-yellow-300 text-indigo-900 font-semibold px-6 py-3 rounded-lg shadow-md transition">
                        Get Started
                    </a>
                    <a href="{{ route('pricing') }}"
                       class="border border-yellow-400 text-yellow-300 px-6 py-3 rounded-lg hover:bg-yellow-400 hover:text-indigo-900 transition">
                        View Pricing
                    </a>
                </div>
            </div>
            <div class="hidden md:block">
                <img src="https://cdn.dribbble.com/userupload/11766773/file/original-9d388a0867a98f96a89e969da537e7a9.png?resize=1200x900"
                     alt="AI RecruitX Illustration"
                     class="rounded-xl shadow-lg">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-indigo-700 mb-12">Why Choose AI-RecruitX?</h2>
            <div class="grid md:grid-cols-3 gap-10">
                <div class="p-8 border rounded-2xl shadow hover:shadow-lg transition">
                    <div class="text-indigo-700 text-5xl mb-4">🤖</div>
                    <h3 class="font-bold text-xl mb-2">AI-Powered Screening</h3>
                    <p class="text-gray-600">Automatically parse and evaluate resumes to find top candidates instantly.</p>
                </div>
                <div class="p-8 border rounded-2xl shadow hover:shadow-lg transition">
                    <div class="text-indigo-700 text-5xl mb-4">📊</div>
                    <h3 class="font-bold text-xl mb-2">Smart Matching</h3>
                    <p class="text-gray-600">Match applicants to job criteria using intelligent NLP and skill extraction.</p>
                </div>
                <div class="p-8 border rounded-2xl shadow hover:shadow-lg transition">
                    <div class="text-indigo-700 text-5xl mb-4">📅</div>
                    <h3 class="font-bold text-xl mb-2">Automated Scheduling</h3>
                    <p class="text-gray-600">Set interview slots and let the system handle candidate communication.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 bg-indigo-50">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-indigo-700 mb-12">How It Works</h2>
            <div class="grid md:grid-cols-3 gap-10 text-center">
                <div class="p-6">
                    <div class="text-4xl mb-4 text-indigo-700 font-bold">1</div>
                    <h3 class="text-xl font-semibold mb-2">Create Job Post</h3>
                    <p class="text-gray-600">Set job title, skills, experience, and age limits for your openings.</p>
                </div>
                <div class="p-6">
                    <div class="text-4xl mb-4 text-indigo-700 font-bold">2</div>
                    <h3 class="text-xl font-semibold mb-2">Upload Resumes</h3>
                    <p class="text-gray-600">Candidates apply with their resumes — our AI extracts skills and experience.</p>
                </div>
                <div class="p-6">
                    <div class="text-4xl mb-4 text-indigo-700 font-bold">3</div>
                    <h3 class="text-xl font-semibold mb-2">Get Smart Insights</h3>
                    <p class="text-gray-600">AI-RecruitX ranks and filters applicants, saving hours of manual screening.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-indigo-700 text-white py-20">
        <div class="max-w-6xl mx-auto text-center px-6">
            <h2 class="text-4xl font-bold mb-6">Ready to Simplify Hiring?</h2>
            <p class="text-lg mb-8 text-indigo-100">
                Join AI-RecruitX today and streamline your recruitment with automation and AI intelligence.
            </p>
            <a href="{{ route('company.dashboard', ['companyId' => auth()->user()->currentCompany()->id]) }}"
               class="bg-yellow-400 text-indigo-900 px-8 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition">
                Get Started Now
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-10">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <p>© {{ date('Y') }} AI-RecruitX. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-white">Privacy</a>
                <a href="#" class="hover:text-white">Terms</a>
                <a href="#" class="hover:text-white">Contact</a>
            </div>
        </div>
    </footer>
<script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
