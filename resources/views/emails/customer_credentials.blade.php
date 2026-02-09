<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customer Credentials</title>
</head>
<body style="font-family:Arial;background:#f5f6fa;padding:30px">

    <h2>Hello {{ $customer_name }},</h2>

    <p>Your account has been created by <strong>{{ $studio_name }}</strong>.</p>

    <p><strong>Login Details:</strong></p>

    <p>
        Email: {{ $email }} <br>
        Password: <strong>{{ $password }}</strong>
    </p>

    <p>
        Please keep your credentials safe and change your password after login.
    </p>

    <br>
    <p>Regards,<br>{{ $studio_name }}</p>

</body>
</html>
