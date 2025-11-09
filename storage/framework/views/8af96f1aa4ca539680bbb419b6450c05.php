<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'EvenTIfy - Event Teknologi Informasi'); ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-content">
                <!-- Logo -->
                <a href="<?php echo e(route('home')); ?>" class="navbar-brand">
                    <i class="fas fa-calendar-alt"></i>
                    <span>EvenTIfy</span>
                </a>

                <!-- Hamburger Menu (Mobile) -->
                <button class="navbar-toggler" id="navbarToggler">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <!-- Navigation Links -->
                <div class="navbar-menu" id="navbarMenu">
                    <ul class="navbar-nav">
                        <li><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Beranda</a></li>
                        <li><a href="<?php echo e(route('seminar')); ?>" class="<?php echo e(request()->get('type') == 'seminar' ? 'active' : ''); ?>">Seminar</a></li>
                        <li><a href="<?php echo e(route('workshop')); ?>" class="<?php echo e(request()->get('type') == 'workshop' ? 'active' : ''); ?>">Workshop</a></li>
                        <li><a href="<?php echo e(route('pelatihan')); ?>" class="<?php echo e(request()->get('type') == 'pelatihan' ? 'active' : ''); ?>">Pelatihan</a></li>
                    </ul>

                    <div class="navbar-actions">
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->user()->isPenyelenggara()): ?>
                                <a href="<?php echo e(route('events.create')); ?>" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Upload Event
                                </a>
                            <?php endif; ?>
                            
                            <div class="user-menu">
                                <button class="user-menu-toggle" id="userMenuToggle">
                                    <i class="fas fa-user-circle"></i>
                                    <span><?php echo e(auth()->user()->name); ?></span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="user-menu-dropdown" id="userMenuDropdown">
                                    <div class="user-info">
                                        <strong><?php echo e(auth()->user()->name); ?></strong>
                                        <small><?php echo e(ucfirst(auth()->user()->role)); ?></small>
                                    </div>
                                    <hr>
                                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-outline">Login</a>
                            <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Daftar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <div class="container">
                <i class="fas fa-check-circle"></i>
                <?php echo e(session('success')); ?>

                <button class="alert-close">&times;</button>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-error">
            <div class="container">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo e(session('error')); ?>

                <button class="alert-close">&times;</button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-calendar-alt"></i> EvenTIfy</h3>
                    <p>Platform untuk menemukan dan mengikuti event Teknologi Informasi terbaik.</p>
                </div>
                <div class="footer-section">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="<?php echo e(route('home')); ?>">Beranda</a></li>
                        <li><a href="<?php echo e(route('seminar')); ?>">Seminar</a></li>
                        <li><a href="<?php echo e(route('workshop')); ?>">Workshop</a></li>
                        <li><a href="<?php echo e(route('pelatihan')); ?>">Pelatihan</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> info@eventify.com</li>
                        <li><i class="fas fa-phone"></i> +62 123 4567 890</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 EvenTIfy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="<?php echo e(asset('js/main.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH /var/www/html/resources/views/layouts/app.blade.php ENDPATH**/ ?>