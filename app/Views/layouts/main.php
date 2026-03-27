<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'SMIS - Cambridge' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* 1. RESET & BASE SCROLLING */
        html, body {
            height: auto !important;
            min-height: 100%;
            overflow-x: hidden;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        /* 2. SIDEBAR STYLING */
        .sidebar { 
            background: #0d47a1; 
            color: white; 
            z-index: 1045;
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        /* Desktop Sidebar (Fixed Left) */
        @media (min-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: 250px;
                height: 100vh;
                overflow-y: auto;
            }
            .main-content {
                margin-left: 250px;
                width: calc(100% - 250px);
            }
            .mobile-header { display: none; }
        }

        /* Mobile Sidebar (Slide-in) */
        @media (max-width: 767.98px) {
            .sidebar {
                position: fixed;
                left: -280px; /* Hidden */
                width: 280px;
                height: 100vh;
                top: 0;
            }
            .sidebar.show {
                left: 0;
            }
            .main-content {
                width: 100%;
                margin-left: 0;
            }
        }

        /* 3. NAVIGATION ELEMENTS */
        .nav-link { 
            color: #e3f2fd; 
            padding: 0.8rem 1rem; 
            border-radius: 5px; 
            margin-bottom: 2px; 
            display: flex; 
            align-items: center; 
            text-decoration: none;
        }
        .nav-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-link.active { background: rgba(255,255,255,0.2); font-weight: bold; color: #fff; }
        
        /* Submenu Styling */
        .submenu .nav-link {
            padding-left: 2.5rem;
            font-size: 0.9rem;
            background: rgba(0,0,0,0.1);
        }

        .nav-header { 
            font-size: 0.7rem; 
            letter-spacing: 0.08rem; 
            font-weight: 700; 
            color: rgba(255,255,255,0.5); 
            padding: 1.5rem 0 0.5rem 1rem; 
            text-transform: uppercase; 
        }

        /* 4. CONTENT AREA & OVERLAY */
        .main-content { 
            min-height: 100vh;
            display: block;
            position: relative;
            padding-bottom: 100px; /* Space for footer/scroll margin */
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
        }
        .sidebar-overlay.show { display: block; }

        hr { border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0; }
    </style>
</head>
<body>

<header class="mobile-header navbar navbar-dark bg-primary sticky-top shadow-sm px-3 d-md-none">
    <span class="navbar-brand fw-bold">SMIS SaaS</span>
    <button class="btn btn-primary border-0" type="button" onclick="toggleSidebar()">
        <i class="bi bi-list fs-2"></i>
    </button>
</header>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="container-fluid">
    <div class="row">
        <nav class="sidebar p-3" id="mainSidebar">
            <div class="d-flex align-items-center justify-content-between py-3 mb-3 border-bottom">
                <h4 class="mb-0 text-white fw-bold">SMIS SaaS</h4>
                <button class="btn btn-link text-white d-md-none p-0" onclick="toggleSidebar()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <div class="text-center mb-4 bg-black bg-opacity-10 p-3 rounded">
                <small class="text-white-50">Logged in as:</small><br>
                <strong class="text-white"><?= session()->get('full_name') ?></strong>
                <div class="mt-2">
                    <span class="badge bg-light text-primary text-uppercase" style="font-size: 0.6rem;">
                        <?= session()->get('role') ?>
                    </span>
                </div>
            </div>
            
            <ul class="nav flex-column mb-5">
                <li class="nav-item">
                    <?php 
                        $role = session()->get('role');
                        $dashboard_url = match($role) {
                            'superadmin' => 'superadmin/dashboard',
                            'schooladmin' => 'schooladmin/dashboard',
                            'clerk' => 'clerk',
                            'teacher' => 'teacher/dashboard',
                            default => 'dashboard'
                        };
                    ?>
                    <a class="nav-link <?= url_is('*dashboard') || url_is('clerk') ? 'active' : '' ?>" href="<?= base_url($dashboard_url) ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>

                <?php if($role == 'schooladmin'): ?>
                    <div class="nav-header">Academic Setup</div>
                    <a class="nav-link <?= url_is('*academic-years*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/academic-years') ?>"><i class="bi bi-calendar-check me-2"></i> Academic Years</a>
                    <a class="nav-link <?= url_is('*terms*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/terms') ?>"><i class="bi bi-clock-history me-2"></i> Manage Terms</a>
                    <a class="nav-link <?= url_is('*classes*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/classes') ?>"><i class="bi bi-door-open me-2"></i> Classes</a>
                    <a class="nav-link <?= url_is('*subjects*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/subjects') ?>"><i class="bi bi-journal-text me-2"></i> Subjects</a>

                    <div class="nav-header">Exams & Assessment</div>
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#examMenu" aria-expanded="false">
                        <i class="bi bi-file-earmark-ruled me-2"></i> 
                        <span>Cambridge Rules</span>
                        <i class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= url_is('*blueprints*') ? 'show' : '' ?>" id="examMenu">
                        <ul class="nav flex-column submenu">
                            <li class="nav-item">
                                <a class="nav-link <?= url_is('*blueprints*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/blueprints') ?>">
                                    <i class="bi bi-pencil-square me-2"></i> Setup Blueprints
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="nav-header">Human Resources</div>
                    <a class="nav-link <?= url_is('*users*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/users') ?>"><i class="bi bi-person-gear me-2"></i> Manage Staff</a>
                    <a class="nav-link <?= url_is('*teachers*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/teachers') ?>"><i class="bi bi-person-workspace me-2"></i> Teachers</a>
                <?php endif; ?>

                <?php if(in_array($role, ['clerk', 'schooladmin'])): ?>
                    <div class="nav-header">Registrar Office</div>
                    <a class="nav-link <?= url_is('*addStudent*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/addStudent') ?>"><i class="bi bi-person-plus me-2"></i> Admit Student</a>
                    <a class="nav-link <?= url_is('*students*') ? 'active' : '' ?>" href="<?= base_url('schooladmin/students') ?>"><i class="bi bi-people me-2"></i> Class Lists</a>
                <?php endif; ?>

                <hr>
                
                <li class="nav-item">
                    <a class="nav-link text-warning" href="<?= base_url('logout') ?>">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <main class="main-content px-md-4 py-3">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h1 class="h3 fw-bold text-dark mb-0"><?= $title ?? 'Dashboard' ?></h1>
                <?php if(isset($current_term)): ?>
                    <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-info-circle me-1"></i> Active: <?= $current_term ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
            
            <div class="py-5"></div>
        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('mainSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>