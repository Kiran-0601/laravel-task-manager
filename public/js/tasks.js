let currentPage = 1;
let createTaskModalInstance;
let editTaskModalInstance;

let allStatuses = [];
let allPriorities = [];

$(document).ready(function() {
    // Initialize Bootstrap modals
    createTaskModalInstance = new bootstrap.Modal($('#createTaskModal')[0]);
    editTaskModalInstance = new bootstrap.Modal($('#editTaskModal')[0]);

    // Load statuses, priorities, and tasks
    Promise.all([loadStatuses(), loadPriorities()]).then(() => {
        loadTasks(1);
        populateCreateFormDropdowns();
    });
});

// -------------------- Alert & Loading --------------------
function showAlert(message, type = 'success') {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show alert-fixed">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('#alertContainer').append(alertHtml);

    setTimeout(() => {
        $('#alertContainer .alert').first().remove();
    }, 5000);
}

function showLoading(show = true) {
    $('#loadingSpinner').toggle(show);
    $('#taskList').toggle(!show);
    $('#pagination').toggle(!show);
}

// -------------------- Load & Display Tasks --------------------
function loadTasks(page = 1) {
    showLoading(true);

    $.getJSON(`/api/tasks?page=${page}`)
        .done(function(response) {
            displayTasks(response.data);
            displayPagination(response);

            currentPage = response.current_page;
        })
        .fail(function() {
            showAlert('Error loading tasks. Please try again.', 'danger');
        })
        .always(function() {
            showLoading(false);
        });
}

function loadStatuses() {
    return $.getJSON('/api/statuses', function (statuses) {
        allStatuses = statuses;
    });
}

function loadPriorities() {
    return $.getJSON('/api/priorities', function (priorities) {
        allPriorities = priorities;
    });
}

function populateCreateFormDropdowns() {
    // Populate priority dropdown in create form
    const $prioritySelect = $('#priority');
    $prioritySelect.empty();
    $prioritySelect.append('<option value="">Select Priority</option>');
    allPriorities.forEach(priority => {
        const selected = priority.name === 'medium' ? 'selected' : '';
        $prioritySelect.append(`<option value="${priority.id}" ${selected}>${priority.label}</option>`);
    });
}

