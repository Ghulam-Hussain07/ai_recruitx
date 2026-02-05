
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $company->name }} Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<style>
.blink-dot {
    width: 10px;
    height: 10px;
    background-color: #ff0000;
    border-radius: 50%;
    animation: blinkDot 1s infinite ease-in-out;
}

@keyframes blinkDot {
    0%, 100% { opacity: 0.2; }
    50% { opacity: 1; }
}
</style>

<body class="bg-gray-100 font-sans ">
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
                {{-- <a href="{{ route('schedular') }}" class="text-white hover:text-gray-200">Scheduler</a> --}}
                <a href="{{ route('pricing') }}" class="text-white hover:text-gray-200 transition-colors">Pricing</a>
                <a href="{{ route('company.dashboard', ['companyId' => auth()->user()->currentCompany()->id]) }}" class="text-white hover:text-gray-200 transition-colors">Dashboard</a>

                <!-- Avatar Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                        <img src="{{ asset('avatar.png') }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover border-2 border-blue-500">
                        
                        {{-- User Name + Role + Active Status --}}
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
            </div>
        </div>
    </div>
</nav>

<div class="flex min-h-screen mt-16">

    <!-- Sidebar --> 
    <aside class="w-64 bg-white shadow-md p-4 ">
        <h2 class="text-xl font-bold mb-6">{{ $company->name }}</h2>
        <nav class="space-y-3">
            <a href="{{ route('company.dashboard', $company->id) }}" class="block p-2 rounded hover:bg-gray-100">Dashboard</a>
            <a href="{{ route('company.showCreateJob', $company->id) }}" class="block p-2 rounded hover:bg-gray-100">Create New Jobs</a>
            <a href="{{ route('company.showAddMember', $company->id) }}" class="block p-2 rounded hover:bg-gray-100">Members</a>
            {{-- <a href="#" class="block p-2 rounded hover:bg-gray-100">Hiring Pipeline</a> --}}
            <a href="#" class="block p-2 rounded hover:bg-gray-100">Interviews</a>
            <a href="#" class="block p-2 rounded hover:bg-gray-100">Reports</a>
 
             <h3 class="mt-4 text-sm font-bold text-gray-500">Members</h3>
            <ul class="mt-2 space-y-1">
        @foreach($company->users as $user)
        <li class="flex items-center justify-between px-2 py-1 rounded bg-gray-50 text-md ">
            <span>{{ $user->name }} ({{ $user->pivot->role }})</span>
        </li>
        @endforeach 
    </ul> 


        </nav>
        
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">

        <!-- Flash messages -->
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Top Stats -->

        <div class="grid md:grid-cols-4 gap-4  text-center border-rounded">
            <div class="p-6 border-l-8 border-orange-400 bg-white rounded-xl shadow hover:shadow-lg transition">
                <div class="text-3xl mb-4 text-yellow-400 font-bold">Jobs Posted</div>
                {{-- <h3 class="text-xl font-semibold mb-2">Create Job Post</h3> --}}
                <p class="text-3xl mb-4 text-gray-500 font-bold">{{ $jobs->count() }}</p>
            </div>
            <div class="p-6 border-l-8 border-teal-400 bg-white  rounded-xl shadow hover:shadow-lg transition">
                <div class="text-3xl mb-4 text-yellow-400 font-bold">Pending Work</div>
                {{-- <h3 class="text-xl font-semibold mb-2">Create Job Post</h3> --}}
                <p class="text-3xl mb-4 text-gray-500 font-bold">{{ $pendingWork }}</p>
            </div>
             <div class="p-6 border-l-8 border-blue-400 bg-white  rounded-xl shadow hover:shadow-lg transition">
                <div class="text-3xl mb-4 text-yellow-400 font-bold">Interview today</div>
                {{-- <h3 class="text-xl font-semibold mb-2">Create Job Post</h3> --}}
                <p class="text-3xl mb-4 text-gray-500 font-bold">{{ $scheduledInterviews }}</p>
            </div>
             <div class="p-6 border-l-8 border-green-400 bg-white rounded-xl shadow hover:shadow-lg transition">
                <div class="text-3xl mb-4 text-yellow-400 font-bold">Selected Users</div>
                {{-- <h3 class="text-xl font-semibold mb-2">Create Job Post</h3> --}}
                <p class="text-3xl mb-4 text-gray-500 font-bold">{{ $selectedUsers }}</p>
            </div>
            
        </div>

        <!-- Jobs Section -->
