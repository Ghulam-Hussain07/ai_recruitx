<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>AI RecruitX - Recruitment System</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"/>
    <style>
        .suggestions { @apply absolute bg-white border border-gray-300 rounded-md shadow-md z-10 max-h-40 overflow-y-auto; }
        .suggestion-item { @apply px-4 py-2 cursor-pointer hover:bg-blue-100; }
        .dragover { @apply border-blue-400 bg-blue-50; }
        /* Drag & Drop Styles */
.dragover {
    border-color: #3b82f6 !important;
    background-color: #eff6ff !important;
}

/* File Display Styles */
.file-item {
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem;
    background-color: #f9fafb;
    border-radius: 0.5rem;
    margin-bottom: 0.5rem;
}

.file-item:hover {
    background-color: #f3f4f6;
}

.remove-file {
    font-size: 1.25rem;
    line-height: 1;
    cursor: pointer;
    padding: 0 0.5rem;
}

/* Skills Input Styles */
.skill-input-container {
    position: relative;
    margin-bottom: 0.5rem;
}

.suggestions {
    display: none;
    position: absolute;
    width: 100%;
    max-height: 10rem;
    overflow-y: auto;
    z-index: 10;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 0.375rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.suggestion-item {
    padding: 0.5rem 1rem;
    cursor: pointer;
}

.suggestion-item:hover {
    background-color: #eff6ff;
}

.remove-skill {
    font-size: 1.25rem;
    line-height: 1;
    cursor: pointer;
    padding: 0 0.5rem;
}
/* Ensure education fields are properly aligned */
#educationField {
    margin-top: 0.5rem;
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.375rem;
}

/* Make sure the form has proper spacing */
form > div {
    margin-bottom: 1.5rem;
}

