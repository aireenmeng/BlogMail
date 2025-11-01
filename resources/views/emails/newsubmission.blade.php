<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Submission</title>
</head>
<body>
    <h2>New Submission Received</h2>

    <p><strong>Name:</strong> {{ $submission->name }}</p>
    <p><strong>Email:</strong> {{ $submission->email }}</p>
    <p><strong>School:</strong> {{ $submission->school }}</p>
    <p><strong>Message:</strong> {{ $submission->message }}</p>

    <p>
        <a href="{{ url('/admin/submissions/' . $submission->id) }}"
           style="display:inline-block;padding:10px 15px;background-color:#3490dc;color:white;text-decoration:none;border-radius:5px;">
            View in Admin
        </a>
    </p>

    <p>Thanks,<br>{{ config('app.name') }}</p>
</body>
</html>