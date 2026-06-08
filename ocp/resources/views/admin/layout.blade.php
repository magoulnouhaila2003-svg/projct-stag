<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="sidebar d-flex flex-column p-4">

    <h3 class="logo mb-5 text-center">
        ⚡ Admin Panel
    </h3>

    <a href="/admin" class="menu-link active">
        📊 Dashboard
    </a>

    <a href="/admin/users" class="menu-link">
        👤 Users
    </a>

    <a href="/documents" class="menu-link">
        📁 Documents
    </a>

    <a href="/categories" class="menu-link">
        🗂️ Categories
    </a>

</div>

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar{
    width:250px;
    height:100vh;
    background: linear-gradient(180deg, #1e293b, #0f172a);
    position:fixed;
    top:0;
    left:0;
    box-shadow: 4px 0 15px rgba(0,0,0,0.2);
}

.logo{
    color:white;
    font-weight:bold;
    letter-spacing:1px;
}

.menu-link{
    color:#cbd5e1;
    text-decoration:none;
    padding:14px 18px;
    border-radius:12px;
    margin-bottom:12px;
    transition:0.3s;
    font-size:16px;
    font-weight:500;
}

.menu-link:hover{
    background:#334155;
    color:white;
    transform:translateX(5px);
}

.menu-link.active{
    background:#2563eb;
    color:white;
    box-shadow:0 4px 10px rgba(37,99,235,0.4);
}


</style>