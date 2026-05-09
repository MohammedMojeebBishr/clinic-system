<?php
require_once 'config/config.php';
require_once 'config/Database.php';
require_once 'config/helpers.php';
require_once 'models/Patient.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$patientModel = new Patient();

// Handle Add
if (isset($_POST['add_patient'])) {
    $data = [
        'name' => trim($_POST['name']),
        'gender' => $_POST['gender'],
        'dob' => $_POST['dob'],
        'phone' => trim($_POST['phone']),
        'address' => trim($_POST['address'])
    ];
    if ($patientModel->add($data)) {
        setFlash('message', 'تم إضافة المريض بنجاح');
        redirect('patients.php');
    }
}

// Handle Search
$patients = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $patients = $patientModel->search($_GET['search']);
} else {
    $patients = $patientModel->getAll();
}

// Handle Delete
if (isset($_GET['delete'])) {
    if ($patientModel->delete($_GET['delete'])) {
        setFlash('message', 'تم حذف المريض بنجاح', 'alert alert-danger');
        redirect('patients.php');
    }
}

include 'views/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">إدارة المرضى</h4>
    <div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPatientModal">
            <i class="bi bi-plus-lg"></i> إضافة مريض جديد
        </button>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="بحث عن مريض بالاسم أو الهاتف..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">بحث</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>الجنس</th>
                        <th>الهاتف</th>
                        <th>تاريخ الميلاد</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $p): ?>
                    <tr>
                        <td><?php echo $p->name; ?></td>
                        <td><?php echo $p->gender; ?></td>
                        <td><?php echo $p->phone; ?></td>
                        <td><?php echo $p->dob; ?></td>
                        <td>
                            <a href="?delete=<?php echo $p->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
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
<div class="modal fade" id="addPatientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة مريض جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم المريض</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الجنس</label>
                        <select name="gender" class="form-select" required>
                            <option value="ذكر">ذكر</option>
                            <option value="أنثى">أنثى</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تاريخ الميلاد</label>
                        <input type="date" name="dob" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الهاتف</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">العنوان</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_patient" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
