<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scheduler Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 to-gray-200 text-black min-h-screen">

    <!-- Navigation Bar -->
    <nav class="bg-indigo-700 text-white shadow-sm fixed w-full top-0 z-10" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <!-- Logo -->
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-white-600">Ai-RecruitX</span>
                </div>
    
                <!-- Navigation Links -->
                <div class="hidden sm:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-white-700 hover:text-gray-200">Home</a>
                    <a href="#" class="text-white-700 hover:text-gray-200 transition-colors">Scheduler</a>
                    <a href="{{ route('pricing') }}" class="text-white-700 hover:text-gray-200 transition-colors">Pricing</a>
                    <a href="dashboard.html" class="text-white-700 hover:text-gray-200transition-colors">Dashboard</a>
    
                    <!-- Avatar Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                            <img src="avatar.png" alt="Avatar" class="w-8 h-8 rounded-full object-cover border-2 border-blue-500">
                            <span class="text-white-700 font-medium hidden lg:inline">Admin</span>
                        </button>
    
                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 z-20">
                            <a href="{{ route('profile') }}"  class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-2xl mx-auto mt-20 bg-white shadow-md p-6 rounded-lg">
        <h1 class="text-2xl font-bold text-blue-600 mb-4">Interview Scheduler</h1>

        <div class="space-y-4">
            <!-- Excel or Google Sheets Upload -->
            <div>
                <label for="file" class="block text-sm text-gray-600">Upload Excel or Google Sheets URL</label>
                <input type="file" name="file" id="file" accept=".xlsx, .xls" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <!-- Google Sheets URL -->
            <div>
                <label for="google_sheet_url" class="block text-sm text-gray-600">Google Sheets URL (optional)</label>
                <input type="text" name="google_sheet_url" id="google_sheet_url" placeholder="Google Sheets URL" class="w-full sm:w-auto px-4 py-2 border rounded-lg mt-4">
            </div>

            <!-- Interview Date -->
            <div>
                <label for="interview_date" class="block text-sm text-gray-600">Interview Date</label>
                <input type="date" name="interview_date" id="interview_date" class="w-full px-4 py-2 border rounded-lg mt-4">
            </div>

            <!-- Interviews Per Day -->
            <div>
                <label for="interviews_per_day" class="block text-sm text-gray-600">Interviews Per Day</label>
                <input type="number" name="interviews_per_day" id="interviews_per_day" class="w-full px-4 py-2 border rounded-lg mt-4" value="10">
            </div>

            <!-- Exclude Weekends -->
            <div>
                <label for="exclude_weekends" class="block text-sm text-gray-600">Exclude Weekends</label>
                <select name="exclude_weekends" id="exclude_weekends" class="w-full px-4 py-2 border rounded-lg mt-4">
                    <option value="none">None</option>
                    <option value="sunday">Exclude Sunday</option>
                    <option value="both">Exclude Saturday & Sunday</option>
                </select>
            </div>

            <!-- Submit Button -->
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 mt-4">
                Schedule Interviews
            </button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-4 mt-8">
        <div class="max-w-7xl mx-auto text-center">
            <p>&copy; 2025 Ai-RecruitX. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</body>
</html>
