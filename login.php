<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="asset/css/bootstrap.min.css"> <!-- Bootstrap -->
    <style>
    /* Background gradient */
    body {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Card login */
    .login-card {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 350px;
    }

    /* Input form */
    .login-card .form-control {
        border-radius: 10px;
        padding: 12px;
        font-size: 14px;
        border: 1px solid #ccc;
        transition: all 0.3s ease-in-out;
    }

    /* Efek focus input */
    .login-card .form-control:focus {
        border-color: #4facfe;
        box-shadow: 0 0 6px rgba(79, 172, 254, 0.6);
    }

    /* Tombol login */
    .login-card button {
        border-radius: 10px;
        padding: 12px;
        font-weight: bold;
        letter-spacing: 1px;
        transition: all 0.3s ease-in-out;
    }

    /* Hover tombol */
    .login-card button:hover {
        background-color: #00c6fb;
        transform: scale(1.03);
    }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">
    <div class="login-card">
        <h3 class="text-center mb-4">Login</h3>
        <form action="login-proses.php" method="post">
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">LOGIN</button>
        </form>
    </div>
</body>


</html>