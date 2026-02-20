<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Sidebar styling agar mirip SB Admin 2 */
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #4e73df; color: white; }
        .content { margin-left: 250px; padding: 20px; }
        .sidebar a { color: rgba(255,255,255,.8); text-decoration: none; padding: 12px 20px; display: block; font-size: 0.9rem; }
        .sidebar a:hover { background-color: rgba(255,255,255,.1); color: white; }
        .sidebar a i { margin-right: 10px; width: 20px; text-align: center; }
        
        /* Styling untuk label ADMINISTRATOR & USER */
        .sidebar-heading {
            padding: 0 20px;
            font-size: 0.65rem; /* Ukuran teks kecil */
            font-weight: 800; /* Tebal banget */
            text-transform: uppercase;
            letter-spacing: .1rem;
            color: rgba(255, 255, 255, 0.4); /* Warna agak transparan/abu-abu */
            margin-bottom: 5px;
        }
        hr.sidebar-divider { margin: 15px 20px; border-top: 1px solid rgba(255, 255, 255, 0.15); }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar shadow">
        <div class="p-4 text-center">
            <h4 class="fw-bold"><i class="fas fa-laugh-wink"></i> WPU ADMIN</h4>
        </div>
        
        <hr class="sidebar-divider">

        <div class="sidebar-heading">Administrator</div>
        <a href="#"><i class="fas fa-fw fa-tachometer-alt"></i> Dashboard</a>
        
        <hr class="sidebar-divider">

        <div class="sidebar-heading">User</div>
        <a href="#"><i class="fas fa-fw fa-user"></i> My Profile</a>
        
        <hr class="sidebar-divider">

        <a href="<?= base_url('auth/logout') ?>"><i class="fas fa-fw fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content w-100 bg-light" style="min-height: 100vh;">
        <nav class="navbar navbar-expand navbar-light bg-white mb-4 shadow-sm py-3 px-4">
            <span class="navbar-brand mb-0 h1">Dashboard</span>
            <div class="ms-auto">
                <span class="text-gray-600 small">Selamat Datang, <strong><?= $this->session->userdata('nama'); ?></strong></span>
                <img class="img-profile rounded-circle ms-2" src="https://ui-avatars.com/api/?name=<?= $this->session->userdata('nama'); ?>&background=random" width="30">
            </div>
        </nav>

        <div class="container-fluid">
            <h1 class="h3 mb-4 text-gray-800">Admin Dashboard</h1>
            
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #4e73df;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1" style="font-size: 0.7rem;">Total Users</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">3 Member</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300" style="color: #dddfeb;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>