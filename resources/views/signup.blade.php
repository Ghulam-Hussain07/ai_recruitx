<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>register Ai-recruitx</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-blue-100 to-gray-200 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Create an Account</h2>
    
    <!-- Error Messages -->
    @if($errors->any())
      <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
        @foreach($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    @if(session('success'))
      <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
      </div>
    @endif
      {{-- old form without ivinitation and autofill email of invited --}}
    {{-- <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Your Name" required>
      </div>

      <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="you@example.com" required>
      </div>

      <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
        <input type="password" id="password" name="password" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="********" required>
      </div>
      
      <div class="mb-6">
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="********" required>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors">
        Sign Up
      </button>
    </form> --}}
    <form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Your Name" required>
    </div>

    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $email ?? '') }}" 
               class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" 
               placeholder="you@example.com" required {{ isset($email) ? 'readonly' : '' }}>
    </div>

    <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
        <input type="password" id="password" name="password" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="********" required>
    </div>
    
    <div class="mb-6">
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="********" required>
    </div>

    <!-- 🔹 Hidden field for invitation -->
    <input type="hidden" name="invitation_token" value="{{ $invitation_token ?? '' }}">

    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors">
        Sign Up
    </button>
</form>

    <p class="text-sm text-center text-gray-500 mt-6">
      Already have an account? 
      <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
    </p>
  </div>
</body>
</html>