/* Style for validation messages */
.error-message {
    color: #ef4444;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}
.border-red-500 {
    border-color: #ef4444 !important;
    animation: shake 0.5s ease-in-out;
}

    </style>
   
</head>


<body class="bg-gradient-to-br from-blue-100 to-gray-200 text-black min-h-screen">
        <!-- Navigation -->
    <!-- Navigation -->
<nav class="bg-indigo-700 text-white shadow-sm fixed w-full top-0 z-10" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            <!-- Logo -->
            <div class="flex items-center">
                <span class="text-2xl font-bold text-white">Ai-RecruitX</span>
            </div>

            <!-- Navigation Links -->
            <div class="hidden sm:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-white hover:text-gray-200">Home</a>
                <a href="{{ route('schedular') }}" class="text-white hover:text-gray-200">Scheduler</a>
                <a href="{{ route('pricing') }}" class="text-white hover:text-gray-200 transition-colors">Pricing</a>

                {{-- Dashboard Link Logic --}}
                @auth
                    @php
                        $company = auth()->user()->companies()->first();
                    @endphp

                    @if($company)
                        <a href="{{ route('company.dashboard', ['companyId' => $company->id]) }}" class="text-white hover:text-gray-200 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('company.create') }}" class="text-white hover:text-gray-200 transition-colors">Create Company</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-white hover:text-gray-200 transition-colors">Login</a>
                @endauth

                {{-- Avatar & User Dropdown --}}
                @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                        <img src="{{ asset('avatar.png') }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover border-2 border-blue-500">
                        
                        <div class="flex items-center space-x-2">
                            <span class="font-medium hidden lg:inline">
                                {{ auth()->user()->name }} 
                                ({{ auth()->user()->companies()->first()->pivot->role ?? 'N/A' }})
                            </span>
                            
                            {{-- Online/Offline indicator --}}
                            @if(session()->has('is_online') && session('is_online'))
                                <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                            @else
                                <span class="w-3 h-3 bg-gray-400 rounded-full"></span>
                            @endif
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 z-20">
                        <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                       
                        {{-- <a href="{{ route('logout') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Logout</a> --}}
                        @auth
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                        </form>
                    @endauth

                        
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </div>
</nav>


    <form method="POST" action="{{ route('resume.upload') }}" 
    enctype="multipart/form-data" 
    id="recruitmentForm" 
    class="max-w-3xl mx-auto p-6 pt-24 space-y-6"
    novalidate> <!-- Add novalidate attribute -->
        @csrf

        <!-- Status Messages -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- File Upload Section -->
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <div id="dragDropBox" class="rounded-lg py-12 text-center cursor-pointer border-2 border-dashed border-gray-300 transition">
                <div class="space-y-3">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-gray-600 font-medium">Drag and drop resumes or <span class="text-blue-600">browse files</span></p>
                    <p class="text-sm text-gray-500">Supports PDF and DOCX files (Max 1MB each)</p>
                </div>
                <input type="file" id="resumeUpload" name="resumes[]"class="hidden" accept=".pdf,.docx" multiple data-required="true"> <!-- Remove 'required' attribute -->
            </div>
            <div id="fileDisplay" class="mt-4 space-y-2"></div>
        </div>

        <!-- Job Title -->
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <label class="block text-sm font-medium text-gray-700 mb-2">Job Title</label>
            <input type="text" name="job_title" value="{{ old('job_title') }}" 
                   class="w-full p-3 border rounded-lg" placeholder="Enter job title" required />
        </div>

        <!-- Skills Section -->
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-medium text-gray-700">Required Skills</h3>
                <button type="button" id="addSkill" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    + Add Skill
                </button>
            </div>
            <div id="skillsContainer" class="space-y-4 relative">
                <div class="relative flex items-center gap-2">
                    <input type="text" name="skills[]" value="{{ old('skills.0') }}" 
                           class="skill-input w-full p-3 border rounded-lg" placeholder="Enter a skill" required />
                    <ul class="suggestions hidden absolute top-full left-0 w-full"></ul>
                </div>
            </div>
            <input type="hidden" name="skills" id="skillsInput">
        </div>

        <!-- Experience -->
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <label class="block text-sm font-medium text-gray-700 mb-2">Experience (Years)</label>
            <select name="experience" class="w-full p-3 border rounded-lg" required>
                <option value="" disabled {{ !old('experience') ? 'selected' : '' }}>Select experience</option>
                @for($i = 0; $i <= 10; $i++)
                    <option value="{{ $i }}" {{ old('experience') == $i ? 'selected' : '' }}>
                        {{ $i == 10 ? '10+ years' : ($i == 0 ? 'Fresher / None' : "$i year".($i > 1 ? 's' : '')) }}
                    </option> 
                @endfor
            </select>
        </div>

        <!-- Education -->
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <label class="block text-sm font-medium text-gray-700 mb-2">Education Requirement</label>
            <select id="educationLevel" name="education_level" class="w-full p-3 border rounded-lg">
                <option value="high-school">High School</option>
                <option value="bachelors">Bachelor's Degree</option>
                <option value="masters">Master's Degree</option>
                <option value="phd">PhD</option>
            </select>
        
            <div id="educationFieldContainer" class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Field of Study</label>
                <select id="educationField" name="education_field" class="w-full p-3 border rounded-lg mb-2" disabled>
                    <option value="">Select Field</option>
                </select>
            </div>

        <button type="submit" class="w-full bg-blue-600 text-white  py-3 px-6 rounded-lg font-medium hover:bg-blue-700">
            Start Recruitment Process
        </button>
    </form>
      <!-- Interview Scheduling -->
    <div class="bg-white p-6 rounded-lg shadow-sm" x-data="{ showScheduler: false }">
      <div class="flex items-center justify-between mb-4 ">
        <h3 class="text-sm font-medium text-gray-700">Interview Scheduling (Optional)</h3>
        <label class="flex items-center cursor-pointer">
          <div class="relative">
            <input type="checkbox" x-model="showScheduler" class="sr-only" />
            <div class="w-10 h-5 bg-gray-300 rounded-full shadow-inner transition duration-300 ease-in-out"></div>
            <div class="dot absolute left-0 top-0 bg-white w-5 h-5 rounded-full shadow transform transition-transform duration-300 ease-in-out" :class="{ 'translate-x-full bg-blue-600': showScheduler }"></div>
          </div>
          <span class="ml-3 text-sm text-gray-700 font-medium">Enable</span>
        </label>
      </div>
      <div x-show="showScheduler" x-transition>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm text-gray-600 mb-2">Interview Date</label>
            <input type="date" class="w-full p-3 border rounded-lg" />
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-2">Interviews Per Day</label>
            <input type="number" min="1" value="5" class="w-full p-3 border rounded-lg" />
          </div>
        </div>
        <div class="mt-4">
          <label class="block text-sm text-gray-600 mb-2">Exclude Weekends</label>
          <select class="w-full px-4 py-2 border rounded-lg">
            <option value="none">None</option>
            <option value="sunday">Exclude Sunday</option>
            <option value="both">Exclude Saturday & Sunday</option>
          </select>
        </div>
        <div class="mt-4">
          <label class="block text-sm text-gray-600 mb-2">Time Slot</label>
          <input type="text" class="w-full p-3 border rounded-lg" placeholder="e.g., 10:00 AM - 11:00 AM" />
        </div>
      </div>
    </div>

    
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>   
    <script src="{{ asset('js/script.js') }}"></script>
     
</body>
</html>