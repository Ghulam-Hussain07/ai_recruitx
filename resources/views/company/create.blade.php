
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Company</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-10">
    <div class="w-full max-w-xl bg-white shadow-lg rounded-2xl p-8">
        
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
             Register Your Company
        </h2>

        <form method="POST" action="{{ route('company.store') }}" class="space-y-5">
            @csrf

            <!-- Company Name -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Company Name</label>
                <input 
                    type="text" 
                    name="name" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-indigo-200 focus:outline-none"
                    placeholder="Enter company name"
                    required
                >
            </div>

            <!-- Registration Number -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Registration Number</label>
                <input 
                    type="text" 
                    name="registration_number" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-indigo-200 focus:outline-none"
                    placeholder="Optional"
                >
            </div>

            <!-- Email -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Company Email</label>
                <input 
                    type="email" 
                    name="email" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-indigo-200 focus:outline-none"
                    placeholder="example@company.com"
                    required
                >
            </div>

            <!-- Business Type -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Business Type</label>
                <input 
                    type="text" 
                    name="business_type" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-indigo-200 focus:outline-none"
                    placeholder="e.g., Software, Retail, Finance, Freelancer, ecruting agencie"
                    required
                >
            </div>

            <!-- Address -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Company Address</label>
                <textarea 
                    name="address" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring focus:ring-indigo-200 focus:outline-none h-28"
                    placeholder="Enter complete address"
                ></textarea>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition"
            >
                Create Company
            </button>

        </form>
    </div>
</div>

</body>
</html>