<?php
$taskModel = new Task($db);
$projectModel = new Project($db);
$userModel = new User($db);

// معالجة الإجراءات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $taskModel->project_id = $_POST['project_id'];
                $taskModel->name = $_POST['name'];
                $taskModel->description = $_POST['description'];
                $taskModel->assigned_to = !empty($_POST['assigned_to']) ? $_POST['assigned_to'] : null;
                $taskModel->due_date = $_POST['due_date'];
                $taskModel->status = $_POST['status'];
                $taskModel->priority = $_POST['priority'];
                
                if ($taskModel->create()) {
                    $success = "تم إنشاء المهمة بنجاح";
                } else {
                    $error = "حدث خطأ في إنشاء المهمة";
                }
                break;
                
            case 'update':
                $taskModel->id = $_POST['id'];
                $taskModel->name = $_POST['name'];
                $taskModel->description = $_POST['description'];
                $taskModel->assigned_to = !empty($_POST['assigned_to']) ? $_POST['assigned_to'] : null;
                $taskModel->due_date = $_POST['due_date'];
                $taskModel->status = $_POST['status'];
                $taskModel->priority = $_POST['priority'];
                
                if ($taskModel->update()) {
                    $success = "تم تحديث المهمة بنجاح";
                } else {
                    $error = "حدث خطأ في تحديث المهمة";
                }
                break;
                
            case 'delete':
                $taskModel->id = $_POST['id'];
                if ($taskModel->delete()) {
                    $success = "تم حذف المهمة بنجاح";
                } else {
                    $error = "حدث خطأ في حذف المهمة";
                }
                break;
                
            case 'update_status':
                if ($taskModel->updateStatus($_POST['task_id'], $_POST['status'])) {
                    $success = "تم تحديث حالة المهمة بنجاح";
                } else {
                    $error = "حدث خطأ في تحديث حالة المهمة";
                }
                break;
        }
    }
}

// الحصول على المهام
$project_filter = isset($_GET['project_id']) ? $_GET['project_id'] : null;
if ($project_filter) {
    $tasks = $taskModel->readByProject($project_filter);
} elseif ($currentUser['role'] == 'admin') {
    $tasks = $taskModel->read();
} else {
    $tasks = $taskModel->readByUser($_SESSION['user_id']);
}

// الحصول على المشاريع للقائمة المنسدلة
if ($currentUser['role'] == 'admin') {
    $projects = $projectModel->read();
} else {
    $projects = $projectModel->readByUser($_SESSION['user_id']);
}

// الحصول على المستخدمين للقائمة المنسدلة
$users = $userModel->read();

