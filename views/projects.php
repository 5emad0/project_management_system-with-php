<?php
$projectModel = new Project($db);
$userModel = new User($db);

// معالجة الإجراءات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $projectModel->name = $_POST['name'];
                $projectModel->description = $_POST['description'];
                $projectModel->start_date = $_POST['start_date'];
                $projectModel->end_date = $_POST['end_date'];
                $projectModel->status = $_POST['status'];
                $projectModel->created_by = $_SESSION['user_id'];
                
                if ($projectModel->create()) {
                    $success = "تم إنشاء المشروع بنجاح";
                } else {
                    $error = "حدث خطأ في إنشاء المشروع";
                }
                break;
                
            case 'update':
                $projectModel->id = $_POST['id'];
                $projectModel->name = $_POST['name'];
                $projectModel->description = $_POST['description'];
                $projectModel->start_date = $_POST['start_date'];
                $projectModel->end_date = $_POST['end_date'];
                $projectModel->status = $_POST['status'];
                
                if ($projectModel->update()) {
                    $success = "تم تحديث المشروع بنجاح";
                } else {
                    $error = "حدث خطأ في تحديث المشروع";
                }
                break;
                
            case 'delete':
                $projectModel->id = $_POST['id'];
                if ($projectModel->delete()) {
                    $success = "تم حذف المشروع بنجاح";
                } else {
                    $error = "حدث خطأ في حذف المشروع";
                }
                break;
        }
    }
}

// الحصول على المشاريع
if ($currentUser['role'] == 'admin') {
    $projects = $projectModel->read();
} else {
    $projects = $projectModel->readByUser($_SESSION['user_id']);
}

// الحصول على مشروع للتعديل
$editProject = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $projectModel->id = $_GET['id'];
    $editProject = $projectModel->readOne();
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="fas fa-folder"></i> إدارة المشاريع</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#projectModal">
                    <i class="fas fa-plus"></i> مشروع جديد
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">قائمة المشاريع</h5>
                </div>
                <div class="card-body">
                    <?php if ($projects->rowCount() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>اسم المشروع</th>
                                    <th>الوصف</th>
                                    <th>تاريخ البداية</th>
                                    <th>تاريخ النهاية</th>
                                    <th>الحالة</th>
                                    <th>منشئ المشروع</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($project = $projects->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($project['name']); ?></strong>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?>
                                        <?php if (strlen($project['description']) > 100) echo '...'; ?>
                                    </td>
                                    <td><?php echo $project['start_date']; ?></td>
                                    <td><?php echo $project['end_date']; ?></td>
                                    <td>
                                        <?php
                                        $statusLabels = [
                                            'pending' => 'معلق',
                                            'in_progress' => 'قيد التنفيذ',
                                            'completed' => 'مكتمل'
                                        ];
                                        $statusClass = [
                                            'pending' => 'badge-pending',
                                            'in_progress' => 'badge-in-progress',
                                            'completed' => 'badge-completed'
                                        ];
                                        ?>
                                        <span class="badge <?php echo $statusClass[$project['status']]; ?>">
                                            <?php echo $statusLabels[$project['status']]; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($project['creator_name']); ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="?page=tasks&project_id=<?php echo $project['id']; ?>" 
                                               class="btn btn-sm btn-info" title="عرض المهام">
                                                <i class="fas fa-tasks"></i>
                                            </a>
                                            <button class="btn btn-sm btn-warning" 
                                                    onclick="editProject(<?php echo htmlspecialchars(json_encode($project)); ?>)" 
                                                    title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($currentUser['role'] == 'admin' || $project['created_by'] == $_SESSION['user_id']): ?>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="deleteProject(<?php echo $project['id']; ?>, '<?php echo htmlspecialchars($project['name']); ?>')" 
                                                    title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا توجد مشاريع حالياً</h5>
                        <p class="text-muted">ابدأ بإنشاء مشروع جديد</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#projectModal">
                            <i class="fas fa-plus"></i> إنشاء مشروع جديد
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نافذة إنشاء/تعديل المشروع -->
<div class="modal fade" id="projectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectModalTitle">
                    <i class="fas fa-folder"></i> مشروع جديد
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="projectForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="projectAction" value="create">
                    <input type="hidden" name="id" id="projectId">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="projectName" class="form-label">اسم المشروع</label>
                                <input type="text" class="form-control" id="projectName" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="projectStatus" class="form-label">الحالة</label>
                                <select class="form-control" id="projectStatus" name="status" required>
                                    <option value="pending">معلق</option>
                                    <option value="in_progress">قيد التنفيذ</option>
                                    <option value="completed">مكتمل</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="projectDescription" class="form-label">وصف المشروع</label>
                        <textarea class="form-control" id="projectDescription" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="projectStartDate" class="form-label">تاريخ البداية</label>
                                <input type="date" class="form-control" id="projectStartDate" name="start_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="projectEndDate" class="form-label">تاريخ النهاية</label>
                                <input type="date" class="form-control" id="projectEndDate" name="end_date">
                            </div>
                        </div>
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
                <p>هل أنت متأكد من حذف المشروع "<span id="deleteProjectName"></span>"؟</p>
                <p class="text-danger"><strong>تحذير:</strong> سيتم حذف جميع المهام المرتبطة بهذا المشروع أيضاً.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteProjectId">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> حذف
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editProject(project) {
    document.getElementById('projectModalTitle').innerHTML = '<i class="fas fa-edit"></i> تعديل المشروع';
    document.getElementById('projectAction').value = 'update';
    document.getElementById('projectId').value = project.id;
    document.getElementById('projectName').value = project.name;
    document.getElementById('projectDescription').value = project.description;
    document.getElementById('projectStartDate').value = project.start_date;
    document.getElementById('projectEndDate').value = project.end_date;
    document.getElementById('projectStatus').value = project.status;
    
    new bootstrap.Modal(document.getElementById('projectModal')).show();
}

function deleteProject(id, name) {
    document.getElementById('deleteProjectId').value = id;
    document.getElementById('deleteProjectName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// إعادة تعيين النموذج عند إغلاق النافذة
document.getElementById('projectModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('projectModalTitle').innerHTML = '<i class="fas fa-folder"></i> مشروع جديد';
    document.getElementById('projectAction').value = 'create';
    document.getElementById('projectForm').reset();
});
</script>

