<?php
require_once 'config/config.php';
require_once 'config/Database.php';
require_once 'config/helpers.php';
require_once 'models/Appointment.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$appointmentModel = new Appointment();
$stats = $appointmentModel->getStats();
$recentAppointments = array_slice($appointmentModel->getAll(), 0, 5);

include 'views/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card bg-primary text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">إجمالي المرضى</h6>
                    <h2 class="mb-0 fw-bold"><?php echo $stats['patients']; ?></h2>
                </div>
                <i class="bi bi-people fs-1"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card bg-success text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">إجمالي الأطباء</h6>
                    <h2 class="mb-0 fw-bold"><?php echo $stats['doctors']; ?></h2>
                </div>
                <i class="bi bi-person-badge fs-1"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card bg-info text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">إجمالي المواعيد</h6>
                    <h2 class="mb-0 fw-bold"><?php echo $stats['appointments']; ?></h2>
                </div>
                <i class="bi bi-calendar-check fs-1"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">أحدث المواعيد</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>المريض</th>
                                <th>الطبيب</th>
                                <th>التاريخ والوقت</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentAppointments as $app): ?>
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
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentAppointments)): ?>
                            <tr>
                                <td colspan="4" class="text-center">لا توجد مواعيد حالياً</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
