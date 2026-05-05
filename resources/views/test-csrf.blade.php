<!DOCTYPE html>
<html>
<head>
    <title>Test CSRF</title>
</head>
<body>
    <h1>CSRF Token Test</h1>
    
    <div>
        <h3>Session Info:</h3>
        <p>Session ID: {{ session()->getId() }}</p>
        <p>CSRF Token: {{ csrf_token() }}</p>
    </div>

    <div>
        <h3>Cookie Info:</h3>
        <script>
            document.write('<p>Cookies: ' + document.cookie + '</p>');
        </script>
    </div>

    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <input type="text" name="name" placeholder="Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required><br>
        <button type="submit">Test Register</button>
    </form>

    <script>
        // Log CSRF token
        console.log('CSRF Token:', document.querySelector('input[name="_token"]').value);
        console.log('All Cookies:', document.cookie);
    </script>
</body>
</html>
