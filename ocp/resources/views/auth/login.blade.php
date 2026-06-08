<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login | GED System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0f172a,#1e293b,#2563eb);
            font-family:'Segoe UI', sans-serif;
            overflow:hidden;
        }

        /* Background Glow */
        .circle{
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,0.08);
            animation:float 6s infinite ease-in-out;
        }

        .circle1{
            width:250px;
            height:250px;
            top:-60px;
            left:-60px;
        }

        .circle2{
            width:180px;
            height:180px;
            bottom:-50px;
            right:-50px;
        }

        @keyframes float{
            0%{transform:translateY(0px);}
            50%{transform:translateY(20px);}
            100%{transform:translateY(0px);}
        }

        /* Login Card */
        .login-card{
            width:400px;
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,0.2);
            border-radius:25px;
            padding:40px 30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.3);
            color:white;
            position:relative;
            z-index:2;
        }

        .login-card h2{
            text-align:center;
            font-weight:700;
            margin-bottom:10px;
        }

        .login-card p{
            text-align:center;
            color:#dbeafe;
            margin-bottom:30px;
        }

        .form-control{
            height:50px;
            border-radius:14px;
            border:none;
            background:rgba(255,255,255,0.15);
            color:white;
            padding-left:15px;
        }

        .form-control::placeholder{
            color:#d1d5db;
        }

        .form-control:focus{
            background:rgba(255,255,255,0.2);
            color:white;
            box-shadow:none;
            border:1px solid #60a5fa;
        }

        .btn-login{
            height:50px;
            border:none;
            border-radius:14px;
            background:#2563eb;
            color:white;
            font-weight:600;
            transition:0.3s;
        }

        .btn-login:hover{
            background:#1d4ed8;
            transform:translateY(-2px);
        }

        .register-link{
            text-align:center;
            margin-top:20px;
        }

        .register-link a{
            color:#93c5fd;
            text-decoration:none;
            font-weight:500;
        }

        .register-link a:hover{
            text-decoration:underline;
        }

        .icon{
            font-size:55px;
            text-align:center;
            margin-bottom:15px;
        }

    </style>

</head>

<body>

    <!-- Background Animation -->
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>

    <!-- Login Card -->
    <div class="login-card">

        <div class="icon">
            🔐
        </div>

        <h2>Welcome Back</h2>

        <p>Login to your GED System account</p>

        <form method="POST" action="/login">

            @csrf

            <div class="mb-3">
                <input 
                    class="form-control" 
                    type="email"
                    name="email" 
                    placeholder="Enter your email"
                    required
                >
            </div>

            <div class="mb-3">
                <input 
                    class="form-control" 
                    type="password" 
                    name="password" 
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button class="btn btn-login w-100">
                Login
            </button>

        </form>

        <div class="register-link">
            <a href="/register">
                Create new account
            </a>
        </div>

    </div>

</body>
</html>