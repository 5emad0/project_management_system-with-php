<?php
// الحصول على الإحصائيات
$projectModel = new Project($db);
$taskModel = new Task($db);
$userModel = new User($db);

// إحصائيات عامة
$totalProjects = $projectModel->read()->rowCount();
$totalTasks = $taskModel->read()->rowCount();
$totalUsers = $userModel->read()->rowCount();

// إحصائيات المستخدم الحالي
$userTasks = $taskModel->getTaskStats($_SESSION['user_id']);
$userProjects = $projectModel->readByUser($_SESSION['user_id'])->rowCount();

// المهام القادمة
$upcomingTasks = $taskModel->getUpcomingTasks($_SESSION['user_id'], 7);
$overdueTasks = $taskModel->getOverdueTasks($_SESSION['user_id']);
?>

<div class="container-fluid">
    <!-- ترحيب -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card fade-in-up">
                <div class="card-body text-center py-4">
                    <h2 class="text-primary mb-2">
                        <i class="fas fa-sun"></i> مرحباً، <?php echo htmlspecialchars($currentUser['username']); ?>!
                    </h2>
                    <p class="text-muted">نتمنى لك يوماً منتجاً في إدارة مشاريعك</p>
                </div>
            </div>
        </div>
    </div>

    <!-- الإحصائيات -->
    <div class="row dashboard-stats">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card projects fade-in-up">
                <i class="fas fa-folder fa-2x mb-3"></i>
                <h3><?php echo $userProjects; ?></h3>
                <p>مشاريعي</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card tasks fade-in-up">
                <i class="fas fa-tasks fa-2x mb-3"></i>
                <h3><?php echo $userTasks['total_tasks'] ?? 0; ?></h3>
                <p>إجمالي المهام</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card completed fade-in-up">
                <i class="fas fa-check-circle fa-2x mb-3"></i>
                <h3><?php echo $userTasks['completed_tasks'] ?? 0; ?></h3>
                <p>المهام المكتملة</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card users fade-in-up">
                <i class="fas fa-clock fa-2x mb-3"></i>
                <h3><?php echo $userTasks['overdue_tasks'] ?? 0; ?></h3>
                <p>المهام المتأخرة</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- المهام القادمة -->
        <div class="col-lg-6">
            <div class="card fade-in-up">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt"></i> المهام القادمة (7 أيام)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($upcomingTasks->rowCount() > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($task = $upcomingTasks->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($task['name']); ?></h6>
                                    <p class="mb-1 text-muted small">
                                        <i class="fas fa-folder"></i> <?php echo htmlspecialchars($task['project_name']); ?>
                                    </p>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> <?php echo date('Y-m-d', strtotime($task['due_date'])); ?>
                                    </small>
                                </div>
                                <span class="badge badge-<?php echo $task['priority']; ?>">
                                    <?php 
                                    $priorities = ['low' => 'منخفضة', 'medium' => 'متوسطة', 'high' => 'عالية'];
                                    echo $priorities[$task['priority']];
                                    ?>
                                </span>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                        <p class="text-muted">لا توجد مهام قادمة في الأسبوع القادم</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- المهام المتأخرة -->
        <div class="col-lg-6">
            <div class="card fade-in-up">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> المهام المتأخرة
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($overdueTasks->rowCount() > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($task = $overdueTasks->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 text-danger"><?php echo htmlspecialchars($task['name']); ?></h6>
                                    <p class="mb-1 text-muted small">
                                        <i class="fas fa-folder"></i> <?php echo htmlspecialchars($task['project_name']); ?>
                                    </p>
                                    <small class="text-danger">
                                        <i class="fas fa-calendar-times"></i> متأخر منذ <?php echo date('Y-m-d', strtotime($task['due_date'])); ?>
                                    </small>
                                </div>
                                <a href="?page=tasks&action=edit&id=<?php echo $task['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    تحديث
                                </a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted">ممتاز! لا توجد مهام متأخرة</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- إحصائيات إضافية للمدير -->
    <?php if ($currentUser['role'] == 'admin'): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card fade-in-up">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar"></i> إحصائيات النظام (المدير)
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="p-3">
                                <i class="fas fa-folder fa-2x text-primary mb-2"></i>
                                <h4 class="text-primary"><?php echo $totalProjects; ?></h4>
                                <p class="text-muted">إجمالي المشاريع</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3">
                                <i class="fas fa-tasks fa-2x text-success mb-2"></i>
                                <h4 class="text-success"><?php echo $totalTasks; ?></h4>
                                <p class="text-muted">إجمالي المهام</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3">
                                <i class="fas fa-users fa-2x text-info mb-2"></i>
                                <h4 class="text-info"><?php echo $totalUsers; ?></h4>
                                <p class="text-muted">إجمالي المستخدمين</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3">
                                <i class="fas fa-chart-line fa-2x text-warning mb-2"></i>
                                <h4 class="text-warning">
                                    <?php echo $totalTasks > 0 ? round(($userTasks['completed_tasks'] ?? 0) / $totalTasks * 100) : 0; ?>%
                                </h4>
                                <p class="text-muted">معدل الإنجاز</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- روابط سريعة -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card fade-in-up">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt"></i> إجراءات سريعة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="?page=projects&action=create" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> مشروع جديد
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="?page=tasks&action=create" class="btn btn-success w-100">
                                <i class="fas fa-plus"></i> مهمة جديدة
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="?page=projects" class="btn btn-info w-100">
                                <i class="fas fa-folder"></i> عرض المشاريع
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="?page=tasks" class="btn btn-warning w-100">
                                <i class="fas fa-tasks"></i> عرض المهام
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

