<!doctype html>
<html>
<head><meta charset="utf-8"><title>Submit</title></head>
<body>
    @if(session('success'))
    <div style="color: green">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('submission.store') }}">
        @csrf
        <div>
            <label>Name</label><br>
            <input name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>Email</label><br>
            <input name="email" type="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>School</label><br>
            <input name="school" value="{{ old('school') }}">
        </div>
        <div>
            <label>Message (optional)</label><br>
            <textarea name="message">{{ old('message') }}</textarea>
        </div>
        <div>
            <button type="submit">Submit</button>
        </div>
    </form>
</body>
</html>