function displayTasks(tasks) {
    const $taskList = $('#taskList');

    if (tasks.length === 0) {
        $taskList.html(`
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No tasks found. Create your first task to get started!
            </div>
        `);
        return;
    }

    let tableHTML = `
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 25%;">Title</th>
                    <th style="width: 10%;">Priority</th>
                    <th style="width: 15%;">Status</th>
                    <th style="width: 10%;">Due Date</th>
                    <th style="width: 5%;">Actions</th>
                </tr>
            </thead>
            <tbody>
    `;

    tasks.forEach(task => {
        const statusDisabled = task.status === 'done' ? 'disabled' : '';
        
        // Find current status ID
        const currentStatus = allStatuses.find(s => s.name === task.status);
        const currentStatusId = currentStatus ? currentStatus.id : null;
        
        tableHTML += `
            <tr>
                <td><strong>${escapeHtml(task.title)}</strong></td>
                <td>
                    <span class="badge priority-badge" style="background-color: ${getPriorityColor(task.priority)}; color: #fff;">
                        ${task.priority.toUpperCase()}
                    </span>
                </td>
                <td>
                    <select class="form-select form-select-sm"
                        onchange="updateTaskStatus(${task.id}, this.value)"
                        ${statusDisabled}>
                        
                        ${allStatuses.map(status => `
                            <option value="${status.id}"
                                ${currentStatusId === status.id ? 'selected' : ''}>
                                ${status.label}
                            </option>
                        `).join('')}
                    </select>
                </td>
                <td>
                    <small class="text-muted">
                        <i class="bi bi-calendar-event"></i> ${formatDate(task.due_date)}
                    </small>
                </td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-outline-primary" onclick="openEditModal(${task.id})" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>&nbsp;&nbsp;
                        <button class="btn btn-outline-danger" onclick="deleteTask(${task.id})" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });

    tableHTML += '</tbody></table>';
    $taskList.html(tableHTML);
}

function getPriorityColor(priority) {
    const colors = {
        high: '#dc3545',    // red
        medium: '#ffc107',  // yellow
        low: '#28a745'      // green
    };
    return colors[priority] || '#6c757d'; // default gray
}

// -------------------- Pagination --------------------
function displayPagination(response) {
    const $pagination = $('#pagination');

    if (!response.last_page || response.last_page <= 1) {
        $pagination.empty();
        return;
    }

    let paginationHTML = '<nav><ul class="pagination">';

    // Previous Button
    paginationHTML += `
        <li class="page-item ${response.current_page === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${response.current_page - 1}">
                Previous
            </a>
        </li>
    `;

    // Page Numbers
    for (let i = 1; i <= response.last_page; i++) {
        paginationHTML += `
            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                <a class="page-link" href="#" data-page="${i}">
                    ${i}
                </a>
            </li>
        `;
    }

    // Next Button
    paginationHTML += `
        <li class="page-item ${response.current_page === response.last_page ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${response.current_page + 1}">
                Next
            </a>
        </li>
    `;

    paginationHTML += '</ul></nav>';

    $pagination.html(paginationHTML);

    // Click handler
    $pagination.find('a.page-link').off('click').on('click', function(e) {
        e.preventDefault();

        const page = $(this).data('page');

        if (
            page &&
            page >= 1 &&
            page <= response.last_page &&
            page !== response.current_page
        ) {
            loadTasks(page);
        }
    });
}

// -------------------- Create & Edit Task --------------------
function createTask() {
    const $form = $('#createTaskForm');
    const data = {
        title: $form.find('[name="title"]').val(),
        description: $form.find('[name="description"]').val(),
        priority_id: parseInt($form.find('[name="priority"]').val()),
        due_date: $form.find('[name="due_date"]').val()
    };

    clearFormErrors('createTaskForm');

    $.ajax({
        url: '/api/tasks',
        method: 'POST',
        data: JSON.stringify(data),
        contentType: 'application/json',
        success: function(result) {
            createTaskModalInstance.hide();
            $form[0].reset();
            showAlert('Task created successfully!', 'success');
            loadTasks(currentPage);
        },
        error: function(xhr) {
            const res = xhr.responseJSON || {};
            if (res.errors) displayFormErrors('createTaskForm', res.errors);
            showAlert(res.message || 'Failed to create task', 'danger');
        }
    });
}

function openEditModal(taskId) {
    $.getJSON(`/api/tasks/${taskId}`)
        .done(function(task) {
            $('#edit_task_id').val(task.id);
            $('#edit_title').val(task.title);
            $('#edit_description').val(task.description || '');
            
            // Populate priority dropdown
            const $prioritySelect = $('#edit_priority');
            $prioritySelect.empty();
            allPriorities.forEach(priority => {
                const selected = priority.id === task.priority_id ? 'selected' : '';
                $prioritySelect.append(`<option value="${priority.id}" ${selected}>${priority.label}</option>`);
            });
            
            if (task.due_date) {
                const formattedDate = task.due_date.split('T')[0];
                $('#edit_due_date').val(formattedDate);
            }
            clearFormErrors('editTaskForm');
            editTaskModalInstance.show();
        })
        .fail(function() {
            showAlert('Failed to load task details', 'danger');
        });
}

function updateTask() {
    const taskId = $('#edit_task_id').val();
    const data = {
        title: $('#edit_title').val(),
        description: $('#edit_description').val(),
        priority_id: parseInt($('#edit_priority').val()),
        due_date: $('#edit_due_date').val()
    };

    clearFormErrors('editTaskForm');

    $.ajax({
        url: `/api/tasks/${taskId}`,
        method: 'PUT',
        data: JSON.stringify(data),
        contentType: 'application/json',
        success: function() {
            editTaskModalInstance.hide();
            showAlert('Task updated successfully!', 'success');
            loadTasks(currentPage);
        },
        error: function(xhr) {
            const res = xhr.responseJSON || {};
            if (res.errors) displayFormErrors('editTaskForm', res.errors, 'edit_');
            showAlert(res.message || 'Failed to update task', 'danger');
        }
    });
}

// -------------------- Status & Delete --------------------
function updateTaskStatus(taskId, newStatusId) {
    $.ajax({
        url: `/api/tasks/${taskId}`,
        method: 'PUT',
        data: JSON.stringify({ status_id: parseInt(newStatusId) }),
        contentType: 'application/json',
        success: function() {
            showAlert('Task status updated!', 'success');
            loadTasks(currentPage);
        },
        error: function(xhr) {
            const res = xhr.responseJSON || {};
            const errorMsg = res.errors && res.errors.status_id ? res.errors.status_id[0] : (res.message || 'Failed to update status');
            showAlert(errorMsg, 'danger');
            loadTasks(currentPage); // revert dropdown
        }
    });
}

function deleteTask(taskId) {
    if (!confirm('Are you sure you want to delete this task?')) return;

    $.ajax({
        url: `/api/tasks/${taskId}`,
        method: 'DELETE',
        success: function() {
            showAlert('Task deleted successfully!', 'success');
            loadTasks(currentPage);
        },
        error: function(xhr) {
            const res = xhr.responseJSON || {};
            showAlert(res.message || 'Failed to delete task', 'danger');
        }
    });
}

// -------------------- Form Errors --------------------
function displayFormErrors(formId, errors, prefix = '') {
    for (const [field, messages] of Object.entries(errors)) {
        // Map backend field names to form field names
        let formField = field;
        if (field === 'priority_id') formField = 'priority';
        if (field === 'status_id') formField = 'status';
        
        const $input = $(`#${prefix}${formField}`);
        const $errorDiv = $(`#${prefix}${formField}-error`);

        if ($input.length && $errorDiv.length) {
            $input.addClass('is-invalid');
            $errorDiv.text(messages[0]).show();
        }
    }
}


function clearFormErrors(formId) {
    const $form = $(`#${formId}`);
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.invalid-feedback').text('').hide();
}

// -------------------- Utility Functions --------------------
function formatDate(dateString) {
    const date = new Date(dateString);
    const today = new Date();
    const tomorrow = new Date();
    tomorrow.setDate(today.getDate() + 1);

    today.setHours(0, 0, 0, 0);
    tomorrow.setHours(0, 0, 0, 0);
    date.setHours(0, 0, 0, 0);

    if (date.getTime() === today.getTime()) return 'Today';
    if (date.getTime() === tomorrow.getTime()) return 'Tomorrow';
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

function escapeHtml(text) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return text.replace(/[&<>"']/g, m => map[m]);
}