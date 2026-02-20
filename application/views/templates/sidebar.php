<style>
    /* 1. UKURAN SIDEBAR YANG PAS */
    .sidebar {
        width: 15rem !important; 
    }

    #accordionSidebar {
        position: sticky !important;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        z-index: 1024;
        background-color: #4B2C20 !important; /* Cokelat Espresso */
        transition: all 0.3s ease;
    }
    
    #accordionSidebar::-webkit-scrollbar {
        display: none;
    }

    /* 2. BRANDING - JUDUL DIBUAT LEBIH BESAR & TEGAS */
    .sidebar-brand {
        background-color: #3d241a !important; 
        padding: 2rem 1rem !important; /* Padding sedikit ditambah biar judul punya ruang */
        height: auto !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-bottom: 1px solid rgba(210, 180, 140, 0.15);
    }

    .sidebar-brand-icon i {
        font-size: 1.8rem !important; /* Icon roti juga dibesarkan dikit */
        color: #C19A6B !important;
    }

    .sidebar-brand-text {
        line-height: 1.2 !important; /* Jarak baris teks atas & bawah */
    }

    .brand-title-top {
        font-weight: 900 !important; /* Sangat Bold */
        font-size: 1.1rem !important; /* Ukuran "BAKERY" dibesarkan */
        color: #FDF5E6 !important; 
        letter-spacing: 1.5px !important;
        display: block;
    }

    .brand-title-bottom {
        font-weight: 600 !important;
        font-size: 0.75rem !important; /* Ukuran "MARKETING" menyesuaikan */
        color: #D2B48C !important; 
        letter-spacing: 2.5px !important; /* Spasi huruf dilebarkan biar estetik */
        display: block;
    }

    /* 3. HEADING & NAV ITEM */
    .sidebar-heading {
        color: #D2B48C !important; 
        font-size: 0.7rem !important;
        font-weight: 800 !important;
        margin-top: 1.2rem !important;
        padding: 0 1.2rem !important;
        opacity: 0.6;
    }

    .nav-item {
        margin: 3px 12px !important;
    }

    .nav-link {
        padding: 10px 15px !important;
        border-radius: 10px !important;
        color: #FDF5E6 !important; 
        display: flex !important;
        align-items: center !important;
        transition: 0.2s all ease !important;
    }

    .nav-link:hover {
        background-color: rgba(210, 180, 140, 0.1) !important;
        transform: translateX(5px) !important;
        color: #D2B48C !important;
    }

    /* MENU AKTIF */
    .nav-item.active .nav-link {
        background-color: #C19A6B !important; /* Karamel Roti */
        color: #4B2C20 !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2) !important;
        font-weight: 700 !important;
    }

    .nav-link i {
        color: #D2B48C !important;
        width: 1.2rem !important;
        font-size: 1.1rem !important;
        margin-right: 10px !important;
        text-align: center;
    }

    .nav-item.active .nav-link i {
        color: #4B2C20 !important;
    }

    .sidebar-divider {
        margin: 1rem 1.2rem !important;
        border-top: 1px solid rgba(210, 180, 140, 0.1) !important;
    }
</style>

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
    
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= ($this->session->userdata('role_id') == 1) ? base_url('admin') : base_url('user'); ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-bread-slice"></i>
        </div>
        <div class="sidebar-brand-text mx-2 text-left">
            <span class="brand-title-top">BAKERY</span>
            <span class="brand-title-bottom">MARKETING</span>
        </div>
    </a>

    <?php
    $role_id = $this->session->userdata('role_id');
    $queryMenu = "SELECT `user_menu`.`id`, `menu` 
                  FROM `user_menu` 
                  JOIN `user_access_menu` ON `user_menu`.`id` = `user_access_menu`.`menu_id` 
                  WHERE `user_access_menu`.`role_id` = $role_id 
                  ORDER BY `user_access_menu`.`menu_id` ASC";
    $menu = $this->db->query($queryMenu)->result_array();
    ?>

    <?php foreach ($menu as $m) : ?>
        <div class="sidebar-heading">
            <?php 
                if ($role_id == 1) { 
                    if ($m['menu'] == 'User') echo "OPERASIONAL";
                    elseif ($m['menu'] == 'Menu') echo "PRODUK";
                    elseif ($m['menu'] == 'Admin') echo "UTAMA";
                    else echo strtoupper($m['menu']);
                } else { 
                    echo ($m['menu'] == 'User') ? "MENU UTAMA" : "INFO AKUN";
                }
            ?>
        </div>

        <?php
        $menuId = $m['id'];
        $querySubMenu = "SELECT * FROM `user_sub_menu` 
                         WHERE `menu_id` = $menuId 
                         AND `is_active` = 1 
                         ORDER BY `id` ASC";
        $subMenu = $this->db->query($querySubMenu)->result_array();
        ?>

        <?php foreach ($subMenu as $sm) : ?>
            <?php 
                if ($role_id == 1 && in_array($sm['title'], [
                    'Beranda', 'Katalog Roti', 'Keranjang Belanja', 
                    'Riwayat Belanja', 'My Profile', 'Edit Profile', 'Change Password'
                ])) continue;

                if ($role_id == 2 && in_array($sm['title'], [
                    'My Profile', 'Edit Profile', 'Change Password', 'Pesanan Online'
                ])) continue;

                $url_menu = base_url($sm['url']); 
            ?>
            <li class="nav-item <?= ($title == $sm['title'] || ($title == 'Selamat Datang' && $sm['title'] == 'Beranda')) ? 'active' : ''; ?>">
                <a class="nav-link" href="<?= $url_menu; ?>">
                    <i class="<?= $sm['icon']; ?>"></i>
                    <span class="font-weight-bold" style="font-size: 0.85rem;"><?= $sm['title']; ?></span>
                </a>
            </li>
        <?php endforeach; ?>
        
        <hr class="sidebar-divider">
    <?php endforeach; ?>

    <li class="nav-item mt-auto mb-3">
        <a class="nav-link" href="<?= base_url('auth/logout'); ?>" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt" style="color: #E9967A !important;"></i>
            <span style="color: #E9967A !important; font-weight: 700; font-size: 0.85rem;">Logout</span>
        </a>
    </li>
</ul>