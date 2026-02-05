<!doctype html>
<html>
<head><meta charset="utf-8"></head>
<body>
  <p>Hello,</p>
  <p>You were invited to join <strong>{{ $company->name }}</strong> as a <strong>{{ $role }}</strong>.</p>
  <p>Click the link below to accept the invitation and join:</p>
  <p><a href="{{ $inviteLink }}">{{ $inviteLink }}</a></p>
  <p>This link will expire in 7 days.</p>
  <p>Thanks,<br/>AI RecruitX</p>
</body>
</html>
