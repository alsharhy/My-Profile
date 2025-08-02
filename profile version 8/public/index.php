<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مطور ويب احترافي | هكتُـور</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
  <style>
    @font-face {
      font-family: 'GE_SS_Two_Medium';
      src: url('fonts/GE_SS_Two_Medium.otf') format('truetype');
      font-weight: normal;
      font-style: normal;
    }

    :root {
      --primary-color: #2563eb;
      --secondary-color: #1e40af;
      --accent-color: #f59e0b;
      --light-color: #f8fafc;
      --dark-color: #0f172a;
      --gray-color: #64748b;
      --transition: all 0.3s ease;
      --primary: #2563eb;
      --light: #f8fafc;
      --light-gray: #e2e8f0;
      --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      --radius: 12px;
      --glass: rgba(30, 41, 59, 0.6);
      --glass-border: rgba(255, 255, 255, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'GE_SS_Two_Medium', sans-serif;
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      color: var(--light-color);
      line-height: 1.6;
      overflow-x: hidden;
      background-attachment: fixed;
      background-size: cover;
      position: relative;
    }

    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at center, rgba(37, 99, 235, 0.05) 0%, rgba(15, 23, 42, 0) 70%);
      z-index: -1;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* الترويسة */
    header {
      background: rgba(15, 23, 42, 0.95);
      backdrop-filter: blur(10px);
      padding: 15px 0;
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      border-bottom: 1px solid rgba(37, 99, 235, 0.3);
      transition: var(--transition);
    }

    header.scrolled {
      padding: 10px 0;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--accent-color);
      display: flex;
      align-items: center;
      transition: var(--transition);
    }

    .logo i {
      margin-left: 10px;
    }

    .nav-links {
      display: flex;
      list-style: none;
    }

    .nav-links li {
      margin-left: 20px;
      position: relative;
    }

    .nav-links a {
      color: var(--light-color);
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      padding: 8px 12px;
      border-radius: 5px;
      display: block;
      font-size: 1.1rem;
      position: relative;
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      bottom: 0;
      right: 0;
      width: 0;
      height: 2px;
      background: var(--accent-color);
      transition: var(--transition);
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
      width: 100%;
      left: 0;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: var(--accent-color);
    }

    /* القسم الرئيسي */
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      padding: 150px 0 50px;
      position: relative;
      overflow: hidden;
    }

    .hero-content {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      gap: 40px;
    }

    .hero-text {
      flex: 1;
      position: relative;
      z-index: 2;
    }

    .hero-image {
      flex: 1;
      display: flex;
      justify-content: center;
      position: relative;
      z-index: 2;
    }

    .profile-img {
      width: 350px;
      height: 350px;
      border-radius: 50%;
      border: 5px solid var(--primary-color);
      overflow: hidden;
      position: relative;
      box-shadow: 0 10px 30px rgba(37, 99, 235, 0.4);
      animation: float 6s ease-in-out infinite;
    }

    .profile-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .profile-img:hover img {
      transform: scale(1.05);
    }

    .hero-text h1 {
      font-size: 3.5rem;
      margin-bottom: 20px;
      line-height: 1.2;
      animation: fadeInDown 1s ease;
    }

    .hero-text h1 span {
      color: var(--accent-color);
      display: block;
    }

    .title {
      font-size: 1.8rem;
      color: var(--accent-color);
      margin-bottom: 30px;
      position: relative;
      display: inline-block;
      padding-bottom: 10px;
      animation: fadeInLeft 1s ease;
    }

    .title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 3px;
      background: var(--primary-color);
      border-radius: 2px;
    }

    .hero-brief {
      background: var(--glass);
      padding: 25px;
      border-radius: 15px;
      border-left: 4px solid var(--accent-color);
      margin-top: 20px;
      backdrop-filter: blur(10px);
      border: 1px solid var(--glass-border);
      animation: fadeInUp 1s ease;
    }

    .btn {
      display: inline-block;
      padding: 12px 24px;
      background: var(--primary-color);
      color: white;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
      border: 2px solid var(--primary-color);
      margin-top: 20px;
      font-size: 1.1rem;
      position: relative;
      overflow: hidden;
      z-index: 1;
      animation: fadeIn 1.5s ease;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 0;
      height: 100%;
      background: rgba(255, 255, 255, 0.1);
      transition: width 0.5s ease;
      z-index: -1;
    }

    .btn:hover {
      background: transparent;
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(37, 99, 235, 0.4);
    }

    .btn:hover::before {
      width: 100%;
    }

    .dashboard-toggle {
      position: fixed;
      bottom: 30px;
      right: 30px;
      z-index: 1000;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: var(--primary-color);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      cursor: pointer;
      box-shadow: 0 5px 15px rgba(37, 99, 235, 0.5);
      transition: var(--transition);
      animation: pulse 2s infinite;
    }

    .dashboard-toggle:hover {
      background: var(--secondary-color);
      transform: scale(1.1) rotate(15deg);
      animation: none;
    }

    /* قسم المعلومات الشخصية */
    .personal-info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 50px;
      animation: fadeInUp 1.2s ease;
    }

    .personal-info-item {
      background: var(--glass);
      backdrop-filter: blur(10px);
      border: 1px solid var(--glass-border);
      border-radius: 15px;
      padding: 20px;
      display: flex;
      align-items: center;
      gap: 15px;
      transition: var(--transition);
    }

    .personal-info-item:hover {
      transform: translateY(-5px);
      background: rgba(37, 99, 235, 0.2);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .personal-info-icon {
      width: 60px;
      height: 60px;
      background: rgba(37, 99, 235, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: var(--accent-color);
    }

    .personal-info-content h4 {
      color: var(--accent-color);
      margin-bottom: 5px;
    }

    /* الأقسام */
    section {
      padding: 100px 0;
      position: relative;
    }

    .section-title {
      text-align: center;
      margin-bottom: 60px;
      position: relative;
    }

    .section-title h2 {
      font-size: 2.5rem;
      display: inline-block;
      padding-bottom: 15px;
      position: relative;
    }

    .section-title h2::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: var(--accent-color);
      border-radius: 2px;
    }

    /* نبذة عني */
    .about-content {
      display: flex;
      gap: 50px;
      align-items: center;
      background: var(--glass);
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 20px;
      border: 1px solid var(--glass-border);
      animation: fadeInUp 0.8s ease;
    }

    .about-text {
      flex: 1;
    }

    .about-text h3 {
      font-size: 1.8rem;
      margin-bottom: 20px;
      color: var(--accent-color);
      position: relative;
      padding-bottom: 10px;
    }

    .about-text h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background: var(--primary-color);
      border-radius: 2px;
    }

    /* مشاريعي ومؤهلاتي */
    .projects-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
    }

    .project-card {
      background: var(--glass);
      border-radius: 15px;
      overflow: hidden;
      transition: var(--transition);
      position: relative;
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(10px);
      transform: translateY(20px);
      opacity: 0;
      animation: fadeInUp 0.6s forwards;
    }

    .project-card.visible {
      transform: translateY(0);
      opacity: 1;
    }

    .project-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .project-image {
      height: 200px;
      overflow: hidden;
    }

    .project-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .project-card:hover .project-image img {
      transform: scale(1.1);
    }

    .project-content {
      padding: 20px;
    }

    .project-content h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: var(--accent-color);
    }

    .project-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 15px;
    }

    .project-tag {
      background: rgba(37, 99, 235, 0.2);
      color: var(--light-color);
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 0.9rem;
      transition: var(--transition);
    }

    .project-tag:hover {
      background: rgba(37, 99, 235, 0.4);
      transform: translateY(-2px);
    }

    /* طموحاتي */
    .aspirations-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
    }

    .aspiration-item {
      background: var(--glass);
      padding: 25px;
      border-radius: 15px;
      display: flex;
      align-items: flex-start;
      gap: 20px;
      transition: var(--transition);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(10px);
      transform: translateY(20px);
      opacity: 0;
      animation: fadeInUp 0.6s forwards;
    }

    .aspiration-item.visible {
      transform: translateY(0);
      opacity: 1;
    }

    .aspiration-item:hover {
      transform: translateY(-5px);
      background: rgba(37, 99, 235, 0.2);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .aspiration-icon {
      font-size: 2rem;
      color: var(--accent-color);
      min-width: 50px;
      display: flex;
      justify-content: center;
    }

    .aspiration-item div h4 {
      font-size: 1.4rem;
      margin-bottom: 10px;
    }

    /* المهارات */
    .skills-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .skill-category {
      background: var(--glass);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      transition: var(--transition);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(10px);
      transform: translateY(20px);
      opacity: 0;
      animation: fadeInUp 0.6s forwards;
    }

    .skill-category.visible {
      transform: translateY(0);
      opacity: 1;
    }

    .skill-category:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .skill-category h3 {
      font-size: 1.5rem;
      margin-bottom: 25px;
      color: var(--accent-color);
      display: flex;
      align-items: center;
    }

    .skill-category h3 i {
      margin-left: 10px;
    }

    .skill-item {
      margin-bottom: 25px;
    }

    .skill-info {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
    }

    .skill-bar {
      height: 12px;
      background: rgba(100, 116, 139, 0.2);
      border-radius: 10px;
      overflow: hidden;
    }

    .skill-progress {
      height: 100%;
      background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
      border-radius: 10px;
      position: relative;
    }

    .skill-progress::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.01));
    }

    /* التواصل */
    .contact-container {
      display: flex;
      gap: 50px;
      margin-top: 50px;
    }

    .contact-info {
      flex: 1;
      background: var(--glass);
      padding: 30px;
      border-radius: 15px;
      border-left: 4px solid var(--accent-color);
      backdrop-filter: blur(10px);
      border: 1px solid var(--glass-border);
    }

    .contact-info h3 {
      color: var(--accent-color);
      margin-bottom: 20px;
      font-size: 1.8rem;
    }

    .contact-item {
      display: flex;
      align-items: center;
      margin-bottom: 25px;
      gap: 20px;
    }

    .contact-icon {
      width: 60px;
      height: 60px;
      background: rgba(37, 99, 235, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: var(--accent-color);
    }

    .social-links {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 40px;
    }

    .social-link {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--glass);
      color: white;
      font-size: 1.8rem;
      transition: var(--transition);
      text-decoration: none;
      border: 2px solid transparent;
      backdrop-filter: blur(10px);
    }

    .social-link:hover {
      transform: translateY(-10px);
      border-color: var(--accent-color);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .social-link.whatsapp:hover {
      background: #25D366;
    }

    .social-link.facebook:hover {
      background: #1877F2;
    }

    .social-link.telegram:hover {
      background: #0088CC;
    }

    .social-link.instagram:hover {
      background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
    }

    .social-link.threads:hover {
      background: #000000;
    }

    .form-contact {
      margin-top: 20px;
      background: var(--glass);
      padding: 40px;
      border-radius: 20px;
      box-shadow: var(--shadow);
      width: 100%;
      backdrop-filter: blur(10px);
      border: 1px solid var(--glass-border);
    }

    .form-control {
      width: 100%;
      padding: 15px;
      margin-bottom: 20px;
      border: 2px solid var(--light-gray);
      border-radius: 10px;
      font-family: 'GE_SS_Two_Medium', sans-serif;
      font-size: 1rem;
      transition: var(--transition);
      background: rgba(255, 255, 255, 0.05);
      color: var(--light-color);
    }

    .form-control:focus {
      border-color: var(--primary);
      outline: none;
      background: rgba(255, 255, 255, 0.1);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
    }

    textarea.form-control {
      min-height: 150px;
      resize: vertical;
    }

    .btn-submit {
      padding: 12px 24px;
      border-radius: 10px;
      text-decoration: none;
      font-size: 1rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.3s ease;
      background: var(--primary-color);
      color: white;
      border: 2px solid var(--primary-color);
      font-family: 'GE_SS_Two_Medium', sans-serif;
      cursor: pointer;
      width: 100%;
      font-weight: 600;
    }

    .btn-submit:hover {
      background: var(--secondary-color);
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
    }

    /* الفوتر */
    footer {
      background: rgba(15, 23, 42, 0.9);
      padding: 30px 0;
      text-align: center;
      margin-top: 50px;
      border-top: 1px solid rgba(37, 99, 235, 0.3);
      border-radius: 10px 10px 0px 0px;
      position: relative;
    }

    /* التأثيرات */
    @keyframes float {
      0% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-20px);
      }

      100% {
        transform: translateY(0px);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInLeft {
      from {
        opacity: 0;
        transform: translateX(-30px);
      }

      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes pulse {
      0% {
        box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.7);
      }

      70% {
        box-shadow: 0 0 0 15px rgba(37, 99, 235, 0);
      }

      100% {
        box-shadow: 0 0 0 0 rgba(37, 99, 235, 0);
      }
    }

    /* التكيف مع الشاشات الصغيرة */
    @media (max-width: 992px) {
      .hero-content {
        flex-direction: column-reverse;
        text-align: center;
      }

      .hero-text {
        margin-top: 50px;
      }

      .about-content {
        flex-direction: column;
      }

      .profile-img {
        width: 280px;
        height: 280px;
      }

      .hero-text h1 {
        font-size: 2.8rem;
      }

      .contact-container {
        flex-direction: column;
      }
    }

    @media (max-width: 768px) {
      .nav-links {
        display: none;
      }

      .section-title h2 {
        font-size: 2rem;
      }

      .hero-text h1 {
        font-size: 2.2rem;
      }

      .title {
        font-size: 1.4rem;
      }

      .mobile-menu-btn {
        display: block;
        font-size: 1.8rem;
        color: white;
        background: none;
        border: none;
        cursor: pointer;
      }
    }
  </style>
</head>

<body>

    <?php
  include 'db_connect.php';

  $ip = $_SERVER['REMOTE_ADDR'];
  $page = $_SERVER['REQUEST_URI'];
  $now = date('Y-m-d H:i:s');
  $sql = "INSERT INTO site_visits (ip_address, visit_time, page) VALUES ('$ip', '$now', '$page')";
  mysqli_query($conn, $sql);
  // إشعار زيارات (اختياري)
  // $notif = "👀 زيارة صفحة $page من $ip";
  // $conn->query("INSERT INTO notifications (title, message) VALUES ('زيارة موقع', '$notif')");

  ?>
  <!-- الترويسة -->
  <header id="header">
    <div class="container">
      <nav>
        <div class="logo">
          <i class="fas fa-code"></i>
          <span>هكـتُور</span>
        </div>
        <ul class="nav-links">
          <li><a href="#home" class="active">الرئيسية</a></li>
          <li><a href="#about">نبذة عني</a></li>
          <li><a href="#qualifications">مؤهلاتي</a></li>
          <li><a href="#aspirations">طموحاتي</a></li>
          <li><a href="#projects">مشاريعي</a></li>
          <li><a href="#skills">المهارات</a></li>
          <li><a href="#contact">التواصل</a></li>
        </ul>
        <button class="mobile-menu-btn">
          <i class="fas fa-bars"></i>
        </button>
      </nav>
    </div>
  </header>

  <!-- القسم الرئيسي -->
  <section class="hero" id="home">
    <div class="container">
      <div class="hero-content">
        <div class="hero-image">
          <div class="profile-img">
            <?php
  $query = "SELECT * FROM information ORDER BY created_at DESC LIMIT 1";
  $result = mysqli_query($conn, $query);
  if ($row = mysqli_fetch_assoc($result)) {
            echo '<img src="../uploads/image/' . $row['image'] . '" alt="الصورة الشخصية">'; 
  }
  ?>

          </div>
        </div>
        <div class="hero-text">
          <h1>الشارحي <span>هكـتُور</span></h1>
          <div class="title">مطور ويب احترافي</div>
          <p>أنا مطور ويب متخصص في إنشاء تطبيقات ويب حديثة وسريعة الاستجابة. أعمل مع أحدث التقنيات لتقديم حلول رقمية مبتكرة.</p>
          <div class="hero-brief">
            <p>أمتلك خبرة 5 سنوات في تطوير الويب، تخصصت في React وNode.js. أسعى لخلق تجارب مستخدم استثنائية مع أفضل ممارسات البرمجة.</p>
          </div>
          <a href="#contact" class="btn">تواصل معي <i class="fas fa-arrow-left"></i></a>
        </div>
      </div>
    </div>

    <!-- قسم المعلومات الشخصية -->
    <div class="container">
      <div class="personal-info-grid">
  <?php
  $query = "SELECT * FROM information ORDER BY created_at DESC LIMIT 1";
  $result = mysqli_query($conn, $query);
  if ($row = mysqli_fetch_assoc($result)) {
  ?>
    <div class="personal-info-item">
      <div class="personal-info-icon">
        <i class="fas fa-user"></i>
      </div>
      <div class="personal-info-content">
        <h4>الاسم الكامل</h4>
        <p><?= $row['name'] ?></p>
      </div>
    </div>

    <div class="personal-info-item">
      <div class="personal-info-icon">
        <i class="fas fa-map-marker-alt"></i>
      </div>
      <div class="personal-info-content">
        <h4>الهاتف</h4>
        <p><?= $row['phone'] ?></p>
      </div>
    </div>

    

    <div class="personal-info-item">
      <div class="personal-info-icon">
        <i class="fas fa-envelope"></i>
      </div>
      <div class="personal-info-content">
        <h4>البريد الإلكتروني</h4>
        <p><?= $row['email'] ?></p>
      </div>
    </div>

    <div class="personal-info-item">
      <div class="personal-info-icon">
        <i class="fas fa-map"></i>
      </div>
      <div class="personal-info-content">
        <h4>العنوان</h4>
        <p><?= $row['address'] ?></p>
      </div>
    </div>

    <div class="personal-info-item">
      <div class="personal-info-icon">
        <i class="fas fa-map"></i>
      </div>
      <div class="personal-info-content">
        <h4>تاريخ الميلاد</h4>
        <p><?= $row['birthdate'] ?></p>
      </div>
    </div>
  <?php
  } else {
    echo "<p>لا توجد معلومات متاحة</p>";
  }
  ?>
</div>
    </div>
  </section>

  <!-- نبذة عني -->
  <section id="about">
    <div class="container">
      <div class="section-title">
        <h2>نبذة عني</h2>
      </div>
      <div class="about-content">
        <div class="about-text">
          <h3>من أنا؟</h3>
          <p>أنا ضيف الله الشارحي، مطور ويب شغوف بالتقنية. أتمتع بخبرة في تطوير مواقع وتطبيقات ويب متكاملة وحلول فعّالة.</p>
          <h3>رؤيتي</h3>
          <p>أسعى لإنشاء حلول رقمية تواكب العصر وتترك أثراً إيجابياً في المجتمع.</p>
          <h3>مبادئي</h3>
          <p>الجودة، الإبداع، الالتزام بالمواعيد، والاهتمام بأدق التفاصيل هي أساس عملي في كل مشروع.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- مؤهلاتي   -->
  <section id="qualifications">
    <div class="container">
      <div class="section-title">
        <h2>مؤهلاتي</h2>
      </div>
      <div class="projects-grid">
        <?php
        // هذا القسم سيعرض المؤهلات بنفس تنسيق المشاريع
        $result = mysqli_query($conn, "SELECT * FROM qualifications");
        while ($row = mysqli_fetch_assoc($result)) {
          echo '<div class="project-card">';
          echo '<div class="project-image">';
          echo '<img src="../uploads/qualification/' . $row['image'] . '" alt="' . $row['qualification_title'] . '">';
          echo '</div>';
          echo '<div class="project-content">';
          echo '<h3>' . $row['qualification_title'] . '</h3>';
          echo '<p>' . $row['qualification_description'] . '</p>';
          // إضافة وسوم للمؤهلات إذا كانت متاحة
          if (!empty($row['qualification_tags'])) {
            echo '<div class="project-tags">';
            $tags = explode(',', $row['qualification_tags']);
            foreach ($tags as $tag) {
              echo '<span class="project-tag">' . trim($tag) . '</span>';
            }
            echo '</div>';
          }
          echo '</div></div>';
        }
        ?>
      </div>
    </div>
  </section>

  <!-- طموحاتي -->
  <section id="aspirations">
    <div class="container">
      <div class="section-title">
        <h2>طموحاتي</h2>
      </div>
      <div class="aspirations-content">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM ambitions");
        while ($row = mysqli_fetch_assoc($result)) {
          echo '<div class="aspiration-item">';
          echo '<div class="aspiration-icon"><i class="' . $row['icon_url'] . '"></i></div>';
          echo '<div>';
          echo '<h4>' . $row['ambitions_title'] . '</h4>';
          echo '<p>' . $row['ambitions_description'] . '</p>';
          echo '</div></div>';
        }
        ?>
      </div>
    </div>
  </section>

<!-- مشاريعي - تم إصلاح مشكلة الوسوم -->
  <section id="projects">
    <div class="container">
      <div class="section-title">
        <h2>مشاريعي</h2>
      </div>
      <div class="projects-grid">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM projects ORDER BY created_at DESC");
        while ($row = mysqli_fetch_assoc($result)) {
          echo '<div class="project-card">';
          echo '<div class="project-image">';
          echo '<img src="../uploads/project/' . $row['image'] . '" alt="' . $row['project_title'] . '">';
          echo '</div>';
          echo '<div class="project-content">';
          echo '<h3>' . $row['project_title'] . '</h3>';
          echo '<p>' . $row['project_description'] . '</p>';
          // إصلاح مشكلة الوسوم هنا
          if (!empty($row['project_tags'])) {
            echo '<div class="project-tags">';
            $tags = explode(',', $row['project_tags']);
            foreach ($tags as $tag) {
              echo '<span class="project-tag">' . trim($tag) . '</span>';
            }
            echo '</div>';
          }
          echo '</div></div>';
        }
        ?>
      </div>
    </div>
  </section>

  <!-- المهارات -->
  <section id="skills">
    <div class="container">
      <div class="section-title">
        <h2>المهارات</h2>
      </div>
      <div class="skills-container">
        <div class="skill-category">
          <h3><i class="fas fa-laptop-code"></i> تطوير الواجهة الأمامية</h3>
          <div class="skill-item">
            <div class="skill-info"><span>HTML5 & CSS3</span><span>95%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 95%;"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-info"><span>JavaScript</span><span>90%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 90%;"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-info"><span>React.js</span><span>85%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 85%;"></div>
            </div>
          </div>
        </div>

        <div class="skill-category">
          <h3><i class="fas fa-server"></i> تطوير الواجهة الخلفية</h3>
          <div class="skill-item">
            <div class="skill-info"><span>Node.js</span><span>88%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 88%;"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-info"><span>PHP</span><span>80%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 80%;"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-info"><span>Python</span><span>75%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 75%;"></div>
            </div>
          </div>
        </div>

        <div class="skill-category">
          <h3><i class="fas fa-database"></i> قواعد البيانات</h3>
          <div class="skill-item">
            <div class="skill-info"><span>MySQL</span><span>85%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 85%;"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-info"><span>MongoDB</span><span>80%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 80%;"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-info"><span>Firebase</span><span>75%</span></div>
            <div class="skill-bar">
              <div class="skill-progress" style="width: 75%;"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- التواصل -->
  <section id="contact">
    <div class="container">
      <div class="section-title">
        <h2>التواصل</h2>
      </div>
      <div class="contact-container">
        <div class="contact-info">
          <h3>بيانات التواصل</h3>
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
            <div>
              <h4>البريد</h4>
              <p>hacktore@example.com</p>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-phone"></i></div>
            <div>
              <h4>الهاتف</h4>
              <p>+966 50 123 4567</p>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div>
              <h4>الموقع</h4>
              <p>الرياض، السعودية</p>
            </div>
          </div>
        </div>

        <div class="form-contact-info">
          <form action="../messages_contact/send_message.php" method="POST" class="form-contact">
          <input type="text" name="name" class="form-control" placeholder="الاسم" required>
          <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required>
          <input type="text" name="subject" class="form-control" placeholder="الموضوع" required>
          <textarea name="message" class="form-control" placeholder="رسالتك" required></textarea>
          <div class="btn-group">
            <button type="submit" class="btn-submit">إرسال</button>
          </div>
        </form>
        </div>
      </div>


      <?php
// جلب أحدث روابط من جدول constant
$query_links = "SELECT * FROM contact ORDER BY created_at DESC LIMIT 1";
$result_links = mysqli_query($conn, $query_links);
if ($row_links = mysqli_fetch_assoc($result_links)) {
?>
  <div class="social-links">
    <a href="<?= $row_links['whatsapp_url'] ?>" class="social-link whatsapp" target="_blank"><i class="fab fa-whatsapp"></i></a>
    <a href="<?= $row_links['facebook_url'] ?>" class="social-link facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
    <a href="<?= $row_links['telegram_url'] ?>" class="social-link telegram" target="_blank"><i class="fab fa-telegram"></i></a>
    <a href="<?= $row_links['instagram_url'] ?>" class="social-link instagram" target="_blank"><i class="fab fa-instagram"></i></a>
    <a href="<?= $row_links['threads_url'] ?>" class="social-link threads" target="_blank"><i class="fab fa-threads"></i></a>
  </div>
<?php
} else {
  echo "<p>لا توجد روابط متاحة</p>";
}
?>
     </div>
  </section>

  <!-- الفوتر -->
  <footer>
    <div class="container">
      <p>جميع الحقوق محفوظة &copy; <span id="current-year"></span> | تصميم وتطوير هكـتُور</p>
    </div>
  </footer>

  <!-- زر فتح لوحة التحكم -->
  <div class="dashboard-toggle" id="dashboardToggle">
    <i class="fas fa-cog"></i>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // تحديث سنة حقوق النشر
      document.getElementById('current-year').textContent = new Date().getFullYear();

      // التمرير السلس للروابط
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            window.scrollTo({
              top: target.offsetTop - 70,
              behavior: 'smooth'
            });
          }
        });
      });

      // تغيير لون الترويسة عند التمرير
      window.addEventListener('scroll', function() {
        const header = document.getElementById('header');
        if (window.scrollY > 100) {
          header.classList.add('scrolled');
        } else {
          header.classList.remove('scrolled');
        }
      });

      // ظهور العناصر عند التمرير
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
          }
        });
      }, {
        threshold: 0.1
      });

      document.querySelectorAll('.project-card, .aspiration-item, .skill-category').forEach(item => {
        observer.observe(item);
      });

      // فتح لوحة التحكم
      document.getElementById('dashboardToggle').addEventListener('click', () => {
        window.location.href = 'login.php';
      });
    });
  </script>
</body>

</html>