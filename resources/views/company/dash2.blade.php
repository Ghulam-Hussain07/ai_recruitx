<!DOCTYPE html>
<html>
<head>
    <title>Company Dashboard</title>
</head>
<body>
    <h1>{{ $company->name }} Dashboard</h1>

    {{-- Flash messages --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h2>Members</h2>
    <ul>
        @foreach($company->users as $user)
            <li>
                {{ $user->name }} ({{ $user->pivot->role }})
                <form action="{{ route('company.removeMember', [$company->id, $user->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Remove</button>
                </form>
            </li>
        @endforeach
    </ul>

    <a href="{{ route('company.showAddMember', $company->id) }}">Add Member</a>

    <h2>Jobs</h2>
    <ul>
        @foreach($company->jobs as $job)
            <li>
                {{ $job->title }}
                <form action="{{ route('company.deleteJob', [$company->id, $job->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>

    <a href="{{ route('company.showCreateJob', $company->id) }}">Create Job</a>
</body>
</html>