// الحصول على مهمة للتعديل
$editTask = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $taskModel->id = $_GET['id'];
    $editTask = $taskModel->readOne();
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="fas fa-tasks"></i> إدارة المهام</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#taskModal">
                    <i class="fas fa-plus"></i> مهمة جديدة
                </button>
            </div>
        </div>
    </div>

    <?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- فلاتر -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <input type="hidden" name="page" value="tasks">
                        <div class="col-md-4">
                            <label for="project_filter" class="form-label">فلترة حسب المشروع</label>
                            <select class="form-control" id="project_filter" name="project_id" onchange="this.form.submit()">
                                <option value="">جميع المشاريع</option>
                                <?php while ($project = $projects->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $project['id']; ?>" 
                                        <?php echo $project_filter == $project['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($project['name']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <a href="?page=tasks" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> إزالة الفلاتر
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">قائمة المهام</h5>
                </div>
                <div class="card-body">
                    <?php if ($tasks->rowCount() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>اسم المهمة</th>
                                    <th>المشروع</th>
                                    <th>المعين إليه</th>
                                    <th>تاريخ الاستحقاق</th>
                                    <th>الحالة</th>
                                    <th>الأولوية</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($task = $tasks->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($task['name']); ?></strong>
                                        <?php if ($task['description']): ?>
                                        <br><small class="text-muted">
                                            <?php echo htmlspecialchars(substr($task['description'], 0, 50)); ?>
                                            <?php if (strlen($task['description']) > 50) echo '...'; ?>
                                        </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($task['project_name']); ?></td>
                                    <td>
                                        <?php echo $task['assigned_user'] ? htmlspecialchars($task['assigned_user']) : 'غير معين'; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $due_date = $task['due_date'];
                                        $is_overdue = $due_date < date('Y-m-d') && $task['status'] != 'done';
                                        ?>
                                        <span class="<?php echo $is_overdue ? 'text-danger' : ''; ?>">
                                            <?php echo $due_date; ?>
                                            <?php if ($is_overdue): ?>
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <?php endif; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $statusLabels = [
                                            'todo' => 'قائمة المهام',
                                            'in_progress' => 'قيد التنفيذ',
                                            'done' => 'مكتمل'
                                        ];
                                        $statusClass = [
                                            'todo' => 'badge-todo',
                                            'in_progress' => 'badge-in-progress',
                                            'done' => 'badge-done'
                                        ];
                                        ?>
                                        <select class="form-select form-select-sm" 
                                                onchange="updateTaskStatus(<?php echo $task['id']; ?>, this.value)">
                                            <?php foreach ($statusLabels as $status => $label): ?>
                                            <option value="<?php echo $status; ?>" 
                                                    <?php echo $task['status'] == $status ? 'selected' : ''; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <?php
                                        $priorityLabels = [
                                            'low' => 'منخفضة',
                                            'medium' => 'متوسطة',
                                            'high' => 'عالية'
                                        ];
                                        ?>
                                        <span class="badge badge-<?php echo $task['priority']; ?>">
                                            <?php echo $priorityLabels[$task['priority']]; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-warning" 
                                                    onclick="editTask(<?php echo htmlspecialchars(json_encode($task)); ?>)" 
                                                    title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="deleteTask(<?php echo $task['id']; ?>, '<?php echo htmlspecialchars($task['name']); ?>')" 
                                                    title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا توجد مهام حالياً</h5>
                        <p class="text-muted">ابدأ بإنشاء مهمة جديدة</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#taskModal">
                            <i class="fas fa-plus"></i> إنشاء مهمة جديدة
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نافذة إنشاء/تعديل المهمة -->
<div class="modal fade" id="taskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskModalTitle">
                    <i class="fas fa-tasks"></i> مهمة جديدة
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="taskForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="taskAction" value="create">
                    <input type="hidden" name="id" id="taskId">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="taskName" class="form-label">اسم المهمة</label>
                                <input type="text" class="form-control" id="taskName" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="taskProject" class="form-label">المشروع</label>
                                <select class="form-control" id="taskProject" name="project_id" required>
                                    <option value="">اختر المشروع</option>
                                    <?php 
                                    // إعادة تعيين المؤشر للمشاريع
                                    if ($currentUser['role'] == 'admin') {
                                        $projects = $projectModel->read();
                                    } else {
                                        $projects = $projectModel->readByUser($_SESSION['user_id']);
                                    }
                                    while ($project = $projects->fetch(PDO::FETCH_ASSOC)): 
                                    ?>
                                    <option value="<?php echo $project['id']; ?>">
                                        <?php echo htmlspecialchars($project['name']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="taskDescription" class="form-label">وصف المهمة</label>
                        <textarea class="form-control" id="taskDescription" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="taskAssigned" class="form-label">المعين إليه</label>
                                <select class="form-control" id="taskAssigned" name="assigned_to">
                                    <option value="">غير معين</option>
                                    <?php while ($user = $users->fetch(PDO::FETCH_ASSOC)): ?>
                                    <option value="<?php echo $user['id']; ?>">
                                        <?php echo htmlspecialchars($user['username']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="taskStatus" class="form-label">الحالة</label>
                                <select class="form-control" id="taskStatus" name="status" required>
                                    <option value="todo">قائمة المهام</option>
                                    <option value="in_progress">قيد التنفيذ</option>
                                    <option value="done">مكتمل</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="taskPriority" class="form-label">الأولوية</label>
                                <select class="form-control" id="taskPriority" name="priority" required>
                                    <option value="low">منخفضة</option>
                                    <option value="medium" selected>متوسطة</option>
                                    <option value="high">عالية</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="taskDueDate" class="form-label">تاريخ الاستحقاق</label>
                        <input type="date" class="form-control" id="taskDueDate" name="due_date">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- نافذة تأكيد الحذف -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف المهمة "<span id="deleteTaskName"></span>"؟</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteTaskId">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> حذف
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editTask(task) {
    document.getElementById('taskModalTitle').innerHTML = '<i class="fas fa-edit"></i> تعديل المهمة';
    document.getElementById('taskAction').value = 'update';
    document.getElementById('taskId').value = task.id;
    document.getElementById('taskName').value = task.name;
    document.getElementById('taskDescription').value = task.description;
    document.getElementById('taskProject').value = task.project_id;
    document.getElementById('taskAssigned').value = task.assigned_to || '';
    document.getElementById('taskStatus').value = task.status;
    document.getElementById('taskPriority').value = task.priority;
    document.getElementById('taskDueDate').value = task.due_date;
    
    new bootstrap.Modal(document.getElementById('taskModal')).show();
}

function deleteTask(id, name) {
    document.getElementById('deleteTaskId').value = id;
    document.getElementById('deleteTaskName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function updateTaskStatus(taskId, status) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.style.display = 'none';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'update_status';
    
    const taskIdInput = document.createElement('input');
    taskIdInput.type = 'hidden';
    taskIdInput.name = 'task_id';
    taskIdInput.value = taskId;
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = status;
    
    form.appendChild(actionInput);
    form.appendChild(taskIdInput);
    form.appendChild(statusInput);
    
    document.body.appendChild(form);
    form.submit();
}

// إعادة تعيين النموذج عند إغلاق النافذة
document.getElementById('taskModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('taskModalTitle').innerHTML = '<i class="fas fa-tasks"></i> مهمة جديدة';
    document.getElementById('taskAction').value = 'create';
    document.getElementById('taskForm').reset();
});
</script>

