<?php
include '../public/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $instagram_url = mysqli_real_escape_string($conn, $_POST['instagram_url']);
    $telegram_url = mysqli_real_escape_string($conn, $_POST['telegram_url']);
    $facebook_url = mysqli_real_escape_string($conn, $_POST['facebook_url']);

    $sql = "UPDATE contact SET 
                email='$email', 
                phone='$phone', 
                location='$location',
                instagram_url='$instagram_url', 
                telegram_url='$telegram_url', 
                facebook_url='$facebook_url' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header('Location: list_contact.php');
        exit;
    } else {
        echo "خطأ في التحديث: " . mysqli_error($conn);
    }

    exit;
}

$id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM contact WHERE id=$id");
$contact = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعديل معلومات التواصل</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style-edit_contact.php.css">
</head>
<body>

<div class="contact-container">
  <div class="edit-header">
    <h2><i class="fas fa-address-book"></i> تعديل معلومات التواصل</h2>
  </div>
  
  <form action="" method="POST" class="contact-form">
    <input type="hidden" name="id" value="<?= $contact['id'] ?>">
    
    <div class="contact-grid">
      <div class="form-group">
        <label for="email"><i class="fas fa-envelope"></i> البريد الإلكتروني</label>
        <div class="input-with-icon">
          <i class="fas fa-envelope"></i>
          <input 
            type="email" 
            id="email" 
            name="email" 
            class="form-control" 
            value="<?= htmlspecialchars($contact['email']) ?>" 
            placeholder="أدخل البريد الإلكتروني"
            required
          >
        </div>
      </div>
      
      <div class="form-group">
        <label for="phone"><i class="fas fa-phone"></i> رقم الهاتف</label>
        <div class="input-with-icon">
          <i class="fas fa-phone"></i>
          <input 
            type="text" 
            id="phone" 
            name="phone" 
            class="form-control" 
            value="<?= htmlspecialchars($contact['phone']) ?>" 
            placeholder="أدخل رقم الهاتف"
            required
          >
        </div>
      </div>
      
      <div class="form-group">
        <label for="location"><i class="fas fa-map-marker-alt"></i> الموقع</label>
        <div class="input-with-icon">
          <i class="fas fa-map-marker-alt"></i>
          <input 
            type="text" 
            id="location" 
            name="location" 
            class="form-control" 
            value="<?= htmlspecialchars($contact['location']) ?>" 
            placeholder="أدخل الموقع"
            required
          >
        </div>
      </div>
      
      <div class="form-group">
        <label for="instagram_url"><i class="fab fa-instagram"></i> رابط انستجرام</label>
        <div class="input-with-icon social-input instagram-input">
          <i class="fab fa-instagram"></i>
          <input 
            type="url" 
            id="instagram_url" 
            name="instagram_url" 
            class="form-control" 
            value="<?= htmlspecialchars($contact['instagram_url']) ?>" 
            placeholder="https://instagram.com/username"
          >
        </div>
      </div>
      
      <div class="form-group">
        <label for="telegram_url"><i class="fab fa-telegram"></i> رابط تيليجرام</label>
        <div class="input-with-icon social-input telegram-input">
          <i class="fab fa-telegram"></i>
          <input 
            type="url" 
            id="telegram_url" 
            name="telegram_url" 
            class="form-control" 
            value="<?= htmlspecialchars($contact['telegram_url']) ?>" 
            placeholder="https://t.me/username"
          >
        </div>
      </div>
      
      <div class="form-group">
        <label for="facebook_url"><i class="fab fa-facebook"></i> رابط فيسبوك</label>
        <div class="input-with-icon social-input facebook-input">
          <i class="fab fa-facebook"></i>
          <input 
            type="url" 
            id="facebook_url" 
            name="facebook_url" 
            class="form-control" 
            value="<?= htmlspecialchars($contact['facebook_url']) ?>" 
            placeholder="https://facebook.com/username"
          >
        </div>
      </div>
    </div>
    
    <div class="social-preview">
      <a href="<?= htmlspecialchars($contact['instagram_url']) ?>" class="social-icon instagram-icon" target="_blank">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="<?= htmlspecialchars($contact['telegram_url']) ?>" class="social-icon telegram-icon" target="_blank">
        <i class="fab fa-telegram"></i>
      </a>
      <a href="<?= htmlspecialchars($contact['facebook_url']) ?>" class="social-icon facebook-icon" target="_blank">
        <i class="fab fa-facebook"></i>
      </a>
    </div>
    
    <div class="action-buttons">
      <button type="submit" class="submit-btn">
        <i class="fas fa-save"></i> حفظ التعديلات
      </button>
      <a href="list_contact.php" class="back-btn">
        <i class="fas fa-arrow-right"></i> العودة للقائمة
      </a>
    </div>
  </form>
</div>

<script>
  // تحديث معاينة الروابط الاجتماعية
  const socialInputs = document.querySelectorAll('.social-input input');
  const socialIcons = document.querySelectorAll('.social-icon');
  
  socialInputs.forEach(input => {
    input.addEventListener('input', function() {
      const platform = this.id.replace('_url', '');
      const icon = document.querySelector(`.${platform}-icon`);
      if (this.value) {
        icon.href = this.value;
      } else {
        icon.href = '#';
      }
    });
  });
</script>

</body>
</html>