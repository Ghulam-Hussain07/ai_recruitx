<!DOCTYPE html>
<html>
<head>
    <title>Job Applications - {{ $job->title }}</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .pagination {
    list-style: none !important;
    display: flex;
    gap: 6px;
    justify-content: center;
}
.pagination li {
    list-style: none !important;
}
    </style>
</head>
<body>

<h1>Applications for Job: {{ $job->title }}</h1>

@if ($applications->count())

<form action="{{ route('company.runInterviewSelection', [$job->company_id, $job->id]) }}" method="POST">
    @csrf
    <button class="bg-indigo-600 text-white px-4 py-2 rounded mb-4">
        Run Interview Selection
    </button>
</form>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Applicant Name</th>
            <th>Email</th>
            <th>Resume</th>
            <th>Matching Score</th>
            <th>Status</th>
            <th>Report</th>
            <th>Applied On</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($applications as $index => $app)
        <tr>
            <td>{{ $applications->firstItem() + $index }}</td>

            <td>{{ $app->name }}</td>
            <td>{{ $app->email }}</td>

            <td>
                <a href="{{ asset('storage/' . $app->resume_path) }}" target="_blank">
                    View Resume
                </a>
            </td>

            <td>
                {{ $app->matching_score !== null 
                    ? number_format($app->matching_score, 2) . '%' 
                    : 'Pending' 
                }}
            </td>

            <td>
                <span style="color:
                    {{ $app->status === 'processed' ? 'green' :
                       ($app->status === 'failed' ? 'red' : 'orange') }}">
                    {{ ucfirst($app->status ?? 'processing') }}
                </span>
            </td>

            <td>
                @if ($app->report_path)
                <button 
                    class="view-report-btn"
                    data-report-url="{{ route('application.report', $app->id) }}"
                    style="color:blue; background:none; border:none; cursor:pointer;">
                    View Report
                </button>
                @else
                N/A
                @endif
            </td>

            <td>{{ $app->created_at->format('d M Y, h:i A') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div style="margin-top: 20px; text-align:center;">
    {{ $applications->links('pagination::bootstrap-4') }}
</div>

@else

<p>No applications found for this job.</p>

@endif


<!-- REPORT MODAL -->
<div id="reportModal"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">
    <div style="background:white; padding:20px; width:80%; max-height:80%; 
                overflow:auto; border-radius:10px;">
        <button id="closeModal" style="float:right; font-weight:bold;">X</button>
        <h3>Candidate Report</h3>
        <pre id="reportContent" style="white-space:pre-wrap; margin-top:10px;"></pre>
        <a id="downloadReportLink" href="#" target="_blank"
            class="bg-green-600 text-white px-3 py-2 rounded-md">
            Download as PDF
        </a>
    </div>
</div>

<script>
document.querySelectorAll('.view-report-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        const url = btn.dataset.reportUrl;
        const modal = document.getElementById('reportModal');
        const content = document.getElementById('reportContent');
        const download = document.getElementById('downloadReportLink');

        modal.style.display = 'flex';
        content.textContent = "Loading...";

        const id = url.split('/').slice(-2)[0];
        download.href = `/application/${id}/report/download`;

        try {
            const response = await fetch(url);
            content.textContent = await response.text();
        } catch {
            content.textContent = "Error loading report.";
        }
    });
});

document.getElementById('closeModal').onclick = () => {
    document.getElementById('reportModal').style.display = 'none';
};
</script>

</body>
</html>
