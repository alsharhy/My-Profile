<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة التحكم | هكـتُور</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      /* ألوان الوضع النهاري */
      --primary-color: #4361ee;
      --secondary-color: #3a0ca3;
      --accent-color: #f72585;
      --light-color: #ffffff;
      --dark-color: #14213d;
      --gray-color: #8d99ae;
      --card-bg: rgba(255, 255, 255, 0.95);
      --sidebar-bg: #3a0ca3;
      --sidebar-hover: #4361ee;
      --border-color: rgba(0, 0, 0, 0.1);
      --text-color: #14213d;
      --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s ease;
      --success: #2ecc71;
      --warning: #f39c12;
      --danger: #e74c3c;
    }

    /* ألوان الوضع الليلي */
    [data-theme="dark"] {
      --primary-color: #4895ef;
      --secondary-color: #3f37c9;
      --accent-color: #f72585;
      --light-color: #f8f9fa;
      --dark-color: #03071e;
      --gray-color: #adb5bd;
      --card-bg: rgba(30, 33, 58, 0.95);
      --sidebar-bg: #1d1e42;
      --sidebar-hover: #2d2d5a;
      --border-color: rgba(255, 255, 255, 0.1);
      --text-color: #f8f9fa;
      --shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Tajawal', sans-serif;
      background: linear-gradient(135deg, #0c1a32 0%, #1a2b4d 100%);
      color: var(--text-color);
      line-height: 1.6;
      overflow-x: hidden;
      min-height: 100vh;
      transition: var(--transition);
      background-color: var(--dark-color);
      background-image: radial-gradient(circle at top right, rgba(58, 12, 163, 0.2), transparent 20%),
        radial-gradient(circle at bottom left, rgba(67, 97, 238, 0.2), transparent 20%);
    }

    .dashboard-wrapper {
      display: flex;
      min-height: 100vh;
    }

    /* الشريط الجانبي */
    .sidebar {
      width: 280px;
      background: var(--sidebar-bg);
      color: white;
      padding: 25px 0;
      transition: var(--transition);
      box-shadow: var(--shadow);
      z-index: 100;
      overflow-y: auto;
    }

    .sidebar-header {
      padding: 0 25px 25px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      margin-bottom: 20px;
    }

    .sidebar-header h2 {
      display: flex;
      align-items: center;
      gap: 15px;
      font-size: 1.6rem;
      color: var(--accent-color);
    }

    .sidebar-menu {
      list-style: none;
      padding: 0 15px;
    }

    .sidebar-menu li {
      margin-bottom: 5px;
    }

    .sidebar-menu a {
      display: flex;
      align-items: center;
      padding: 15px 20px;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      border-radius: 10px;
      transition: var(--transition);
      font-weight: 500;
      gap: 15px;
    }

    .sidebar-menu a:hover,
    .sidebar-menu a.active {
      background: var(--sidebar-hover);
      color: white;
      transform: translateX(-5px);
    }

    .sidebar-menu a i {
      font-size: 1.2rem;
      width: 24px;
      text-align: center;
    }

    .sidebar-footer {
      padding: 25px;
      margin-top: auto;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* المحتوى الرئيسي */
    .main-content {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
    }

    /* شريط التبويب العلوي */
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
      background: var(--card-bg);
      padding: 20px 30px;
      border-radius: 15px;
      box-shadow: var(--shadow);
      border: 1px solid var(--border-color);
    }

    .welcome-message h1 {
      font-size: 1.8rem;
      color: var(--primary-color);
      margin-bottom: 5px;
    }

    .welcome-message p {
      color: var(--gray-color);
    }

    .top-actions {
      display: flex;
      gap: 15px;
      align-items: center;
    }

    .theme-toggle {
      background: var(--primary-color);
      color: white;
      border: none;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      transition: var(--transition);
    }

    .theme-toggle:hover {
      background: var(--secondary-color);
      transform: rotate(30deg);
    }

    .notification-bell {
      position: relative;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      color: var(--text-color);
      cursor: pointer;
      transition: var(--transition);
    }

    .notification-bell:hover {
      background: var(--primary-color);
      color: white;
    }

    .notification-count {
      position: absolute;
      top: -5px;
      left: -5px;
      background: var(--accent-color);
      color: white;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.8rem;
      font-weight: bold;
    }

    .user-profile {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 8px 15px;
      background: var(--card-bg);
      border-radius: 30px;
      border: 1px solid var(--border-color);
      cursor: pointer;
      transition: var(--transition);
    }

    .user-profile:hover {
      background: var(--primary-color);
      color: white;
    }

    .user-profile img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
    }

    /* بطاقات لوحة التحكم */
    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }

    .dashboard-card {
      background: var(--card-bg);
      border-radius: 20px;
      padding: 30px;
      box-shadow: var(--shadow);
      border: 1px solid var(--border-color);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .dashboard-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .dashboard-card::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--accent-color), var(--primary-color));
    }

    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 25px;
    }

    .card-header h3 {
      font-size: 1.4rem;
      color: var(--primary-color);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .card-icon {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.8rem;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 10px;
      font-weight: 500;
      color: var(--text-color);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .form-control {
      width: 100%;
      padding: 15px;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      background: rgba(0, 0, 0, 0.05);
      color: var(--text-color);
      font-family: 'Tajawal', sans-serif;
      font-size: 1rem;
      transition: var(--transition);
    }

    .form-control:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.3);
      background: rgba(67, 97, 238, 0.05);
    }

    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }

    .form-row {
      display: flex;
      gap: 20px;
      margin-bottom: 15px;
    }

    .form-row .form-group {
      flex: 1;
      margin-bottom: 0;
    }

    .btn-group {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 25px;
    }

    .btn {
      padding: 14px 28px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-family: 'Tajawal', sans-serif;
      border: none;
    }

    .btn-primary {
      background: var(--primary-color);
      color: white;
    }

    .btn-primary:hover {
      background: var(--secondary-color);
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
    }

    .btn-secondary {
      background: rgba(0, 0, 0, 0.05);
      color: var(--text-color);
      border: 1px solid var(--border-color);
    }

    .btn-secondary:hover {
      background: rgba(0, 0, 0, 0.1);
      transform: translateY(-3px);
    }

    .notification-alert {
      position: fixed;
      top: 30px;
      left: 30px;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 18px 30px;
      border-radius: 15px;
      box-shadow: var(--shadow);
      display: flex;
      align-items: center;
      gap: 15px;
      z-index: 3000;
      animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .stat-card {
      background: var(--card-bg);
      border-radius: 15px;
      padding: 20px;
      box-shadow: var(--shadow);
      border: 1px solid var(--border-color);
      transition: var(--transition);
    }

    .stat-card:hover {
      transform: translateY(-5px);
    }

    .stat-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 15px;
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .bg-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
    }

    .bg-success {
      background: linear-gradient(135deg, var(--success), #27ae60);
      color: white;
    }

    .bg-warning {
      background: linear-gradient(135deg, var(--warning), #e67e22);
      color: white;
    }

    .bg-danger {
      background: linear-gradient(135deg, var(--danger), #c0392b);
      color: white;
    }

    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .stat-label {
      color: var(--gray-color);
      font-size: 0.9rem;
    }

    /* التصميم المتجاوب */
    @media (max-width: 1100px) {
      .dashboard-grid {
        grid-template-columns: 1fr;
      }
      
      .sidebar {
        width: 90px;
      }
      
      .sidebar .menu-text, .sidebar-header h2 span {
        display: none;
      }
      
      .sidebar-header {
        padding: 20px 15px;
        text-align: center;
      }
      
      .sidebar-menu a {
        justify-content: center;
        padding: 20px 15px;
      }
      
      .sidebar-menu a i {
        font-size: 1.5rem;
      }
      
      .sidebar-footer {
        padding: 15px;
      }
    }

    @media (max-width: 768px) {
      .form-row {
        flex-direction: column;
        gap: 15px;
      }
      
      .top-bar {
        flex-direction: column;
        gap: 20px;
        text-align: center;
      }
      
      .top-actions {
        width: 100%;
        justify-content: center;
      }
      
      .user-profile .user-name {
        display: none;
      }
    }

    @media (max-width: 480px) {
      .btn-group {
        flex-direction: column;
      }
      
      .btn {
        width: 100%;
      }
    }
  </style>
</head>

<body>
  <!-- لوحة التحكم الجديدة -->
  <div class="dashboard-wrapper">
    <!-- الشريط الجانبي -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <h2><i class="fas fa-cogs"></i> <span>هكـتُور</span></h2>
      </div>
      
      <ul class="sidebar-menu">
        <li>
          <a href="#" class="active">
            <i class="fas fa-home"></i>
            <span class="menu-text">الرئيسية</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-bell"></i>
            <span class="menu-text">الإشعارات</span>
            <span class="notification-bubble">5</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-inbox"></i>
            <span class="menu-text">صندوق الوارد</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-paper-plane"></i>
            <span class="menu-text">إرسال إشعارات</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-chart-line"></i>
            <span class="menu-text">الزوار</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-newspaper"></i>
            <span class="menu-text">المقالات</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-info-circle"></i>
            <span class="menu-text">المعلومات</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-project-diagram"></i>
            <span class="menu-text">المشاريع</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-graduation-cap"></i>
            <span class="menu-text">المؤهلات</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="fas fa-rocket"></i>
            <span class="menu-text">الطموحات</span>
          </a>
        </li>
      </ul>
      
      <div class="sidebar-footer">
        <button class="btn btn-primary" style="width:100%">
          <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
        </button>
      </div>
    </aside>
    
    <!-- المحتوى الرئيسي -->
    <main class="main-content">
      <!-- شريط التبويب العلوي -->
      <div class="top-bar">
        <div class="welcome-message">
          <h1>مرحباً بك، أحمد!</h1>
          <p>لوحة تحكم إدارة المحتوى والبيانات</p>
        </div>
        
        <div class="top-actions">
          <button class="theme-toggle" id="themeToggle">
            <i class="fas fa-moon"></i>
          </button>
          
          <div class="notification-bell">
            <i class="fas fa-bell"></i>
            <span class="notification-count">3</span>
          </div>
          
          <div class="user-profile">
            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User">
            <span class="user-name">أحمد محمود</span>
          </div>
        </div>
      </div>
      
      <!-- إحصائيات سريعة -->
      <div class="card-grid">
        <div class="stat-card">
          <div class="stat-header">
            <div class="stat-icon bg-primary">
              <i class="fas fa-bell"></i>
            </div>
          </div>
          <div class="stat-value">12</div>
          <div class="stat-label">إشعارات جديدة</div>
        </div>
        
        <div class="stat-card">
          <div class="stat-header">
            <div class="stat-icon bg-success">
              <i class="fas fa-envelope"></i>
            </div>
          </div>
          <div class="stat-value">24</div>
          <div class="stat-label">رسائل جديدة</div>
        </div>
        
        <div class="stat-card">
          <div class="stat-header">
            <div class="stat-icon bg-warning">
              <i class="fas fa-users"></i>
            </div>
          </div>
          <div class="stat-value">1,542</div>
          <div class="stat-label">الزوار اليوم</div>
        </div>
        
        <div class="stat-card">
          <div class="stat-header">
            <div class="stat-icon bg-danger">
              <i class="fas fa-project-diagram"></i>
            </div>
          </div>
          <div class="stat-value">8</div>
          <div class="stat-label">مشاريع نشطة</div>
        </div>
      </div>
      
      <!-- شبكة لوحة التحكم -->
      <div class="dashboard-grid">
        <!-- إدارة المعلومات الشخصية -->
        <div class="dashboard-card">
          <div class="card-header">
            <h3><i class="fas fa-user-circle"></i> إدارة المعلومات الشخصية</h3>
            <div class="card-icon">
              <i class="fas fa-user"></i>
            </div>
          </div>
          
          <form id="projectForm" action="../information/information.php" method="POST" enctype="multipart/form-data">
            <div class="form-row">
              <div class="form-group">
                <label for="name"><i class="fas fa-user"></i> الاسم الكامل</label>
                <input type="text" id="name" name="name" class="form-control" required>
              </div>
              <div class="form-group">
                <label for="image"><i class="fas fa-image"></i> الصورة الشخصية</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
              </div>
            </div>
            
            <div class="form-row">
              <div class="form-group">
                <label for="phone"><i class="fas fa-phone"></i> رقم الهاتف</label>
                <input type="number" id="phone" name="phone" class="form-control" required>
              </div>
              <div class="form-group">
                <label for="address"><i class="fas fa-map-marker-alt"></i> العنوان</label>
                <input type="text" id="address" name="address" class="form-control" required>
              </div>
            </div>
            
            <div class="form-group">
              <label for="email"><i class="fas fa-envelope"></i> البريد الالكتروني</label>
              <input type="text" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="btn-group">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة المعلومات
              </button>
              <a href="../project/list_projects.php" class="btn btn-secondary">
                <i class="fas fa-eye"></i> عرض المشاريع
              </a>
            </div>
          </form>
        </div>

  
        <!-- إدارة المشاريع -->
        <div class="dashboard-card">
          <div class="card-header">
            <h3><i class="fas fa-project-diagram"></i> إدارة المشاريع</h3>
            <div class="card-icon">
              <i class="fas fa-folder"></i>
            </div>
          </div>
          
          <form id="projectForm" action="../project/add_project.php" method="POST" enctype="multipart/form-data">
            <div class="form-row">
              <div class="form-group">
                <label for="projectTitle"><i class="fas fa-heading"></i> عنوان المشروع</label>
                <input type="text" id="projectTitle" name="project_title" class="form-control" placeholder="أدخل عنوان المشروع">
              </div>
              <div class="form-group">
                <label for="image"><i class="fas fa-image"></i> صورة البوست (اختياري)</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
              </div>
            </div>
            
            <div class="form-group">
              <label for="projectDescription"><i class="fas fa-align-left"></i> وصف المشروع</label>
              <textarea id="projectDescription" name="project_description" class="form-control" placeholder="أدخل وصف المشروع"></textarea>
            </div>
            
            <div class="form-group">
              <label for="projectTags"><i class="fas fa-tags"></i> وسوم المشروع (مفصولة بفاصلة)</label>
              <input type="text" id="projectTags" name="project_tags" class="form-control" placeholder="مثال: React, Node.js, MongoDB">
            </div>
            
            <div class="btn-group">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة مشروع
              </button>
              <a href="../project/list_projects.php" class="btn btn-secondary">
                <i class="fas fa-eye"></i> عرض المشاريع
              </a>
            </div>
          </form>
        </div>

        <!-- إدارة المؤهلات -->
        <div class="dashboard-card">
          <div class="card-header">
            <h3><i class="fas fa-graduation-cap"></i> إدارة المؤهلات</h3>
            <div class="card-icon">
              <i class="fas fa-graduation-cap"></i>
            </div>
          </div>
          
          <form id="qualificationForm" action="../qualifications/add_qualifications.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
              <label for="qualificationTitle"><i class="fas fa-heading"></i> عنوان المؤهل</label>
              <input type="text" id="qualificationTitle" name="qualification_title" class="form-control" placeholder="أدخل عنوان المؤهل">
            </div>

            <div class="form-group">
              <label for="image"><i class="fas fa-image"></i> صورة المؤهل (اختياري)</label>
              <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
              <label for="qualificationDescription"><i class="fas fa-align-left"></i> وصف المؤهل</label>
              <input type="text" id="qualificationDescription" name="qualification_description" class="form-control" placeholder="أدخل وصف المؤهل"></input>
            </div>
            
            <div class="btn-group">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة مؤهل
              </button>
              <a href="../qualifications/list_qualification.php" class="btn btn-secondary">
                <i class="fas fa-eye"></i> عرض المؤهلات
              </a>
            </div>
          </form>
        </div>

        <!-- إدارة الطموحات -->
        <div class="dashboard-card">
          <div class="card-header">
            <h3><i class="fas fa-rocket"></i> إدارة الطموحات</h3>
            <div class="card-icon">
              <i class="fas fa-rocket"></i>
            </div>
          </div>
          
          <form id="aspirationForm" action="../ambition/add_ambition.php" method="POST">
            <div class="form-group">
              <label for="aspirationTitle"><i class="fas fa-heading"></i> عنوان الطموح</label>
              <input type="text" id="aspirationTitle" name="ambitions_title" class="form-control" placeholder="أدخل عنوان الطموح">
            </div>
            
            <div class="form-group">
              <label for="aspirationDescription"><i class="fas fa-align-left"></i> وصف الطموح</label>
              <input type="text" id="aspirationDescription" name="ambitions_description" class="form-control" placeholder="أدخل وصف الطموح"></input>
            </div>
            
            <div class="form-group">
              <label for="aspirationIcon"><i class="fas fa-icons"></i> أيقونة الطموح (اختياري)</label>
              <select id="aspirationIcon" name="icon_url" class="form-control">
                <option value="fas fa-rocket">صاروخ</option>
                <option value="fas fa-globe">كرة أرضية</option>
                <option value="fas fa-graduation-cap">قبعة تخرج</option>
                <option value="fas fa-lightbulb">فكرة</option>
                <option value="fas fa-chart-line">نمو</option>
              </select>
            </div>
            
            <div class="btn-group">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة طموح
              </button>
              <a href="../ambition/list_ambition.php" class="btn btn-secondary">
                <i class="fas fa-eye"></i> عرض الطموحات
              </a>
            </div>
          </form>
        </div>

        <!-- إدارة المستخدمين -->
        <div class="dashboard-card">
          <div class="card-header">
            <h3><i class="fas fa-users-cog"></i> إدارة المستخدمين</h3>
            <div class="card-icon">
              <i class="fas fa-users"></i>
            </div>
          </div>
          
          <h4><i class="fas fa-key"></i> تغيير كلمة المرور</h4>
          <form id="changePasswordForm" action="../users/change_password.php" method="POST">
            <div class="form-group">
              <label for="username"><i class="fas fa-user"></i> اسم المستخدم</label>
              <input type="text" id="username" name="username" class="form-control" placeholder="أدخل اسم المستخدم">
            </div>
            
            <div class="form-row">
              <div class="form-group">
                <label for="old_password"><i class="fas fa-lock"></i> كلمة المرور الحالية</label>
                <input type="password" id="old_password" name="old_password" class="form-control" placeholder="أدخل كلمة المرور الحالية">
              </div>
              <div class="form-group">
                <label for="new_password"><i class="fas fa-key"></i> كلمة المرور الجديدة</label>
                <input type="password" id="new_password" name="new_password" class="form-control" placeholder="أدخل كلمة المرور الجديدة">
              </div>
            </div>
            
            <div class="form-group">
              <label for="confirm_password"><i class="fas fa-check-circle"></i> تأكيد كلمة المرور الجديدة</label>
              <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="أكد كلمة المرور الجديدة">
            </div>
            
            <div class="btn-group">
              <button type="submit" class="btn btn-primary" name="change">
                <i class="fas fa-key"></i> تغيير كلمة المرور
              </button>
            </div>
          </form>

          <!-- إضافة مستخدم جديد -->
          <h4><i class="fas fa-user-plus"></i> إضافة مستخدم جديد</h4>
          <form id="addUserForm" action="../users/add_user.php" method="POST">
            <div class="form-row">
              <div class="form-group">
                <label for="newUsername"><i class="fas fa-user"></i> اسم المستخدم</label>
                <input type="text" id="newUsername" name="newUsername" class="form-control" placeholder="أدخل اسم مستخدم جديد">
              </div>
              <div class="form-group">
                <label for="newUserPassword"><i class="fas fa-lock"></i> كلمة المرور</label>
                <input type="password" id="newUserPassword" name="newUserPassword" class="form-control" placeholder="أدخل كلمة المرور">
              </div>
            </div>
            
            <div class="btn-group">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> إضافة مستخدم
              </button>
              <a href="../users/list_users.php" class="btn btn-secondary">
                <i class="fas fa-eye"></i> عرض المستخدمين
              </a>
            </div>
          </form>

           <!-- إضافة معلومات التواصل -->
          <h4><i class="fas fa-address-book"></i> إضافة معلومات التواصل</h4>
          <form id="addUserForm" action="../contact/add_contact.php" method="POST">
            <div class="form-row">
              <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> الايميل</label>
                <input type="text" id="email" name="email" class="form-control" placeholder="أدخل الايميل">
              </div>
              <div class="form-group">
                <label for="phone"><i class="fas fa-phone"></i> رقم الهاتف</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="أدخل رقم الهاتف">
              </div>
            </div>
            
            <div class="form-group">
              <label for="location"><i class="fas fa-map-marker-alt"></i> الموقع</label>
              <input type="text" id="location" name="location" class="form-control" placeholder="أدخل الموقع">
            </div>
            
            <div class="form-row">
              <div class="form-group">
                <label for="instagram_url"><i class="fab fa-instagram"></i> رابط انستجرام</label>
                <input type="text" id="instagram_url" name="instagram_url" class="form-control" placeholder="أدخل رابط انستجرام">
              </div>
              
              <div class="form-group">
                <label for="telegram_url"><i class="fab fa-telegram"></i> رابط تلجرام</label>
                <input type="text" id="telegram_url" name="telegram_url" class="form-control" placeholder="أدخل رابط تلجرام">
              </div>
            </div>
            
            <div class="form-group">
              <label for="facebook_url"><i class="fab fa-facebook"></i> رابط فيسبوك</label>
              <input type="text" id="facebook_url" name="facebook_url" class="form-control" placeholder="أدخل رابط فيسبوك">
            </div>
            
               <div class="form-group">
              <label for="twitter_url"><i class="fab fa-twitter"></i> رابط تويتر</label>
              <input type="text" id="twitter_url" name="twitter_url" class="form-control" placeholder="أدخل رابط تويتر">
            </div>
            
            <div class="btn-group">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة معلومات التواصل
              </button>
              <a href="../contact/list_contact.php" class="btn btn-secondary">
                <i class="fas fa-eye"></i> عرض معلومات التواصل
              </a>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>

  <script>
    // التبديل بين الوضع الليلي والنهاري
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;
    
    // التحقق من التفضيل المحفوظ
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
      body.setAttribute('data-theme', savedTheme);
      updateThemeIcon(savedTheme);
    }
    
    themeToggle.addEventListener('click', () => {
      const currentTheme = body.getAttribute('data-theme');
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      
      body.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      updateThemeIcon(newTheme);
    });
    
    function updateThemeIcon(theme) {
      const icon = themeToggle.querySelector('i');
      icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }
    
    // عرض تنبيه الإشعارات الجديدة
    document.addEventListener('DOMContentLoaded', function() {
      const alertElement = document.createElement('div');
      alertElement.className = 'notification-alert';
      alertElement.innerHTML = `
        <i class="fas fa-bell"></i>
        <span>لديك 3 إشعارات جديدة</span>
      `;
      document.body.appendChild(alertElement);
      
      // إخفاء التنبيه بعد 5 ثوان
      setTimeout(() => {
        alertElement.style.opacity = '0';
        alertElement.style.transform = 'translateY(-20px)';
        
        setTimeout(() => {
          alertElement.remove();
        }, 500);
      }, 5000);
    });
    
    // تحريك البطاقات عند التمرير
    const cards = document.querySelectorAll('.dashboard-card, .stat-card');
    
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
      card.style.transform = 'translateY(30px)';
      card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      observer.observe(card);
    });
  </script>
</body>
</html>