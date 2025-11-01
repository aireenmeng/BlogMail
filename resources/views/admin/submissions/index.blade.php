<!doctype html>
<html>
<head><meta charset="utf-8"><title>Submissions</title></head>
<body>
    <h1>Submissions</h1>
    @foreach($submissions as $s)
    <div style="border:1px solid #ccc;padding:8px;margin:8px;">
        <strong>{{ $s->name }}</strong> ({{ $s->email }}) - {{ $s->school }}
        <div><a href="{{ route('admin.submissions.show', $s) }}">Open</a></div>
    </div>
    @endforeach

    {{ $submissions->links() }}
</body>
</html>