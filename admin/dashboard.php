<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireLogin();

// Get statistics
$allMedia = getAllMedia();
$allPrograms = getAllPrograms();

$totalPhotos = count(array_filter($allMedia, function($item) {
    return strpos($item['mimeType'], 'image/') === 0;
}));

$totalVideos = count(array_filter($allMedia, function($item) {
    return strpos($item['mimeType'], 'video/') === 0;
}));

$activePrograms = count(array_filter($allPrograms, function($item) {
    return $item['status'] === 'running';
}));

$recentMedia = getLatestMedia(3);
$recentPrograms = getLatestPrograms(2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - OSIS SMKN 5 Bulukumba</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/admin-navbar.php'; ?>

    <div class="admin-layout">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="admin-header">
                <h1>Dashboard Admin</h1>
                <p>Kelola dokumentasi dan program kerja OSIS</p>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $totalPhotos; ?></h3>
                        <p>Total Foto</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-video"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $totalVideos; ?></h3>
                        <p>Total Video</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $activePrograms; ?></h3>
                        <p>Program Aktif</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon secondary">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo count($allMedia); ?></h3>
                        <p>Total Media</p>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3" style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Aksi Cepat</h2>
                    </div>
                    <div style="padding: 0 24px 24px;">
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <a href="upload.php" class="btn btn-outline" style="display: flex; align-items: center; justify-content: space-between; text-decoration: none;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <i class="fas fa-upload" style="color: var(--primary-color);"></i>
                                    <span>Upload Media Baru</span>
                                </div>
                                <i class="fas fa-chevron-right" style="color: var(--gray-400); font-size: 12px;"></i>
                            </a>
                            
                            <a href="programs.php" class="btn btn-outline" style="display: flex; align-items: center; justify-content: space-between; text-decoration: none;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <i class="fas fa-plus" style="color: var(--secondary-color);"></i>
                                    <span>Tambah Program Kerja</span>
                                </div>
                                <i class="fas fa-chevron-right" style="color: var(--gray-400); font-size: 12px;"></i>
                            </a>
                            
                            <a href="media.php" class="btn btn-outline" style="display: flex; align-items: center; justify-content: space-between; text-decoration: none;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <i class="fas fa-folder-open" style="color: var(--warning-color);"></i>
                                    <span>Kelola Media</span>
                                </div>
                                <i class="fas fa-chevron-right" style="color: var(--gray-400); font-size: 12px;"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Aktivitas Terbaru</h2>
                    </div>
                    <div style="padding: 0 24px 24px;">
                        <?php if (!empty($recentMedia) || !empty($recentPrograms)): ?>
                            <div style="display: flex; flex-direction: column; gap: 16px;">
                                <?php foreach ($recentMedia as $item): ?>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 40px; height: 40px; background-color: rgba(59, 130, 246, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                            <?php if (strpos($item['mimeType'], 'image/') === 0): ?>
                                                <i class="fas fa-image" style="color: var(--primary-color); font-size: 16px;"></i>
                                            <?php else: ?>
                                                <i class="fas fa-video" style="color: var(--primary-color); font-size: 16px;"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div style="flex: 1;">
                                            <p style="font-weight: 600; color: var(--gray-900); margin-bottom: 4px; font-size: 14px;"><?php echo htmlspecialchars($item['title']); ?></p>
                                            <p style="color: var(--gray-500); font-size: 12px;"><?php echo formatDate($item['uploadedAt']); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <?php foreach ($recentPrograms as $program): ?>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 40px; height: 40px; background-color: rgba(16, 185, 129, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-calendar" style="color: var(--secondary-color); font-size: 16px;"></i>
                                        </div>
                                        <div style="flex: 1;">
                                            <p style="font-weight: 600; color: var(--gray-900); margin-bottom: 4px; font-size: 14px;"><?php echo htmlspecialchars($program['name']); ?></p>
                                            <p style="color: var(--gray-500); font-size: 12px;"><?php echo formatDate($program['createdAt']); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px 20px; color: var(--gray-500);">
                                <i class="fas fa-calendar" style="font-size: 2rem; margin-bottom: 12px;"></i>
                                <p style="font-size: 14px; margin-bottom: 4px;">Belum ada aktivitas</p>
                                <p style="font-size: 12px;">Aktivitas akan muncul setelah Anda mulai mengelola konten</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
    // Mobile navbar toggle
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarMenu = document.getElementById('navbarMenu');
    
    if (navbarToggle && navbarMenu) {
        navbarToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!navbarToggle.contains(e.target) && !navbarMenu.contains(e.target)) {
                navbarMenu.classList.remove('active');
            }
        });
    }
    
    // Smooth scrolling for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add loading states to buttons
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                submitBtn.disabled = true;
                
                // Re-enable after 3 seconds (fallback)
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            }
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert, [style*="background-color: rgba(34, 197, 94"], [style*="background-color: rgba(239, 68, 68"]');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });
    
    // Image lazy loading
    const images = document.querySelectorAll('img[loading="lazy"]');
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.src;
                    img.classList.remove('lazy');
                    observer.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
    
    // Add hover effects to cards
    const cards = document.querySelectorAll('.doc-card, .feature-card, .stat-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // File size formatter
    window.formatFileSize = function(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    };
    
    // Initialize tooltips (if any)
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.cssText = `
                position: absolute;
                background: var(--gray-900);
                color: white;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 14px;
                z-index: 1000;
                pointer-events: none;
                opacity: 0;
                transition: opacity 0.3s ease;
            `;
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 8 + 'px';
            
            setTimeout(() => tooltip.style.opacity = '1', 10);
            
            this.addEventListener('mouseleave', function() {
                tooltip.remove();
            }, { once: true });
        });
    });
    
    // Admin sidebar toggle for mobile
    const sidebarToggle = document.querySelector('.admin-sidebar-toggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    
    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('active');
        });
    }
    
    // Add ripple effect to buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                background: rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 0.6s linear;
                pointer-events: none;
            `;
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
    
    // Add CSS for ripple animation
    if (!document.querySelector('#ripple-styles')) {
        const style = document.createElement('style');
        style.id = 'ripple-styles';
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    });

// Utility functions
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 10000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 400px;
    `;
    
    switch (type) {
        case 'success':
            notification.style.backgroundColor = 'var(--success-color)';
            break;
        case 'error':
            notification.style.backgroundColor = 'var(--danger-color)';
            break;
        case 'warning':
            notification.style.backgroundColor = 'var(--warning-color)';
            break;
        default:
            notification.style.backgroundColor = 'var(--primary-color)';
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.style.transform = 'translateX(0)', 10);
    
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

window.showNotification = showNotification;
</script>
</body>
</html>