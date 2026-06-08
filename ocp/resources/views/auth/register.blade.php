<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Register | GED System</title>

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
            background:linear-gradient(135deg,#0f172a,#2563eb,#38bdf8);
            font-family:'Segoe UI', sans-serif;
            overflow:hidden;
        }

        /* Animated Background */
        .circle{
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,0.08);
            animation:float 7s infinite ease-in-out;
        }

        .circle1{
            width:260px;
            height:260px;
            top:-70px;
            left:-70px;
        }

        .circle2{
            width:200px;
            height:200px;
            bottom:-60px;
            right:-60px;
        }

        @keyframes float{
            0%{transform:translateY(0px);}
            50%{transform:translateY(20px);}
            100%{transform:translateY(0px);}
        }

        /* Register Card */
        .register-card{
            width:430px;
            padding:40px 30px;
            border-radius:28px;
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,0.2);
            box-shadow:0 12px 35px rgba(0,0,0,0.3);
            color:white;
            position:relative;
            z-index:2;
        }

        .icon{
            text-align:center;
            font-size:55px;
            margin-bottom:15px;
        }

        .register-card h2{
            text-align:center;
            font-weight:700;
            margin-bottom:10px;
        }

        .register-card p{
            text-align:center;
            color:#dbeafe;
            margin-bottom:30px;
        }

        .form-control{
            height:52px;
            border:none;
            border-radius:14px;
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
            border:1px solid #93c5fd;
            box-shadow:none;
        }

        .btn-register{
            height:52px;
            border:none;
            border-radius:14px;
            background:#22c55e;
            color:white;
            font-weight:600;
            transition:0.3s;
        }

        .btn-register:hover{
            background:#16a34a;
            transform:translateY(-2px);
        }

        .login-link{
            text-align:center;
            margin-top:20px;
        }

        .login-link a{
            color:#bfdbfe;
            text-decoration:none;
            font-weight:500;
        }

        .login-link a:hover{
            text-decoration:underline;
        }

    </style>

</head>

<body>

    
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>

    
    <div class="register-card">

        <div class="icon">
            
        </div>

        <h2>Create Account</h2>

        <p>Join the GED System platform</p>

        <form method="POST" action="/register">

            @csrf

            <div class="mb-3">
                <input 
                    class="form-control"
                    type="text"
                    name="name"
                    placeholder="Enter your name"
                    required
                >
            </div>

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
                    placeholder="Create password"
                    required
                >
            </div>

            <button class="btn btn-register w-100">
                Register
            </button>

        </form>

        <div class="login-link">
            <a href="/login">
                Already have an account?
            </a>
        </div>

    </div>

</body>
</html>