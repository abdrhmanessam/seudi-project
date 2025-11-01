<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الجمعية</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #A8C45B;
            --secondary-color: #00C4CC;
            --accent-color: #579192;
            --dark-color: #2C3E50;
            --light-color: #f8f9fa;
            --text-color: #333;
            --text-light: #6c757d;
            --border-color: #e9ecef;
            --bg-color: #f5f7fa;
            --card-shadow: 0 4px 12px rgba(0,0,0,0.08);
            --hover-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg-color);
            color: var(--text-color);
            direction: rtl;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .header-text h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .header-text p {
            font-size: 14px;
            opacity: 0.9;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.15);
            padding: 8px 15px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .user-info:hover {
            background: rgba(255,255,255,0.25);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 18px;
            font-weight: bold;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 15px;
        }

        .user-role {
            font-size: 12px;
            opacity: 0.8;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        /* Dashboard Content */
        .dashboard {
            padding: 40px 0;
        }

        .dashboard-header {
            margin-bottom: 30px;
        }

        .dashboard-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
        }

        .dashboard-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            right: 0;
            width: 60px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        .dashboard-subtitle {
            color: var(--text-light);
            font-size: 16px;
        }

        /* Stats Section */
        .stats-section {
            margin-bottom: 40px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-card:nth-child(1) .stat-icon {
            background: var(--primary-color);
        }

        .stat-card:nth-child(2) .stat-icon {
            background: var(--secondary-color);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: var(--accent-color);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: var(--dark-color);
        }

        .stat-content {
            flex: 1;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-light);
        }

        /* Main Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .dashboard-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header i {
            font-size: 22px;
        }

        .card-header h3 {
            font-size: 18px;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
        }

        .card-list {
            list-style: none;
        }

        .card-list li {
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .card-list li:last-child {
            border-bottom: none;
        }

        .card-list li:hover {
            color: var(--primary-color);
            padding-right: 5px;
        }

        .card-list li i {
            color: var(--primary-color);
            width: 20px;
            text-align: center;
        }

        .card-footer {
            padding: 15px 20px;
            background: var(--light-color);
            text-align: center;
        }

        .view-all {
            color: var(--primary-color);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .view-all:hover {
            gap: 12px;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .action-btn {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .action-btn:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-5px);
            border-color: var(--primary-color);
        }

        .action-btn i {
            font-size: 24px;
        }

        .action-text {
            font-size: 14px;
            font-weight: 600;
        }

        /* Footer */
        footer {
            background: var(--dark-color);
            color: white;
            padding: 30px 0;
            margin-top: 60px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-logo i {
            font-size: 24px;
            color: var(--primary-color);
        }

        .footer-text {
            font-size: 14px;
            opacity: 0.8;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .dashboard-grid {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .user-section {
                width: 100%;
                justify-content: space-between;
            }

            .dashboard-title {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-actions {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo-section">
                    <div class="logo">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <div class="header-text">
                        <h1>لوحة تحكم الجمعية</h1>
                        <p>نظام إدارة الجمعية الخيرية</p>
                    </div>
                </div>
                <div class="user-section">
                    <div class="user-info">
                        <div class="user-avatar">م</div>
                        <div class="user-details">
                            <div class="user-name">محمد أحمد</div>
                            <div class="user-role">مدير النظام</div>
                        </div>
                    </div>
                    <button class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        تسجيل الخروج
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Dashboard Content -->
    <section class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h2 class="dashboard-title">لوحة التحكم الرئيسية</h2>
                <p class="dashboard-subtitle">مرحباً بك في نظام إدارة الجمعية الخيرية</p>
            </div>

            <!-- Stats Section -->
            <div class="stats-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">1,248</div>
                            <div class="stat-label">المستفيدين</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">542</div>
                            <div class="stat-label">المتطوعين</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">36</div>
                            <div class="stat-label">المشاريع النشطة</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-donate"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">1.2M</div>
                            <div class="stat-label">ريال تبرعات</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Dashboard Grid -->
            <div class="dashboard-grid">
                <!-- عن الجمعية -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <i class="fas fa-building-columns"></i>
                        <h3>عن الجمعية</h3>
                    </div>
                    <div class="card-footer">
                        <a href="about.php" class="view-all">
                            عرض الكل <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>
                </div>

                <!-- البرامج -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <i class="fas fa-clipboard-list"></i>
                        <h3>البرامج</h3>
                    </div>

                    <div class="card-footer">
                        <a href="programs.php" class="view-all">
                            عرض الكل <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>
                </div>

                <!-- الفرق التطوعية -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <i class="fas fa-people-group"></i>
                        <h3>الفرق التطوعية</h3>
                    </div>
                    <div class="card-footer">
                        <a href="volunteer_teams.php" class="view-all">
                            عرض الكل <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>
                </div>

                <!-- المركز الإعلامي -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <i class="fas fa-newspaper"></i>
                        <h3>المركز الإعلامي</h3>
                    </div>

                    <div class="card-footer">
                        <a href="media.php" class="view-all">
                            عرض الكل <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="#" class="action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span class="action-text">إضافة مستفيد</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fas fa-file-invoice"></i>
                    <span class="action-text">إنشاء تقرير</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fas fa-bullhorn"></i>
                    <span class="action-text">إعلان جديد</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fas fa-calendar-plus"></i>
                    <span class="action-text">حدث قادم</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fas fa-cog"></i>
                    <span class="action-text">الإعدادات</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fas fa-question-circle"></i>
                    <span class="action-text">المساعدة</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <i class="fas fa-hands-helping"></i>
                    <span>جمعية خيرية</span>
                </div>
                <div class="footer-text">
                    © <?php echo date('Y'); ?> جميع الحقوق محفوظة - لوحة التحكم الإدارية
                </div>
            </div>
        </div>
    </footer>

    <script>
        // إضافة تأثيرات تفاعلية بسيطة
        document.addEventListener('DOMContentLoaded', function() {
            // تأثيرات للبطاقات عند التمرير
            const cards = document.querySelectorAll('.dashboard-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });
            
            cards.forEach(card => {
                card.style.opacity = 0;
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
            
            // تأثيرات للإحصائيات
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(stat => {
                const originalValue = stat.textContent;
                stat.textContent = '0';
                
                setTimeout(() => {
                    let current = 0;
                    const target = parseInt(originalValue.replace(/,/g, ''));
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            stat.textContent = originalValue;
                            clearInterval(timer);
                        } else {
                            stat.textContent = Math.floor(current).toLocaleString();
                        }
                    }, 30);
                }, 500);
            });
        });
    </script>
</body>
</html>