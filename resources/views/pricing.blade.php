<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing - AI RecruitX</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 to-gray-200 text-black min-h-screen">

    <!-- Navigation Bar -->
    <nav class="bg-indigo-700 shadow-md fixed w-full top-0 z-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <span class="text-white text-3xl font-bold">Ai-RecruitX</span>
                </div>
                <div class="space-x-6 text-white">
                    <a href={{ route('home') }} class="hover:text-gray-200">Home</a>
                    <a href="#" class="hover:text-gray-200">Pricing</a>
                    <a href="#contact" class="hover:text-gray-200">Contact</a>
                    <a href={{ route('login') }} class="hover:text-gray-200">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Pricing Section -->
    <section id="pricing" class="py-20 mt-16">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-blue-600">Our Pricing Plans</h1>
            <p class="text-lg text-gray-600 mt-4">Choose the plan that best fits your needs</p>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Basic Plan -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-semibold text-gray-800">Basic</h2>
                    <p class="text-xl text-blue-600 mt-4">$0 / month</p>
                    <ul class="mt-6 space-y-4">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">1 User</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">Basic Features</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">Limited Support</span>
                        </li>
                    </ul>
                    <button class="mt-6 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-all">
                        Get Started
                    </button>
                </div>

                <!-- Standard Plan -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-semibold text-gray-800">Standard</h2>
                    <p class="text-xl text-blue-600 mt-4">$30 / month</p>
                    <ul class="mt-6 space-y-4">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">Up to 5 Users</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">All Basic Features</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">Priority Support</span>
                        </li>
                    </ul>
                    <button class="mt-6 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-all">
                        Choose Plan
                    </button>
                </div>

                <!-- Premium Plan -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-semibold text-gray-800">Premium</h2>
                    <p class="text-xl text-blue-600 mt-4">$75 / month</p>
                    <ul class="mt-6 space-y-4">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">Unlimited Users</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">All Features</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="ml-2 text-gray-600">24/7 Premium Support</span>
                        </li>
                    </ul>
                    <button class="mt-6 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-all">
                        Choose Plan
                    </button>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-indigo-700 text-white py-12 mt-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-lg">&copy; 2025 Ai-RecruitX. All rights reserved.</p>
            <div class="mt-4">
                <a href="#home" class="text-white hover:text-gray-200 mx-3">Home</a>
                <a href="#pricing" class="text-white hover:text-gray-200 mx-3">Pricing</a>
                <a href="#contact" class="text-white hover:text-gray-200 mx-3">Contact</a>
                <a href="terms.html" class="text-white hover:text-gray-200 mx-3">Terms of Service</a>
            </div>
        </div>
    </footer>

</body>
</html>
