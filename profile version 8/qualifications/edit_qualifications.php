<?php
include '../public/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $qualification_title = mysqli_real_escape_string($conn, $_POST['qualification_title']);
    $qualification_description = mysqli_real_escape_string($conn, $_POST['qualification_description']);

    $sql = "UPDATE qualifications SET 
                qualification_title='$qualification_title', 
                qualification_description='$qualification_description' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header('Location: list_qualification.php');
        exit;
    } else {
        echo "خطأ أثناء التحديث: " . mysqli_error($conn);
    }

    exit;
}

$id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM qualifications WHERE id=$id");
$qualification = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعديل المؤهل</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style-edit_qualification.css">

</head>
<body>

<div class="qualification-container">
  <div class="edit-header">
    <h2><i class="fas fa-graduation-cap"></i> تعديل المؤهل</h2>
  </div>
  
  <div class="qualification-id">ID: <?= $qualification['id'] ?></div>
  
  <div class="qualification-icon">
    <i class="fas fa-certificate"></i>
  </div>
  
  <form action="" method="POST" class="qualification-form">
    <input type="hidden" name="id" value="<?= $qualification['id'] ?>">
    
    <div class="form-group">
      <label for="qualification_title"><i class="fas fa-heading"></i> عنوان المؤهل</label>
      <div class="input-with-icon">
        <i class="fas fa-heading"></i>
        <input 
          type="text" 
          id="qualification_title" 
          name="qualification_title" 
          class="form-control" 
          value="<?= htmlspecialchars($qualification['qualification_title']) ?>" 
          placeholder="أدخل عنوان المؤهل"
          required
        >
      </div>
    </div>
    
    <div class="form-group">
      <label for="qualification_description"><i class="fas fa-align-left"></i> وصف المؤهل</label>
      <textarea 
        id="qualification_description" 
        name="qualification_description" 
        class="form-control" 
        placeholder="أدخل وصف المؤهل"
        required
      ><?= htmlspecialchars($qualification['qualification_description']) ?></textarea>
    </div>
    
    <div class="action-buttons">
      <button type="submit" class="submit-btn update-btn">
        <i class="fas fa-save"></i> حفظ التعديلات
      </button>
      <a href="delete_qualification.php?id=<?= $qualification['id'] ?>" class="delete-btn">
        <i class="fas fa-trash"></i> حذف المؤهل
      </a>
    </div>
  </form>
  
  <a href="list_qualification.php" class="back-btn">
    <i class="fas fa-arrow-right"></i> العودة إلى القائمة
  </a>
</div>

<script>
  // تأكيد الحذف
  const deleteBtn = document.querySelector('.delete-btn');
  if (deleteBtn) {
    deleteBtn.addEventListener('click', function(e) {
      if (!confirm('هل أنت متأكد أنك تريد حذف هذا المؤهل؟ سيتم فقدان جميع بياناته بشكل دائم.')) {
        e.preventDefault();
      }
    });
  }
  
  // إضافة تأثيرات تفاعلية للحقول
  const inputs = document.querySelectorAll('.form-control');
  
  inputs.forEach(input => {
    input.addEventListener('focus', function() {
      this.parentElement.parentElement.style.transform = 'translateY(-3px)';
      this.parentElement.parentElement.style.boxShadow = '0 5px 15px rgba(14, 165, 233, 0.2)';
    });
    
    input.addEventListener('blur', function() {
      this.parentElement.parentElement.style.transform = 'translateY(0)';
      this.parentElement.parentElement.style.boxShadow = 'none';
    });
  });
</script>

</body>
</html>