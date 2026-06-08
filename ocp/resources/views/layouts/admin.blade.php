<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>GED System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f1f5f9;
    font-family:'Segoe UI', sans-serif;
}

/* ================= SIDEBAR ================= */

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:linear-gradient(180deg,#0f172a,#1e293b);
    color:white;
    padding:25px 15px;
    box-shadow:4px 0 20px rgba(0,0,0,0.15);
}

.logo{
    text-align:center;
    margin-bottom:40px;
}

.logo h3{
    font-weight:bold;
    margin-top:10px;
    letter-spacing:1px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    color:#cbd5e1;
    text-decoration:none;
    padding:14px 18px;
    margin-bottom:12px;
    border-radius:14px;
    transition:0.3s;
    font-size:15px;
    font-weight:500;
}

.sidebar a:hover{
    background:#2563eb;
    color:white;
    transform:translateX(5px);
}

.sidebar .logout{
    margin-top:40px;
    background:#dc3545;
    color:white;
}

.sidebar .logout:hover{
    background:#bb2d3b;
}

/* ================= CONTENT ================= */

.content{
    margin-left:260px;
    padding:30px;
}

/* ================= TOPBAR ================= */

.topbar{
    background:white;
    padding:18px 25px;
    border-radius:18px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    margin-bottom:30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.topbar h4{
    margin:0;
    font-weight:700;
    color:#1e293b;
}

/* ================= CARD ================= */

.card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.06);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card-body{
    padding:25px;
}

/* ================= BUTTON ================= */

.btn{
    border-radius:12px;
    padding:10px 18px;
    font-weight:500;
}

/* ================= TABLE ================= */

.table{
    background:white;
    border-radius:15px;
    overflow:hidden;
}

.table th{
    background:#0f172a;
    color:white;
}

/* ================= ALERT ================= */

.alert{
    border:none;
    border-radius:14px;
    padding:15px 20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

/* ================= PAGINATION FIX ================= */

.pagination{
    gap:6px;
    margin-top:20px;
}

.pagination svg{
    width:14px !important;
    height:14px !important;
}

.page-link{
    border:none !important;
    border-radius:10px !important;
    padding:8px 12px;
    color:#0f172a;
    box-shadow:none !important;
    display:flex;
    align-items:center;
    justify-content:center;
    min-width:36px;
}

.page-link:hover{
    background:#2563eb !important;
    color:white !important;
}

.page-item.active .page-link{
    background:#2563eb !important;
    border:none !important;
    color:white !important;
}

.page-item.disabled .page-link{
    opacity:0.4;
    pointer-events:none;
}

/* ================= RESPONSIVE ================= */

@media(max-width:768px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .content{
        margin-left:0;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <h1>📁</h1>
        <h3>GED SYSTEM</h3>
    </div>

    <a href="/documents">📄 Documents</a>

@if(Auth::check() && Auth::user()->role === 'admin')

    <a href="/admin/dashboard">📊 Dashboard</a>
    <a href="/admin/categories">🗂️ Categories</a>
    <a href="/admin/users">👥 Users</a>

@endif

    <a href="/logout" class="logout">🚪 Logout</a>

</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">

        <h4>Welcome Back 👋</h4>

        <span class="badge bg-primary p-2 fs-6">
            {{ now()->format('d M Y') }}
        </span>

    </div>

    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">❌ {{ session('error') }}</div>
    @endif

    <!-- PAGE CONTENT -->
    @yield('content')

</div>

</body>
</html>