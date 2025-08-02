<?php
include '../public/db_connect.php';
$result = mysqli_query($conn, "SELECT * FROM qualifications");
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>قائمة المؤهلات</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-bg: #0f172a;
      --card-bg: rgba(30, 41, 59, 0.92);
      --accent-color: #0ea5e9;
      --text-primary: #f1f5f9;
      --text-secondary: #cbd5e1;
      --border-color: rgba(255, 255, 255, 0.08);
      --success-color: #10b981;
      --danger-color: #ef4444;
      --qualification-color: #0ea5e9;
      --transition: all 0.3s ease;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
      background: linear-gradient(135deg, #0c1a32 0%, #1a2b4d 100%);
      min-height: 100vh;
      color: var(--text-primary);
      line-height: 1.6;
      padding: 20px;
    }
    
    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding: 20px 0;
      border-bottom: 1px solid var(--border-color);
    }
    
    .header h1 {
      color: var(--accent-color);
      font-size: 2.2rem;
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .dashboard-section {
      background: var(--card-bg);
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
      backdrop-filter: blur(10px);
      border: 1px solid var(--border-color);
      padding: 30px;
      margin-bottom: 30px;
      position: relative;
      overflow: hidden;
    }
    
    .dashboard-section::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      height: 100%;
      width: 4px;
      background: var(--accent-color);
      opacity: 0.8;
    }
    
    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }
    
    .section-header h3 {
      color: var(--accent-color);
      font-size: 1.8rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .add-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 10px 20px;
      background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
      color: white;
      text-decoration: none;
      border-radius: 12px;
      font-weight: 600;
      transition: var(--transition);
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
      gap: 8px;
    }
    
    .add-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }
    
    .table-responsive {
      overflow-x: auto;
      border-radius: 12px;
      border: 1px solid var(--border-color);
    }
    
    .data-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 800px;
    }
    
    .data-table th {
      background: rgba(14, 165, 233, 0.15);
      color: var(--accent-color);
      font-weight: 600;
      text-align: right;
      padding: 16px 20px;
      font-size: 1.1rem;
    }
    
    .data-table tr {
      border-bottom: 1px solid var(--border-color);
      transition: var(--transition);
    }
    
    .data-table tr:hover {
      background: rgba(14, 165, 233, 0.05);
    }
    
    .data-table td {
      padding: 15px 20px;
      color: var(--text-secondary);
    }
    
    .data-table td:first-child {
      color: var(--accent-color);
      font-weight: bold;
    }
    
    .title, .description {
      max-width: 300px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    
    .description {
      color: var(--text-secondary);
    }
    
    .actions {
      display: flex;
      gap: 10px;
    }
    
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 8px 15px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      gap: 8px;
      font-size: 0.9rem;
      white-space: nowrap;
    }
    
    .btn.edit {
      background: rgba(14, 165, 233, 0.15);
      color: var(--accent-color);
      border: 1px solid rgba(14, 165, 233, 0.3);
    }
    
    .btn.edit:hover {
      background: rgba(14, 165, 233, 0.25);
      transform: translateY(-2px);
    }
    
    .btn.delete {
      background: rgba(239, 68, 68, 0.15);
      color: var(--danger-color);
      border: 1px solid rgba(239, 68, 68, 0.3);
    }
    
    .btn.delete:hover {
      background: rgba(239, 68, 68, 0.25);
      transform: translateY(-2px);
    }
    
    .add {
      margin-top: 20px;
      display: flex;
      justify-content: flex-start;
    }
    
    .back-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 12px 25px;
      background: linear-gradient(135deg, var(--accent-color) 0%, #0284c7 100%);
      color: white;
      text-decoration: none;
      border-radius: 12px;
      font-weight: 600;
      transition: var(--transition);
      box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
      gap: 10px;
    }
    
    .back-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
    }
    
    .empty-state {
      text-align: center;
      padding: 40px 0;
      color: var(--text-secondary);
    }
    
    .empty-state i {
      font-size: 3rem;
      margin-bottom: 15px;
      color: var(--accent-color);
    }
    
    @media (max-width: 768px) {
      .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
      
      .header h1 {
        font-size: 1.8rem;
      }
      
      .dashboard-section {
        padding: 20px;
      }
      
      .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
      
      .data-table th, .data-table td {
        padding: 12px 15px;
      }
      
      .actions {
        flex-wrap: wrap;
      }
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <div class="header">
      <h1><i class="fas fa-graduation-cap"></i> إدارة المؤهلات</h1>
      <div class="add">
        <a class="back-btn" href="../public/dashboard.php">
          <i class="fas fa-arrow-right"></i> العودة للوحة التحكم
        </a>
      </div>
    </div>
    
    <div class="dashboard-section">
      <div class="section-header">
        <h3><i class="fas fa-list"></i> قائمة المؤهلات</h3>
        <a href="../dashboard.php/#qualificationForm" class="add-btn">
          <i class="fas fa-plus"></i> إضافة مؤهل جديد
        </a>
      </div>
      
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>العنوان</th>
              <th>الوصف</th>
              <th>الإجراءات</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td>
                    <div class="title"><?= htmlspecialchars($row['qualification_title']) ?></div>
                  </td>
                  <td>
                    <div class="description"><?= htmlspecialchars($row['qualification_description']) ?></div>
                  </td>
                  <td class="actions">
                    <a class="btn edit" href="edit_qualifications.php?id=<?= $row['id'] ?>">
                      <i class="fas fa-edit"></i> تعديل
                    </a>
                    <a class="btn delete" href="delete_qualifications.php?id=<?= $row['id'] ?>">
                      <i class="fas fa-trash"></i> حذف
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="empty-state">
                  <i class="fas fa-inbox"></i>
                  <h3>لا توجد مؤهلات مسجلة</h3>
                  <p>لم يتم إضافة أي مؤهلات بعد. يمكنك البدء بإضافة مؤهل جديد.</p>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  
  <script>
    // تأكيد الحذف
    const deleteButtons = document.querySelectorAll('.btn.delete');
    
    deleteButtons.forEach(button => {
      button.addEventListener('click', function(e) {
        if (!confirm('هل أنت متأكد أنك تريد حذف هذا المؤهل؟ سيتم فقدان جميع بياناته بشكل دائم.')) {
          e.preventDefault();
        }
      });
    });
    
    // تأثيرات تفاعلية للصفوف
    const tableRows = document.querySelectorAll('.data-table tr');
    
    tableRows.forEach(row => {
      row.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
        this.style.boxShadow = '0 5px 15px rgba(14, 165, 233, 0.1)';
      });
      
      row.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = 'none';
      });
    });
  </script>
</body>
</html>