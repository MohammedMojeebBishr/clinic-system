<?php
require_once 'config/config.php';
require_once 'config/Database.php';
require_once 'config/helpers.php';
require_once 'models/Appointment.php';
require_once 'models/Patient.php';
require_once 'models/Doctor.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$appointmentModel = new Appointment();
$patientModel = new Patient();
$doctorModel = new Doctor();

// Handle Add
if (isset($_POST['add_appointment'])) {
    $data = [
        'patient_id' => $_POST['patient_id'],
        'doctor_id' => $_POST['doctor_id'],
        'appointment_date' => $_POST['appointment_date'],
        'status' => $_POST['status'],
        'notes' => trim($_POST['notes'])
    ];
    if ($appointmentModel->add($data)) {
        setFlash('message', 'تم حجز الموعد بنجاح');
        redirect('appointments.php');
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    if ($appointmentModel->delete($_GET['delete'])) {
        setFlash('message', 'تم حذف الموعد بنجاح', 'alert alert-danger');
        redirect('appointments.php');
    }
}

$appointments = $appointmentModel->getAll();
$patients = $patientModel->getAll();
$doctors = $doctorModel->getAll();

include 'views/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">إدارة المواعيد</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAppModal">
        <i class="bi bi-calendar-plus"></i> حجز موعد جديد
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>المريض</th>
                        <th>الطبيب</th>
                        <th>التاريخ والوقت</th>
                        <th>الحالة</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $app): ?>
                    <tr>
                        <td><?php echo $app->patient_name; ?></td>
                        <td><?php echo $app->doctor_name; ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($app->appointment_date)); ?></td>
                        <td>
                            <span class="badge <?php 
                                echo $app->status == 'مؤكد' ? 'bg-primary' : ($app->status == 'مكتمل' ? 'bg-success' : 'bg-danger'); 
                            ?>">
                                <?php echo $app->status; ?>
                            </span>
                        </td>
                        <td>
                            <a href="?delete=<?php echo $app->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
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
<div class="modal fade" id="addAppModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">حجز موعد جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">المريض</label>
                        <select name="patient_id" class="form-select" required>
                            <option value="">اختر المريض</option>
                            <?php foreach ($patients as $p): ?>
                                <option value="<?php echo $p->id; ?>"><?php echo $p->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الطبيب</label>
                        <select name="doctor_id" class="form-select" required>
                            <option value="">اختر الطبيب</option>
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?php echo $d->id; ?>"><?php echo $d->name; ?> (<?php echo $d->dept_name; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">التاريخ والوقت</label>
                        <input type="datetime-local" name="appointment_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <option value="مؤكد">مؤكد</option>
                            <option value="ملغي">ملغي</option>
                            <option value="مكتمل">مكتمل</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_appointment" class="btn btn-primary">حفظ الموعد</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
