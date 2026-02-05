<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $job->title }} – Apply Now</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-4xl mx-auto mt-10 p-6 bg-white shadow-lg rounded-xl">

        {{-- Notifications --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Job Header --}}
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $job->title }}</h1>
        <p class="text-gray-600 mb-4">{{ $job->description }}</p>

        {{-- Job Info (4 boxes) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            {{-- Box 1: Required Skills --}}
            <div class="p-4 border rounded-lg">
                <p class="text-gray-500 text-sm">Required Skills</p>
                <p class="font-semibold text-gray-800">
                    {{ $job->required_skills ?? 'Not specified' }}
                </p>
            </div>

            {{-- Box 2: Minimum Experience --}}
            <div class="p-4 border rounded-lg">
                <p class="text-gray-500 text-sm">Minimum Experience</p>
                <p class="font-semibold text-gray-800">
                    {{ $job->min_experience ?? 'Not specified' }} years
                </p>
            </div>

            {{-- Box 3: Education --}}
            <div class="p-4 border rounded-lg">
                <p class="text-gray-500 text-sm">Education Required</p>
                <p class="font-semibold text-gray-800">
                    {{ $job->education_level ?? 'Any' }}
                </p>
                <p class="text-gray-600">
                    Field: {{ $job->education_field ?? 'Any' }}
                </p>
            </div>

            {{--  Box 4: Last Date  --}}
            <div class="p-4 border rounded-lg">
                <p class="text-gray-500 text-sm">Last Date to Apply</p>

                @if ($job->last_date)
                    @php
                        $deadline = \Carbon\Carbon::parse($job->last_date)->endOfDay();
                        $isPast = \Carbon\Carbon::now()->isAfter($deadline);
                    @endphp

                    <p class="font-semibold {{ $isPast ? 'text-red-600' : 'text-emerald-600' }}">
                        {{ \Carbon\Carbon::parse($job->last_date)->format('d M Y') }}
                        @if($isPast)
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded ml-2">
                                Closed
                            </span>
                        @else
                            <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded ml-2">
                                Open
                            </span>
                        @endif
                    </p>
                @else
                    <p class="font-semibold text-gray-500">
                        Not set
                    </p>
                @endif
            </div>
        </div>

        {{-- Deadline Check --}}
        @if($job->last_date && \Carbon\Carbon::now()->isAfter(\Carbon\Carbon::parse($job->last_date)->endOfDay()))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                The application deadline 
                <strong>{{ \Carbon\Carbon::parse($job->last_date)->format('d M Y') }}</strong> 
                has passed.
            </div>
        @else

        {{-- Application Form --}}
        <h2 class="text-2xl font-semibold mt-8 mb-4">Apply for this Job</h2>

        <form action="{{ route('jobs.apply', $job->id) }}" 
              method="POST" enctype="multipart/form-data" 
              class="space-y-5">
            @csrf

            <div>
                <label class="block font-medium mb-1">Full Name</label>
                <input type="text" name="name" required
                       class="w-full border p-3 rounded-lg focus:ring focus:ring-blue-300">
            </div>

            <div>
                <label class="block font-medium mb-1">Email Address</label>
                <input type="email" name="email" required
                       class="w-full border p-3 rounded-lg focus:ring focus:ring-blue-300">
            </div>

            <div>
                <label class="block font-medium mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" required
                       class="w-full border p-3 rounded-lg focus:ring focus:ring-blue-300">
            </div>

            <div>
                <label class="block font-medium mb-1">Upload Resume (PDF or DOCX)</label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx" required
                       class="w-full border p-3 rounded-lg bg-gray-50">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg text-lg font-semibold 
                       hover:bg-blue-700 transition">
                Submit Application
            </button>
        </form>

        @endif

    </div>

</body>
</html>
