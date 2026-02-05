<!DOCTYPE html>
<html>
<head>
    <title>Create Job - {{ $company->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Create Job for {{ $company->name }}</h1>

        <form action="{{ route('company.storeJob', $company->id) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-medium mb-1">Job Title</label>
                <input type="text" name="title" required class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Description</label>
                <textarea name="description" rows="4" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Required Skills (comma separated)</label>
                <input type="text" name="required_skills" placeholder="e.g. PHP, Laravel, MySQL" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Minimum Experience (years)</label>
                <input type="number" name="min_experience" min="0" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Education Level</label>
                <select name="education_level" class="w-full border rounded p-2">
                    <option value="">Select Level</option>
                    <option value="bachelor">Bachelor</option>
                    <option value="master">Master</option>
                    <option value="phd">PhD</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Education Field</label>
                <input type="text" name="education_field" placeholder="e.g. Computer Science" class="w-full border rounded p-2">
            </div>
            
            <div class="mb-4">
                <label class="block font-medium mb-1">Last Date to Apply</label>
                <input type="date" name="last_date" class="w-full border rounded p-2">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium mb-1">Minimum Age</label>
                    <input type="number" name="min_age" min="18" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium mb-1">Maximum Age</label>
                    <input type="number" name="max_age" min="0" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="mb-4 border-t pt-4"> 
                <label class="block font-medium mb-3 text-lg">Interview Fields</label>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block font-medium mb-1">Interview Start Date</label>
                        <input type="date" name="interview_start_date" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Interview End Date</label>
                        <input type="date" name="interview_end_date" class="w-full border rounded p-2">
                    </div>
                    <div class="col-span-2">
                        <label class="block font-medium mb-1">Interview Time Slots (comma separated — e.g. "10:00-11:00,13:00-14:00")</label>
                        <input type="text" name="interview_slots" placeholder="10:00-11:00,13:00-14:00" class="w-full border rounded p-2">
                        <p class="text-sm text-gray-500 mt-1">Use 24-hour times, comma separated. We'll save them as an array.</p>
                    </div>
                </div>

                <label class="block font-medium mb-1">Interview Selection Mode</label>
                <select name="interview_select_mode" class="border p-2 w-full mb-3">
                    <option value="all">Send to ALL applicants</option>
                    <option value="top_n">Send to TOP N applicants</option>
                    <option value="percentage">Send to applicants ABOVE a percentage</option>
                </select>

                <div id="top_n_container" style="display:none;">
                    <label>Enter N (Top N applicants)</label>
                    <input type="number" name="interview_top_n" class="border p-2 w-full">
                </div>

                <div id="percentage_container" style="display:none;">
                    <label>Enter Score Percentage (e.g. 85)</label>
                    <input type="number" name="interview_percentage" class="border p-2 w-full" min="1" max="100">
                </div>

                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const sel = document.querySelector('[name="interview_select_mode"]');
                    const topN = document.getElementById('top_n_container');
                    const pct = document.getElementById('percentage_container');

                    function update() {
                        topN.style.display = sel.value === 'top_n' ? 'block' : 'none';
                        pct.style.display = sel.value === 'percentage' ? 'block' : 'none';
                    }

                    sel.addEventListener('change', update);
                    update();
                });
                </script>
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white p-2 rounded">Create Job</button>
        </form>
    </div>
</body>
</html>