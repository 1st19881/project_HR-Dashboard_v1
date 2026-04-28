<?php
// HeadCount.php
require_once 'includes/auth_check.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'HR Dashboard - HeadCount';
$currentPage = 'headcount';
$pageScript = 'assets/js/headcount.js';

include 'includes/header.php';
?>

<div class="dashboard-container">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">HeadCount Analytics</h1>
            <p class="text-muted mb-0 small">วิเคราะห์ข้อมูลกำลังคนเชิงลึกและการกระจายสมดุล</p>
        </div>
    </div>

    <!-- Row 1: Filters -->
    <div class="row">
        <!-- Month Filter -->
        <div class="col-lg-5 col-md-12">
            <div class="filter-card">
                <div class="d-flex flex-wrap" id="monthFilter">
                    <button class="month-btn active" data-month="">--</button>
                    <button class="month-btn" data-month="01">Jan</button>
                    <button class="month-btn" data-month="02">Feb</button>
                    <button class="month-btn" data-month="03">Mar</button>
                    <button class="month-btn" data-month="04">Apr</button>
                    <button class="month-btn" data-month="05">May</button>
                    <button class="month-btn" data-month="06">Jun</button>
                    <button class="month-btn" data-month="07">Jul</button>
                    <button class="month-btn" data-month="08">Aug</button>
                    <button class="month-btn" data-month="09">Sep</button>
                    <button class="month-btn" data-month="10">Oct</button>
                    <button class="month-btn" data-month="11">Nov</button>
                    <button class="month-btn" data-month="12">Dec</button>
                </div>
            </div>
        </div>

        <!-- Dropdown Filters -->
        <div class="col-lg-7 col-md-12">
            <div class="filter-card">
                <div class="row g-2">
                    <div class="col-6 col-sm-4 col-lg">
                        <label class="form-label small text-muted mb-1 fw-bold">Plant</label>
                        <select class="form-select form-select-sm shadow-none" id="filterPlant">
                            <option value="">เลือกทั้งหมด</option>
                            <option value="SAAB">SAAB</option>
                            <option value="SAB">SAB</option>
                            <option value="SAM">SAM</option>
                            <option value="SATC">SATC</option>
                            <option value="SDC">SDC</option>
                            <option value="SLAB">SLAB</option>
                            <option value="SRAB">SRAB</option>
                            <option value="SRDC">SRDC</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-4 col-lg">
                        <label class="form-label small text-muted mb-1 fw-bold">Employee Type</label>
                        <select class="form-select form-select-sm shadow-none" id="filterEmpType">
                            <option value="">เลือกทั้งหมด</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-4 col-lg">
                        <label class="form-label small text-muted mb-1 fw-bold">Function</label>
                        <select class="form-select form-select-sm shadow-none" id="filterFunction">
                            <option value="">ทั้งหมด</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-lg">
                        <label class="form-label small text-muted mb-1 fw-bold">Employee Category</label>
                        <select class="form-select form-select-sm shadow-none" id="filterEmpCategory">
                            <option value="">เลือกทั้งหมด</option>
                        </select>
                    </div>
                    <div class="col-6 col-sm-6 col-lg">
                        <label class="form-label small text-muted mb-1 fw-bold">Department</label>
                        <select class="form-select form-select-sm shadow-none" id="filterDepartment">
                            <option value="">ทั้งหมด</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: KPI Summaries -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-sm-4 col-md-2 col-lg">
            <div class="kpi-card">
                <div class="kpi-title">PERM</div>
                <div class="kpi-value" id="kpi-perm">...</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-2 col-lg">
            <div class="kpi-card">
                <div class="kpi-title">PWC</div>
                <div class="kpi-value" id="kpi-pwc">...</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-2 col-lg">
            <div class="kpi-card">
                <div class="kpi-title">SUB Thai</div>
                <div class="kpi-value" id="kpi-sub-thai">...</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-2 col-lg">
            <div class="kpi-card">
                <div class="kpi-title">SUB Myanmar</div>
                <div class="kpi-value" id="kpi-sub-mm">...</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-2 col-lg">
            <div class="kpi-card">
                <div class="kpi-title">SUB Cambodia</div>
                <div class="kpi-value" id="kpi-sub-cam">...</div>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-2 col-lg">
            <div class="kpi-card">
                <div class="kpi-title">OTHER</div>
                <div class="kpi-value" id="kpi-other">...</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3 col-lg-auto">
            <!-- Gender KPI Card -->
            <div class="kpi-card flex-row align-items-center justify-content-around py-1">
                <div class="text-center px-2">
                    <i class="fa-solid fa-person fa-2x mb-1" style="color: #333;"></i>
                    <div class="kpi-title mb-0">Male</div>
                    <div class="kpi-value fs-5" id="kpi-male-pct">...</div>
                </div>
                <div class="text-center px-2">
                    <i class="fa-solid fa-person-dress fa-2x mb-1" style="color: #333;"></i>
                    <div class="kpi-title mb-0">Female</div>
                    <div class="kpi-value fs-5" id="kpi-female-pct">...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Headcount Trend -->
    <div class="row mb-1">
        <div class="col-12">
            <div class="chart-card mb-3 pb-1">
                <div class="chart-card-title d-flex justify-content-between align-items-center">
                    <span>Headcount Trend</span>
                    <select class="form-select form-select-sm shadow-none" id="filterTrendYear" style="width:auto; font-size:12px;">
                        <?php 
                            $curYear = (int)date('Y');
                            for ($y = $curYear; $y >= $curYear - 2; $y--) {
                                $sel = ($y == $curYear) ? 'selected' : '';
                                echo "<option value=\"$y\" $sel>$y</option>";
                            }
                        ?>
                    </select>
                </div>
                <div id="trendChart-wrap" style="height: 220px;"><canvas id="trendChart"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Row 4: Breakdown 1 -->
    <div class="row g-3 mb-1">
        <div class="col-12 col-md-5">
            <div class="chart-card mb-3">
                <div class="chart-card-title">Headcount By Plant</div>
                <div id="plantChart-wrap" style="height: 280px;"><canvas id="plantChart"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-md-7">
            <div class="chart-card mb-3">
                <div class="chart-card-title">Headcount By Employee Type</div>
                <div id="typeChart-wrap" style="height: 280px; position: relative;"><canvas id="typeChart"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Row 5: Breakdown 2 -->
    <div class="row g-3 mb-1">
        <div class="col-12 col-md-7">
            <div class="chart-card mb-3">
                <div class="chart-card-title">Headcount By Function</div>
                <div id="functionChart-wrap" style="height: 280px;"><canvas id="functionChart"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-md-5">
            <div class="chart-card mb-3">
                <div class="chart-card-title">Headcount By Age</div>
                <div id="ageChart-wrap" style="height: 280px;"><canvas id="ageChart"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Row 6: Employee Data Table -->
    <div class="row">
        <div class="col-12">
            <div class="data-table-container">
                <div class="table-responsive">
                    <table id="employeeTable" class="table table-hover mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th>Plant</th>
                                <th>Employee ID.</th>
                                <th>Full Name</th>
                                <th>Employee Category</th>
                                <th>Category(By Nationality)</th>
                                <th>Function(Short Name)</th>
                                <th>Department(Short Name)</th>
                                <th>Section</th>
                                <th>Cost Center</th>
                                <th>Band</th>
                                <th>Grade</th>
                                <th>Position Group</th>
                                <th>Years of Service</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Debug Section (Optional SQL View) -->
    <div class="row mt-4 mb-5">
        <div class="col-12 text-center">
            <button class="btn btn-sm btn-outline-secondary opacity-50" type="button" data-bs-toggle="collapse" data-bs-target="#queryDebug" aria-expanded="false">
                <i class="fa-solid fa-code me-2"></i>View SQL Query
            </button>
            <div class="collapse mt-3" id="queryDebug">
                <div class="card card-body text-start bg-dark text-light font-monospace small" style="max-height: 400px; overflow-y: auto;">
                    <h6 class="text-info border-bottom border-secondary pb-1">Executed Queries:</h6>
                    <div id="sqlDisplay">Loading...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
