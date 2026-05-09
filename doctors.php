<?php
require_once 'config/config.php';
require_once 'config/Database.php';
require_once 'config/helpers.php';
require_once 'models/Doctor.php';
require_once 'models/Department.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$doctorModel = new Doctor();
$deptModel = new Department();

// Handle Add
if (isset($_POST['add_doctor'])) {
    $data = [
        'name' => trim($_POST['name']),
        'specialization' => trim($_POST['specialization']),
        'department_id' => $_POST['department_id'],
        'phone' => trim($_POST['phone']),
        'email' => trim($_POST['email'])
    ];
    if ($doctorModel->add($data)) {
        setFlash('message', 'تم إضافة الطبيب بنجاح');
        redirect('doctors.php');
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    if ($doctorModel->delete($_GET['delete'])) {
        setFlash('message', 'تم حذف الطبيب بنجاح', 'alert alert-danger');
        redirect('doctors.php');
    }
}

$doctors = $doctorModel->getAll();
$departments = $deptModel->getAll();

include 'views/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">إدارة الأطباء</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
        <i class="bi bi-plus-lg"></i> إضافة طبيب جديد
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>التخصص</th>
                        <th>القسم</th>
                        <th>الهاتف</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctors as $doc): ?>
                    <tr>
                        <td><?php echo $doc->name; ?></td>
                        <td><?php echo $doc->specialization; ?></td>
                        <td><?php echo $doc->dept_name; ?></td>
                        <td><?php echo $doc->phone; ?></td>
                        <td>
                            <a href="?delete=<?php echo $doc->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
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
<div class="modal fade" id="addDoctorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة طبيب جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم الطبيب</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">التخصص</label>
                        <input type="text" name="specialization" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">القسم</label>
                        <select name="department_id" class="form-select" required>
                            <option value="">اختر القسم</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept->id; ?>"><?php echo $dept->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الهاتف</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_doctor" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
