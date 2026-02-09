<h2>🎉 Welcome to Photo Album System</h2>

<p>Dear <strong>{{ $owner_name }}</strong>,</p>

<p>Your studio account has been created successfully.</p>

<h3>🔐 Login Details</h3>
<ul>
    <li><strong>Studio:</strong> {{ $studio_name }}</li>
    <li><strong>Email:</strong> {{ $email }}</li>
    <li><strong>Password:</strong> {{ $password }}</li>
</ul>

<p>⚠️ Please change your password after first login.</p>

<p>
    <a href="{{ url('/login') }}">Login Now</a>
</p>
