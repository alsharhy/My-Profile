<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مطور ويب احترافي | هكتُـور</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style-index.css">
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
  <header>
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
            <img src="myphoto.jpg" alt="هكـتُور">
          </div>
        </div>
        <div class="hero-text">
          <h1>الشارحي <span>هكـتُور</span></h1>
          <div class="title">مطور ويب احترافي</div>
          <p>أنا مطور ويب متخصص في إنشاء تطبيقات ويب حديثة وسريعة الاستجابة. أعمل مع أحدث التقنيات لتقديم حلول رقمية مبتكرة.</p>
          <div class="hero-brief">
            <p>أمتلك خبرة 2 سنوات في تطوير الويب، تخصصت في React وNode.js. أسعى لخلق تجارب مستخدم استثنائية مع أفضل ممارسات البرمجة.</p>
          </div>
          <a href="#contact" class="btn">تواصل معي <i class="fas fa-arrow-left"></i></a>
        </div>
        
      </div>
    </div>
              <!-- قسم المعلومات الشخصية -->
          <div class="personal-info-grid">
            <div class="personal-info-item">
              <div class="personal-info-icon">
                <i class="fas fa-user"></i>
              </div>
              <div class="personal-info-content">
                <h4>الاسم الكامل</h4>
                <p>ضيف الله الشارحي</p>
              </div>
            </div>
            
            <div class="personal-info-item">
              <div class="personal-info-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div class="personal-info-content">
                <h4>المدينة</h4>
                <p>الرياض، السعودية</p>
              </div>
            </div>
            
            <div class="personal-info-item">
              <div class="personal-info-icon">
                <i class="fas fa-graduation-cap"></i>
              </div>
              <div class="personal-info-content">
                <h4>التعليم</h4>
                <p>بكالوريوس علوم الحاسب</p>
              </div>
            </div>
            
            <div class="personal-info-item">
              <div class="personal-info-icon">
                <i class="fas fa-briefcase"></i>
              </div>
              <div class="personal-info-content">
                <h4>الخبرة</h4>
                <p>5 سنوات في تطوير الويب</p>
              </div>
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
        </div>
      </div>
    </div>
  </section>

 <!-- مؤهلاتي - تم تعديلها لتبدو مثل المشاريع -->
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
        <?php
        $result = mysqli_query($conn, "SELECT * FROM skills");
        while ($row = mysqli_fetch_assoc($result)) {
          echo '<div class="skill-category">';
          echo '<h3><i class="fas fa-check-circle"></i> ' . $row['skill_category'] . '</h3>';
          echo '<div class="skill-item">';
          echo '<div class="skill-info"><span>' . $row['skill_name'] . '</span><span>' . $row['skill_level'] . '%</span></div>';
          echo '<div class="skill-bar"><div class="skill-progress" style="width: ' . $row['skill_level'] . '%;"></div></div>';
          echo '</div></div>';
        }
        ?>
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


      <div class="social-links">
        <a href="#" class="social-link whatsapp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="social-link facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="social-link telegram"><i class="fab fa-telegram"></i></a>
        <a href="#" class="social-link instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" class="social-link threads"><i class="fab fa-threads"></i></a>
      </div>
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
    document.getElementById('current-year').textContent = new Date().getFullYear();
    document.getElementById('dashboardToggle').addEventListener('click', () => {
      window.location.href = 'login.php';
    });
  </script>

</body>

</html>