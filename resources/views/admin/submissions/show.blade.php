<!doctype html>
<html>
<head><meta charset="utf-8"><title>Submission</title></head>
<body>
    <h2>{{ $submission->name }} ({{ $submission->email }})</h2>
    <p>School: {{ $submission->school }}</p>
    <p>Message: {{ $submission->message }}</p>

    @if(session('success'))<div style="color: green">{{ session('success') }}</div>@endif

    <h3>Reply</h3>
    <form method="POST" action="{{ route('admin.submissions.reply', $submission) }}">
        @csrf
        <div>
            <textarea name="reply_message" rows="6" required></textarea>
        </div>
        <div>
            <button type="submit">Send Reply + Generate QR</button>
        </div>
    </form>

    <h3>QR</h3>
    @if($submission->qr_path)
    <img src="{{ Storage::url($submission->qr_path) }}" alt="QR">
    @else
    <img src="{{ route('admin.submissions.qr', $submission) }}" alt="QR">
    @endif
    
    <p><a href="{{ route('admin.submissions') }}">Back to list</a></p>
</body>
</html>