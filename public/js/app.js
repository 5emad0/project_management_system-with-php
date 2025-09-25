/**
 * نظام إدارة المشاريع - ملف JavaScript الرئيسي
 */

// تفعيل الرسوم المتحركة عند التمرير
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل الرسوم المتحركة للعناصر
    const animatedElements = document.querySelectorAll('.fade-in-up');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });
    
    animatedElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'all 0.6s ease';
        observer.observe(element);
    });
    
    // تحسين تجربة المستخدم للنماذج
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري المعالجة...';
            }
        });
    });
    
    // إخفاء الرسائل التلقائي
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.classList.contains('show')) {
                alert.classList.remove('show');
                setTimeout(() => {
                    alert.remove();
                }, 150);
            }
        }, 5000);
    });
    
    // تحسين الجداول
    const tables = document.querySelectorAll('.table');
    tables.forEach(table => {
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.01)';
                this.style.boxShadow = '0 4px 8px rgba(0,0,0,0.1)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        });
    });
    
    // تحسين الأزرار
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});

// دالة لتحديث حالة المهمة
function updateTaskStatus(taskId, status) {
    // إنشاء نموذج مخفي لإرسال البيانات
    const form = document.createElement('form');
    form.method = 'POST';
    form.style.display = 'none';
    
    // إضافة الحقول المطلوبة
    const fields = {
        'action': 'update_status',
        'task_id': taskId,
        'status': status
    };
    
    Object.keys(fields).forEach(key => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = fields[key];
        form.appendChild(input);
    });
    
    // إضافة النموذج للصفحة وإرساله
    document.body.appendChild(form);
    form.submit();
}

// دالة لتأكيد الحذف
function confirmDelete(message) {
    return confirm(message || 'هل أنت متأكد من الحذف؟');
}

// دالة لعرض رسالة نجاح
function showSuccess(message) {
    const alert = document.createElement('div');
    alert.className = 'alert alert-success alert-dismissible fade show';
    alert.innerHTML = `
        <i class="fas fa-check-circle"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container, .container-fluid');
    if (container) {
        container.insertBefore(alert, container.firstChild);
        
        // إخفاء الرسالة تلقائياً
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 150);
        }, 3000);
    }
}

// دالة لعرض رسالة خطأ
function showError(message) {
    const alert = document.createElement('div');
    alert.className = 'alert alert-danger alert-dismissible fade show';
    alert.innerHTML = `
        <i class="fas fa-exclamation-triangle"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container, .container-fluid');
    if (container) {
        container.insertBefore(alert, container.firstChild);
        
        // إخفاء الرسالة تلقائياً
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 150);
        }, 5000);
    }
}

// دالة للتحقق من صحة النماذج
function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// دالة لتنسيق التواريخ
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('ar-SA');
}

// دالة لحساب الأيام المتبقية
function getDaysRemaining(dueDate) {
    const today = new Date();
    const due = new Date(dueDate);
    const diffTime = due - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    return diffDays;
}

// دالة لتحديث شريط التقدم
function updateProgressBar(completed, total) {
    const percentage = total > 0 ? (completed / total) * 100 : 0;
    const progressBars = document.querySelectorAll('.progress-bar');
    
    progressBars.forEach(bar => {
        bar.style.width = percentage + '%';
        bar.setAttribute('aria-valuenow', percentage);
        bar.textContent = Math.round(percentage) + '%';
    });
}

// دالة لتحديث الإحصائيات في الوقت الفعلي
function updateStats() {
    // يمكن تطوير هذه الدالة لتحديث الإحصائيات عبر AJAX
    console.log('تحديث الإحصائيات...');
}

// دالة لتصدير البيانات
function exportData(format) {
    // يمكن تطوير هذه الدالة لتصدير البيانات بصيغ مختلفة
    console.log('تصدير البيانات بصيغة:', format);
}

// دالة للبحث في الجداول
function searchTable(searchTerm, tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm.toLowerCase())) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// دالة لطباعة الصفحة
function printPage() {
    window.print();
}

// دالة لتحديث الوقت
function updateTime() {
    const now = new Date();
    const timeElements = document.querySelectorAll('.current-time');
    
    timeElements.forEach(element => {
        element.textContent = now.toLocaleTimeString('ar-SA');
    });
}

// تحديث الوقت كل ثانية
setInterval(updateTime, 1000);

// دالة لحفظ البيانات محلياً
function saveToLocalStorage(key, data) {
    try {
        localStorage.setItem(key, JSON.stringify(data));
        return true;
    } catch (error) {
        console.error('خطأ في حفظ البيانات:', error);
        return false;
    }
}

// دالة لاسترجاع البيانات المحفوظة محلياً
function getFromLocalStorage(key) {
    try {
        const data = localStorage.getItem(key);
        return data ? JSON.parse(data) : null;
    } catch (error) {
        console.error('خطأ في استرجاع البيانات:', error);
        return null;
    }
}

// دالة لتنظيف البيانات المحفوظة محلياً
function clearLocalStorage() {
    try {
        localStorage.clear();
        showSuccess('تم مسح البيانات المحفوظة محلياً');
    } catch (error) {
        showError('خطأ في مسح البيانات المحفوظة');
    }
}

