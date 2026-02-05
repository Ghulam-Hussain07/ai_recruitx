<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-100 to-gray-200 text-black min-h-screen">
    <div class="max-w-2xl mx-auto mt-16 bg-white shadow-md p-6 rounded-lg">
        <!-- Back Arrow Button -->
        <a href={{ route('home') }} class="text-blue-600 hover:text-blue-800 flex items-center mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Go Back to Home
        </a>

        <h1 class="text-2xl font-bold text-blue-600 mb-4">Your Profile</h1>

        @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-600">Name</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm text-gray-600">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Confirm New Password</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full px-4 py-2 border rounded-lg">
                </div>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Save Changes
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="text-red-600 hover:text-red-800 flex items-center">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </button>
        </form>
    </div>
</body>
</html>