<div class="bg-white p-4 rounded shadow mt-6">
 

    <h2 class="text-xl font-bold mb-4">Jobs Post</h2>

    @if($jobs->count() == 0)
        <p class="text-gray-500">No jobs posted yet.</p>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ">
        @foreach($jobs as $job)
        <div class="border p-4 rounded-lg shadow-sm bg-gray-50">

            <!-- Blink Dot When Expired & Interview Starts Today -->

            @if(
                $job->last_date < now()->toDateString() &&
                $job->interview_start_date == now()->toDateString()
                )
            <div class="blink-dot mb-2"></div>
            @endif

            
            <!-- Job Title -->
            <h3 class="text-lg font-bold text-indigo-700">{{ $job->title }}</h3>

            <!-- Posted By -->
            <p class="text-sm text-gray-600 mt-1">
                Posted By: 
                <strong>{{ $job->postedByUser->name ?? 'Unknown' }}</strong>
            </p>

            <!-- Job Details -->
            <div class="mt-3 text-sm text-gray-700 space-y-1">
                <p><strong>Required Skills:</strong> 
                    {{ is_array($job->required_skills) ? implode(', ', $job->required_skills) : $job->required_skills }}
                </p>
                <p><strong>Experience:</strong> {{ $job->min_experience }} Years</p>
                <p><strong>Education:</strong> {{ $job->education_level }} - {{ $job->education_field }}</p>
                <p><strong>Last Date:</strong> {{ $job->last_date }}</p>
                <p><strong>Interview Start:</strong> {{ $job->interview_start_date ?? 'Not Set' }}</p>
            </div>

            <!-- Job Link -->
            <div class="mt-3">
                <p class="text-sm text-gray-600">Public Apply Link:</p>
                
                <div class="flex items-center mt-1">
                    <input 
                        type="text" 
                        value="{{ url('/jobs/' . $job->id) }}" 
                        class="w-full text-xs border rounded p-1 bg-white"
                        readonly
                        id="jobLink{{ $job->id }}"
                    >
                    <button 
                        onclick="navigator.clipboard.writeText(document.getElementById('jobLink{{ $job->id }}').value)"
                        class="ml-2 px-2 py-1 bg-indigo-600 text-white text-xs rounded hover:bg-indigo-700"
                    >
                        Copy
                    </button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-between items-center mt-4">

                <!-- View Applicants -->
                <a href="{{ route('company.jobs.applications', [$company->id, $job->id]) }}"
                    class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                    View Applicants
                </a>
          
                <button onclick="shareJob({{ $job->id }})"
                class="px-3 py-1 bg-indigo-600 text-white rounded">
                Share
                </button>

                <div id="jobContent{{ $job->id }}" class="hidden">
Title: {{ $job->title }}
@php  
    $skills = is_array($job->required_skills) 
        ? $job->required_skills 
        : explode(',', $job->required_skills);  
@endphp
Skills: {{ is_array($job->required_skills) ? implode(', ', $job->required_skills) : $job->required_skills }}

{{-- Skills: {{ implode(', ', $skills) }} --}}
Experience: {{ $job->min_experience }} Years
Education: {{ $job->education_level }} - {{ $job->education_field }}
Last Date: {{ $job->last_date }}
Apply Here: {{ url('/jobs/'.$job->id) }}
</div>


                <!-- Delete Job -->
                <form action="{{ route('company.deleteJob', [$company->id, $job->id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                        Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>


    </main>
<div class="hidden lg:block w-72 bg-white shadow-md p-4">
    <h2 class="text-lg font-bold mb-4">Top Applicants</h2>

    @foreach($jobs->take(3) as $job)
        <div class="mb-5 p-3 border rounded bg-gray-50">

            <!-- Job Title -->
            <p class="font-bold text-indigo-700">{{ $job->title }}</p>

            <!-- View Applicants Button -->
            <a href="{{ route('company.jobs.applications', [$company->id, $job->id]) }}"
               class="text-xs text-blue-600 underline">
               View Applicants
            </a>

            <hr class="my-2">

            <!-- Top 3 Applicants -->
            @forelse($jobApplicantData[$job->id] as $applicant)
                <div class="mb-2 p-2 border rounded bg-white">
                    <p class="font-semibold">{{ $applicant->name }}</p>
                    <p class="text-sm text-gray-600">{{ $applicant->email }}</p>
                    <p class="text-xs font-bold text-green-600">
                        Score: {{ $applicant->matching_score }}%
                    </p>
                </div>
            @empty
                <p class="text-gray-500 text-sm">No applicants yet.</p>
            @endforelse

        </div>
    @endforeach
</div>


</div>

</body>
<script>
function shareJob(id) {
    let content = document.getElementById("jobContent"+id).innerText;
    navigator.clipboard.writeText(content)
    .then(() => alert("Copied Successfully!"));
}
</script>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>   
<script src="{{ asset('js/script.js') }}"></script>
</html>

