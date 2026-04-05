<!DOCTYPE html>
<html>
<head>
    <title>Email Form</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .error { color: red; }
        .success { color: green; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 5px; }
        button { margin-left: 10px; }
    </style>
</head>
<body>

<h1>Email Form</h1>

<!-- Flash messages -->
@if(session('success'))
    <p class="success">{{session('success') }}</p>
@endif

@if(session('error'))
    <p class="error">{{session('error') }}</p>
@endif

<!-- Validation error -->
@error('email')
    <p class="error">{{ $message }}</p>
@enderror

<!-- Add email form -->
<form method="POST" action="{{ url('/emails') }}">
    @csrf
    <input type="email" name="email" placeholder="Enter email" required>
    <button type="submit">Add Email</button>
</form>

<!-- Email list -->
@if(count($emails) > 0)
    <h2>Saved Emails</h2>
    <ul>
        @foreach($emails as $email)
    <li>
        {{ $email->email }}

        <form method="POST" action="{{ url('/emails/'.$email->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
@endforeach
    </ul>
@endif

</body>
</html>