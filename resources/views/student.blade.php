<!DOCTYPE html>
<html>
<head>
    <title>Create Student</title>
    <a href="{{ route('list') }}">jjjjj Go </a>

</head>
<body>
    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form action="{{route('insert_student')}}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name5" required>
        <br><br>
        <label>Email:</label>
        <input type="email" name="email6" required>
        <br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>