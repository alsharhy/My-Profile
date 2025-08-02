<?php
include '../public/db_connect.php';

// في حالة إرسال النموذج (تعديل)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = (int)$_POST['id'];
  $project_title = mysqli_real_escape_string($conn, $_POST['project_title']);
  $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);
  $project_description = mysqli_real_escape_string($conn, $_POST['project_description']);
  $project_tags = mysqli_real_escape_string($conn, $_POST['project_tags']);

  $sql = "UPDATE projects SET 
                project_title='$project_title', 
                image_url='$image_url', 
                project_description='$project_description', 
                project_tags='$project_tags' 
            WHERE id=$id";
  if (mysqli_query($conn, $sql)) {
    header('Location: list_projects.php');
    exit;
  } else {
    echo "خطأ في التحديث: " . mysqli_error($conn);
  }

  mysqli_close($conn);
  exit;
}

// في حالة الفتح (عرض البيانات)
$id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM projects WHERE id=$id");
$project = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <title>تعديل مشروع</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style-edit_projects.css">

</head>

<body>

  <div class="edit-project-container">
    <div class="edit-header">
      <h2><i class="fas fa-edit"></i> تعديل المشروع</h2>
    </div>

    <form action="" method="POST" class="edit-project-form">
      <input type="hidden" name="id" value="<?= $project['id'] ?>">

      <div class="form-group">
        <label for="project_title"><i class="fas fa-heading"></i> عنوان المشروع</label>
        <div class="input-with-icon">
          <i class="fas fa-heading"></i>
          <input
            type="text"
            id="project_title"
            name="project_title"
            class="form-control"
            value="<?= htmlspecialchars($project['project_title']) ?>"
            placeholder="أدخل عنوان المشروع"
            required>
        </div>
      </div>

      <div class="form-group">
        <label for="image_url"><i class="fas fa-image"></i> رابط الصورة</label>
        <div class="input-with-icon">
          <i class="fas fa-link"></i>
          <input
            type="text"
            id="image_url"
            name="image_url"
            class="form-control"
            value="<?= htmlspecialchars($project['image_url']) ?>"
            placeholder="أدخل رابط الصورة"
            required>
        </div>

        <div class="image-preview-container">
          <h4>معاينة الصورة:</h4>
          <div class="image-preview" id="imagePreview">
            <?php if (!empty($project['image_url'])): ?>
              <img src="<?= htmlspecialchars($project['image_url']) ?>" alt="معاينة مشروع">
            <?php else: ?>
              <div class="image-preview-placeholder">
                <i class="fas fa-image fa-3x"></i>
                <p>لم يتم اختيار صورة بعد</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label for="project_description"><i class="fas fa-align-left"></i> وصف المشروع</label>
        <textarea
          id="project_description"
          name="project_description"
          class="form-control"
          placeholder="أدخل وصف المشروع"
          required><?= htmlspecialchars($project['project_description']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="project_tags"><i class="fas fa-tags"></i> وسوم المشروع</label>
        <div class="input-with-icon">
          <i class="fas fa-tag"></i>
          <input
            type="text"
            id="project_tags"
            name="project_tags"
            class="form-control"
            value="<?= htmlspecialchars($project['project_tags']) ?>"
            placeholder="أدخل وسوم المشروع مفصولة بفواصل"
            required>
        </div>
        <small>أمثلة: تصميم, تطوير, ويب, تطبيقات</small>

        <div class="tags-container" id="tagsContainer">
          <!-- سيتم إضافة الوسوم هنا ديناميكيًا -->
        </div>
      </div>

      <div class="action-buttons">
        <button type="submit" class="submit-btn update-btn">
          <i class="fas fa-save"></i> حفظ التعديلات
        </button>
        <a href="delete_project.php?id=<?= $project['id'] ?>" class="delete-btn">
          <i class="fas fa-trash"></i> حذف المشروع
        </a>
      </div>
    </form>

    <a href="list_projects.php" class="back-btn">
      <i class="fas fa-arrow-right"></i> العودة إلى القائمة
    </a>
  </div>

  <script>
    // تحديث معاينة الصورة عند تغيير الرابط
    const imageUrlInput = document.getElementById('image_url');
    const imagePreview = document.getElementById('imagePreview');

    imageUrlInput.addEventListener('input', function() {
      if (this.value) {
        imagePreview.innerHTML = `<img src="${this.value}" alt="معاينة مشروع">`;
      } else {
        imagePreview.innerHTML = `
        <div class="image-preview-placeholder">
          <i class="fas fa-image fa-3x"></i>
          <p>لم يتم اختيار صورة بعد</p>
        </div>
      `;
      }
    });

    // معالجة وسوم المشروع
    const tagsInput = document.getElementById('project_tags');
    const tagsContainer = document.getElementById('tagsContainer');

    function updateTagsDisplay() {
      const tags = tagsInput.value.split(',').map(tag => tag.trim()).filter(tag => tag);
      tagsContainer.innerHTML = '';

      tags.forEach(tag => {
        const tagElement = document.createElement('div');
        tagElement.className = 'tag';
        tagElement.innerHTML = `
        ${tag}
        <i class="fas fa-times" data-tag="${tag}"></i>
      `;
        tagsContainer.appendChild(tagElement);
      });

      // إضافة حدث لحذف الوسم
      document.querySelectorAll('.tag i').forEach(icon => {
        icon.addEventListener('click', function() {
          const tagToRemove = this.getAttribute('data-tag');
          const currentTags = tagsInput.value.split(',').map(tag => tag.trim()).filter(tag => tag);
          const updatedTags = currentTags.filter(tag => tag !== tagToRemove);
          tagsInput.value = updatedTags.join(', ');
          updateTagsDisplay();
        });
      });
    }

    // تحديث العرض عند التحميل
    updateTagsDisplay();

    // تحديث الوسوم عند تغيير الإدخال
    tagsInput.addEventListener('input', updateTagsDisplay);

    // تأكيد الحذف
    const deleteBtn = document.querySelector('.delete-btn');
    if (deleteBtn) {
      deleteBtn.addEventListener('click', function(e) {
        if (!confirm('هل أنت متأكد أنك تريد حذف هذا المشروع؟ سيتم فقدان جميع بياناته بشكل دائم.')) {
          e.preventDefault();
        }
      });
    }
  </script>

</body>

</html>