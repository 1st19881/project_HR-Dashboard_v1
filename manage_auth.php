<?php
// manage_auth.php
session_start();
// ตรวจสอบสิทธิ์เบื้องต้น (ถ้ามีระบบ auth อยู่แล้ว)
// require_once 'includes/auth_check.php';

$pageTitle = "จัดการสิทธิ์การใช้งาน - HR Dashboard";
$currentPage = "manage_auth";
$pageScript = "assets/js/manage_auth.js";

include 'includes/header.php';
?>

<div class="container-fluid px-4 py-4">
    <!-- Header Page -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">จัดการสิทธิ์เข้าใช้งานระบบ</h1>
            <p class="text-muted small mb-0">เพิ่ม ลบ หรือแก้ไขสิทธิ์การใช้งานระบบ HR Dashboard</p>
        </div>
        <button class="btn btn-primary d-flex align-items-center mt-3 mt-sm-0" onclick="openAddModal()">
            <i class="fa-solid fa-user-plus me-2"></i> เพิ่มผู้ใช้งาน
        </button>
    </div>

    <!-- Stats Summary (Optional) -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-3 px-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary-subtle text-primary p-3 rounded-4 me-3">
                            <i class="fa-solid fa-users fs-4"></i>
                        </div>
                        <div>
                            <div class="small text-muted">ผู้ใช้งานทั้งหมด</div>
                            <div class="h4 mb-0 fw-bold" id="stat-total-users">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-3 px-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-success-subtle text-success p-3 rounded-4 me-3">
                            <i class="fa-solid fa-user-check fs-4"></i>
                        </div>
                        <div>
                            <div class="small text-muted">เปิดใช้งาน</div>
                            <div class="h4 mb-0 fw-bold" id="stat-active-users">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="authTable" class="table table-hover align-middle mb-0" style="width:100%">
                    <thead class="bg-light py-3">
                        <tr>
                            <th class="ps-4">พนักงาน</th>
                            <th>ระดับการเข้าถึง</th>
                            <th>ประเภท</th>
                            <th>กลุ่มโปรแกรม</th>
                            <th>สถานะ</th>
                            <th>วันที่สร้าง</th>
                            <th class="text-end pe-4">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody id="authTableBody">
                        <!-- Data will be loaded via AJAX -->
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                                กำลังโหลดข้อมูล...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pt-4 px-4 pb-2">
                <h5 class="modal-title fw-bold" id="authModalTitle">เพิ่มผู้ใช้งานระบบ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="authForm">
                <input type="hidden" id="aut_id" name="aut_id">
                <div class="modal-body px-4 pb-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">รหัสพนักงาน <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-id-card text-muted"></i></span>
                            <input type="text" class="form-control bg-light border-start-0" id="codempid" name="codempid" placeholder="ระบุรหัสพนักงาน" required>
                            <button class="btn btn-outline-secondary" type="button" id="btn-search-emp" title="ค้นหาชื่อ">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ชื่อพนักงาน</label>
                        <input type="text" class="form-control" id="aut_name" name="aut_name" placeholder="ชื่อจะแสดงหลังจากใส่รหัสพนักงาน" readonly>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">ระดับสิทธิ์ (Level)</label>
                            <select class="form-select" id="aut_level" name="aut_level">
                                <option value="9">9 - เข้าใช้งานทั่วไป</option>
                                <option value="99">99 - ผู้ดูแลระบบ (Manage Auth)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">ประเภท</label>
                            <select class="form-select" id="aut_type" name="aut_type">
                                <option value="User">User</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">กลุ่มโปรแกรม (Privilege)</label>
                        <input type="text" class="form-control" id="aut_privilege" name="aut_privilege" value="hr_dashboard" readonly>
                    </div>
                    <div class="mb-0 mt-4">
                        <div class="form-check form-switch p-0 d-flex align-items-center justify-content-between border rounded-3 p-3 bg-light">
                            <label class="form-check-label fw-bold mb-0" for="aut_active">สถานะการใช้งานเปิดใช้งาน</label>
                            <input class="form-check-input ms-0" type="checkbox" role="switch" id="aut_active" name="aut_active" checked value="Y">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary px-4">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
