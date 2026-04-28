/**
 * manage_auth.js
 * จัดการหน้าจอการจัดสิทธิ์ผู้ใช้งาน
 */

$(document).ready(function() {
    loadAuthData();

    // ค้นหาชื่อพนักงานเมื่อเปลี่ยนรหัสพนักงาน
    $('#codempid').on('blur', function() {
        fetchEmployeeName($(this).val());
    });

    $('#btn-search-emp').on('click', function() {
        fetchEmployeeName($('#codempid').val());
    });

    // จัดการ Submit Form
    $('#authForm').on('submit', function(e) {
        e.preventDefault();
        saveAuth();
    });
});

let authDataTable;

function loadAuthData() {
    fetch('api/manage_auth.php?action=list')
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => { throw new Error(text) });
            }
            return response.json();
        })
        .then(resp => {
            if (resp.status === 'success') {
                renderAuthTable(resp.data);
                updateStats(resp.data);
            } else {
                Swal.fire('Error', resp.message, 'error');
            }
        })
        .catch(err => {
            console.error('Error loading auth data:', err);
            $('#authTableBody').html(`<tr><td colspan="7" class="text-center text-danger py-5"><i class="fa-solid fa-triangle-exclamation me-2"></i> ไม่สามารถโหลดข้อมูลได้: ${err.message}</td></tr>`);
            Swal.fire('Error', 'เกิดข้อผิดพลาดในการโหลดข้อมูล: ' + err.message, 'error');
        });
}

function renderAuthTable(data) {
    if ($.fn.DataTable.isDataTable('#authTable')) {
        $('#authTable').DataTable().destroy();
    }

    const tbody = $('#authTableBody');
    tbody.empty();

    data.forEach(item => {
        const statusBadge = item.AUT_ACTIVE === 'Y' 
            ? '<span class="badge bg-success-subtle text-success px-3">Active</span>' 
            : '<span class="badge bg-danger-subtle text-danger px-3">Inactive</span>';
        
        const levelBadge = item.AUT_LEVEL == 99
            ? '<span class="badge bg-primary px-3">99 - Admin</span>'
            : '<span class="badge bg-secondary px-3">9 - User</span>';

        const row = `
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-light p-2 rounded-circle me-3">
                            <i class="fa-solid fa-user text-muted"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">${item.AUT_NAME}</div>
                            <div class="small text-muted">${item.CODEMPID}</div>
                        </div>
                    </div>
                </td>
                <td>${levelBadge}</td>
                <td><span class="text-uppercase small fw-bold">${item.AUT_TYPE}</span></td>
                <td><code class="small">${item.AUT_PRIVILEGE}</code></td>
                <td>${statusBadge}</td>
                <td class="small text-muted">${item.CREATE_DATE_FMT}</td>
                <td class="text-end pe-4">
                    <button class="btn btn-sm btn-outline-primary border-0 me-1" onclick='editAuth(${JSON.stringify(item)})'>
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger border-0" onclick="deleteAuth('${item.AUT_ID}')">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });

    authDataTable = $('#authTable').DataTable({
        pageLength: 10,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "ค้นหาผู้ใช้งาน...",
            lengthMenu: "แสดง _MENU_ รายการ",
            info: "แสดง _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
            paginate: {
                previous: '<i class="fa-solid fa-chevron-left"></i>',
                next: '<i class="fa-solid fa-chevron-right"></i>'
            }
        },
        dom: '<"d-flex justify-content-between align-items-center px-4 py-3"f>t<"d-flex justify-content-between align-items-center px-4 py-3"ip>',
    });
}

function updateStats(data) {
    $('#stat-total-users').text(data.length);
    $('#stat-active-users').text(data.filter(i => i.AUT_ACTIVE === 'Y').length);
}

function fetchEmployeeName(codempid) {
    if (!codempid) return;
    
    fetch(`api/manage_auth.php?action=get_emp&codempid=${codempid}`)
        .then(res => res.json())
        .then(resp => {
            if (resp.status === 'success') {
                $('#aut_name').val(resp.name);
            } else {
                $('#aut_name').val('');
                Swal.fire({
                    icon: 'warning',
                    title: 'คำแจ้งเตือน',
                    text: resp.message,
                    timer: 2000
                });
            }
        })
        .catch(err => {
            console.error('Error fetching employee:', err);
            $('#aut_name').val('');
        });
}

function openAddModal() {
    $('#authModalTitle').text('เพิ่มผู้ใช้งานระบบ');
    $('#authForm')[0].reset();
    $('#aut_id').val('');
    $('#aut_active').prop('checked', true);
    $('#codempid').prop('readOnly', false);
    
    const modal = new bootstrap.Modal(document.getElementById('authModal'));
    modal.show();
}

function editAuth(item) {
    $('#authModalTitle').text('แก้ไขข้อมูลผู้ใช้งาน');
    $('#aut_id').val(item.AUT_ID);
    $('#codempid').val(item.CODEMPID).prop('readOnly', true);
    $('#aut_name').val(item.AUT_NAME);
    $('#aut_level').val(item.AUT_LEVEL);
    $('#aut_type').val(item.AUT_TYPE || 'User');
    $('#aut_privilege').val(item.AUT_PRIVILEGE);
    $('#aut_active').prop('checked', item.AUT_ACTIVE === 'Y');

    const modal = new bootstrap.Modal(document.getElementById('authModal'));
    modal.show();
}

function saveAuth() {
    const formData = new FormData(document.getElementById('authForm'));
    // จัดการ Switch value
    if (!formData.has('aut_active')) {
        formData.append('aut_active', 'N');
    }

    fetch('api/manage_auth.php?action=save', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ',
                text: resp.message,
                timer: 1500,
                showConfirmButton: false
            });
            bootstrap.Modal.getInstance(document.getElementById('authModal')).hide();
            loadAuthData();
        } else {
            Swal.fire('Error', resp.message, 'error');
        }
    })
    .catch(err => console.error('Error saving auth:', err));
}

function deleteAuth(id) {
    Swal.fire({
        title: 'ยืนยันการลบ?',
        text: "คุณต้องการลบสิทธิ์การเข้าใช้งานนี้ใช่หรือไม่?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'ใช่, ลบเลย!',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('aut_id', id);

            fetch('api/manage_auth.php?action=delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(resp => {
                if (resp.status === 'success') {
                    Swal.fire('ลบแล้ว!', resp.message, 'success');
                    loadAuthData();
                } else {
                    Swal.fire('Error', resp.message, 'error');
                }
            });
        }
    });
}
