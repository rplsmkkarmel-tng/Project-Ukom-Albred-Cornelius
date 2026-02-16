<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        
        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            background: #212529;
            color: white;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            font-weight: 500;
            border-radius: 8px;
            margin: 5px 15px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .sidebar-heading {
            padding: 20px 25px;
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        /* Main Content Styling */
        .main-content { padding: 30px; }
        .navbar { 
            background: white !important; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.05); 
            padding: 15px 30px;
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-0 shadow">
            <div class="sidebar-heading">
                <i class="fas fa-book-reader me-2"></i> Lib-Apps
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="/"><i class="fas fa-home me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/data_buku"><i class="fas fa-book me-2"></i> Data Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/lihat_anggota"><i class="fas fa-users me-2"></i> Data Anggota</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger mt-4" href="#"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </li>
            </ul>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 p-0">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <span class="navbar-text fw-bold text-dark">Selamat Datang, Admin</span>
                    <form class="d-flex ms-auto" role="search">
                        <div class="input-group">
                            <input class="form-control bg-light border-0" type="search" placeholder="Cari data..." aria-label="Search">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </nav>

            <div class="main-content">
                <div class="card bg-white p-4">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>