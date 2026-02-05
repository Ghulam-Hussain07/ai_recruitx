<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Add Member - {{ $company->name }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-lg p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Invite member to {{ $company->name }}</h1>

    {{-- Success/Error --}}
    @if(session('success'))
      <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
        <ul class="list-disc pl-5">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Invitation form --}}
    <form action="{{ route('company.inviteMember', $company->id) }}" method="POST" class="space-y-4">
      @csrf

      <div>
        <label class="block font-medium mb-1">Email to invite</label>
        <input name="email" type="email" required
               class="w-full border rounded p-2"
               placeholder="person@example.com"/>
      </div>
      @php
    $userRole = auth()->user()->companies()
        ->where('company_id', $company->id)
        ->first()
        ->pivot
        ->role;
@endphp

      <div>
        <label class="block font-medium mb-1">Role</label>
        <select name="role" required class="w-full border rounded p-2">
    @if($userRole === 'admin')
        <option value="admin">Admin</option>
        <option value="hr_manager">HR Manager</option>
        <option value="recruiter">Recruiter</option>
        <option value="member">Member</option>
        <option value="intern">Intern</option>
    @elseif($userRole === 'hr_manager')
        <option value="recruiter">Recruiter</option>
        <option value="member">Member</option>
        <option value="intern">Intern</option>
    @elseif($userRole === 'recruiter')
        <option value="member">Member</option>
        <option value="intern">Intern</option>
    @else
        <option disabled>No roles available</option>
    @endif
  </select>
      </div>

      <div>
        <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded">Send Invitation</button>
      </div>
    </form>

    {{-- Optional: show pending invitations --}}
    @if($company->invitations && $company->invitations->count())
      <div class="mt-6">
        <h3 class="font-semibold">Pending invitations</h3>
        <ul class="mt-2">
          @foreach($company->invitations as $invite)
            <li class="text-sm text-gray-700">
              {{ $invite->email }} — {{ $invite->role }} — expires {{ $invite->expires_at }}
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="mt-6">
      <a href="{{ route('company.dashboard', $company->id) }}" class="text-sm text-blue-600">← Back to company dashboard</a>
    </div>
  </div>

</body>
</html>
