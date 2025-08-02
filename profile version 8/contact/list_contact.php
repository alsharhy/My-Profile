<?php
include '../public/db_connect.php';
$result = mysqli_query($conn, "SELECT * FROM contact");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>قائمة معلومات التواصل</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style-list_contact.php.css">
</head>
<body>

<div class="contacts-container">
  <div class="contacts-header">
    <h2><i class="fas fa-address-book"></i> قائمة معلومات التواصل</h2>
  </div>
  
  <div class="contacts-controls">
    <div class="search-box">
      <input type="text" placeholder="ابحث في معلومات التواصل...">
      <button><i class="fas fa-search"></i></button>
    </div>
  </div>
  
  <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="contacts-grid">
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="contact-card">
          <div class="contact-id">ID: <?= $row['id'] ?></div>
          
          <div class="contact-header">
            <div class="contact-icon">
              <i class="fas fa-address-card"></i>
            </div>
            <div class="contact-title">
              <div class="contact-name">معلومات التواصل</div>
            </div>
          </div>
          
          <div class="contact-details">
            <div class="detail-item">
              <div class="detail-icon email-icon">
                <i class="fas fa-envelope"></i>
              </div>
              <div class="detail-content">
                <div class="detail-label">البريد الإلكتروني</div>
                <div class="detail-value">
                  <a href="mailto:<?= htmlspecialchars($row['email']) ?>">
                    <?= htmlspecialchars($row['email']) ?>
                  </a>
                </div>
              </div>
            </div>
            
            <div class="detail-item">
              <div class="detail-icon phone-icon">
                <i class="fas fa-phone"></i>
              </div>
              <div class="detail-content">
                <div class="detail-label">رقم الهاتف</div>
                <div class="detail-value">
                  <a href="tel:<?= htmlspecialchars($row['phone']) ?>">
                    <?= htmlspecialchars($row['phone']) ?>
                  </a>
                </div>
              </div>
            </div>
            
            <div class="detail-item">
              <div class="detail-icon location-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div class="detail-content">
                <div class="detail-label">الموقع</div>
                <div class="detail-value"><?= htmlspecialchars($row['location']) ?></div>
              </div>
            </div>

            <div class="detail-item">
              <div class="detail-icon location-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div class="detail-content">
                <div class="detail-label">حساب فيسبوك</div>
                <div class="detail-value"><?= htmlspecialchars($row['facebook_url']) ?></div>
              </div>
            </div>

            <div class="detail-item">
              <div class="detail-icon location-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div class="detail-content">
                <div class="detail-label">حساب تلجرام</div>
                <div class="detail-value"><?= htmlspecialchars($row['telegram_url']) ?></div>
              </div>
            </div>

            <div class="detail-item">
              <div class="detail-icon location-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div class="detail-content">
                <div class="detail-label">حساب انستجرام</div>
                <div class="detail-value"><?= htmlspecialchars($row['instagram_url']) ?></div>
              </div>
            </div>



          </div>
          
          <div class="social-links">
            <?php if (!empty($row['instagram_url'])): ?>
              <a href="<?= htmlspecialchars($row['instagram_url']) ?>" 
                 class="social-link instagram-link"
                 target="_blank"
                 data-tooltip="<?= htmlspecialchars($row['instagram_url']) ?>">
                <i class="fab fa-instagram"></i>
              </a>
            <?php endif; ?>
            
            <?php if (!empty($row['telegram_url'])): ?>
              <a href="<?= htmlspecialchars($row['telegram_url']) ?>" 
                 class="social-link telegram-link"
                 target="_blank"
                 data-tooltip="<?= htmlspecialchars($row['telegram_url']) ?>">
                <i class="fab fa-telegram"></i>
              </a>
            <?php endif; ?>
            
            <?php if (!empty($row['facebook_url'])): ?>
              <a href="<?= htmlspecialchars($row['facebook_url']) ?>" 
                 class="social-link facebook-link"
                 target="_blank"
                 data-tooltip="<?= htmlspecialchars($row['facebook_url']) ?>">
                <i class="fab fa-facebook"></i>
              </a>
            <?php endif; ?>
          </div>
          
          <div class="contact-actions">
            <a href="edit_contact.php?id=<?= $row['id'] ?>" class="action-btn edit-btn">
              <i class="fas fa-edit"></i> تعديل
            </a>
            <a href="delete_contact.php?id=<?= $row['id'] ?>" class="action-btn delete-btn">
              <i class="fas fa-trash"></i> حذف
            </a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="empty-contacts">
      <i class="fas fa-address-book"></i>
      <p>لا توجد معلومات تواصل مسجلة حالياً</p>
    </div>
  <?php endif; ?>
  
  <div class="btn-container">
    <a class="back-btn" href="../public/dashboard.php">
      <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
    </a>
  </div>
</div>

<script>
  // وظيفة البحث في معلومات التواصل
  const searchInput = document.querySelector('.search-box input');
  const contactCards = document.querySelectorAll('.contact-card');
  
  searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    
    contactCards.forEach(card => {
      const content = card.textContent.toLowerCase();
      if (content.includes(searchTerm)) {
        card.style.display = 'block';
      } else {
        card.style.display = 'none';
      }
    });
  });
  
  // تأكيد الحذف
  document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function(e) {
      if (!confirm('هل أنت متأكد أنك تريد حذف معلومات التواصل هذه؟')) {
        e.preventDefault();
      }
    });
  });
</script>

</body>
</html>