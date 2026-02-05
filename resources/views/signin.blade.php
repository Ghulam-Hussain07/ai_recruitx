<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - AiRecruitx</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-100 to-gray-200 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Login to Ai-recruitx</h2>
    
    @if($errors->any())
      <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
        Invalid credentials. Please try again.
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="you@example.com" required>
      </div>

      <div class="mb-6">
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
        <input type="password" id="password" name="password" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="********" required>
      </div>

      <div class="mb-6 flex items-center">
        <input type="checkbox" id="remember" name="remember" class="mr-2">
        <label for="remember" class="text-sm text-gray-700">Remember me</label>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors">
        Login
      </button>
    </form>

    <p class="text-sm text-center text-gray-500 mt-6">
      Don't have an account? 
      <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Sign up</a>
    </p>
    
    <p class="text-sm text-center text-gray-500 mt-2">
      {{-- <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline">Forgot password?</a> --}}
    </p>
  </div>
</body>
</html>
