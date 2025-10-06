<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <script src="{{ asset('js/submit.js') }}"></script>
</head>
<body>
    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form action="{{ route('profiles.store') }}" method="POST">
        @csrf
        <p>
            First Name: <input type="text" name="firstname" value="{{ old('firstname') }}" required>
            @error('firstname') {{ $message }} @enderror
        </p>
        <p>
            Last Name: <input type="text" name="lastname" value="{{ old('lastname') }}" required>
            @error('lastname') {{ $message }} @enderror
        </p>
        <p>
            Email: <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') {{ $message }} @enderror
        </p>
        <p>
            Password: <input type="password" name="password" required>
            @error('password') {{ $message }} @enderror
        </p>
        <button type="submit">Register</button>
    </form>

    @if($profiles->count() > 0)
        <table border="1">
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
            @foreach($profiles as $profile)
                <tr>
                    <td>{{ $profile->id }}</td>
                    <td>
                        <form action="{{ route('profiles.update', $profile) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PUT')
                            <input type="text" name="firstname" value="{{ $profile->firstname }}" required>
                    </td>
                    <td>
                            <input type="text" name="lastname" value="{{ $profile->lastname }}" required>
                    </td>
                    <td>
                            <input type="email" name="email" value="{{ $profile->email }}" required>
                    </td>
                    <td>{{ $profile->created_at->format('M d, Y') }}</td>
                    <td>
                            <button type="submit">Update</button>
                        </form>
                        <form action="{{ route('profiles.destroy', $profile) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this profile?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No profiles yet.</p>
    @endif
</body>
</html>
