<?php
require_once 'config/config.php';
require_once 'config/Database.php';
require_once 'config/helpers.php';
require_once 'models/Department.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$deptModel = new Department();

// Handle Add
if (isset($_POST['add_dept'])) {
    $data = [
        'name' => trim($_POST['name']),
        'description' => trim($_POST['description'])
    ];
    if ($deptModel->add($data)) {
        setFlash('message', 'تم إضافة القسم بنجاح');
        redirect('departments.php');
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    if ($deptModel->delete($_GET['delete'])) {
        setFlash('message', 'تم حذف القسم بنجاح', 'alert alert-danger');
        redirect('departments.php');
    }
}

$departments = $deptModel->getAll();

include 'views/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">إدارة الأقسام</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDeptModal">
        <i class="bi bi-plus-lg"></i> إضافة قسم جديد
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>الوصف</th>
                        <th>تاريخ الإنشاء</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($departments as $dept): ?>
                    <tr>
                        <td><?php echo $dept->name; ?></td>
                        <td><?php echo $dept->description; ?></td>
                        <td><?php echo date('Y-m-d', strtotime($dept->created_at)); ?></td>
                        <td>
                            <a href="?delete=<?php echo $dept->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addDeptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة قسم جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم القسم</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_dept" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
