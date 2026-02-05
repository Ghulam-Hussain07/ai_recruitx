<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Candidate Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; margin: 20px; }
        h2 { text-align: center; font-size: 22px; margin-bottom: 20px; }
        p { font-size: 14px; line-height: 1.6; }
        pre { white-space: pre-wrap; font-size: 13px; background: #f7f7f7; padding: 10px; border-radius: 8px; }
    </style>
</head>
<body>
    <h2>Candidate Report</h2>

    <p><strong>Name:</strong> {{ $app->name }}</p>
    <p><strong>Email:</strong> {{ $app->email }}</p>
    <p><strong>Matching Score:</strong> {{ $app->matching_score ?? 'N/A' }}%</p>

    <hr>
    <pre>{{ $content }}</pre>
</body>
</html>
