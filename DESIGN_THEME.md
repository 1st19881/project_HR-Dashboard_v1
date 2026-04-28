# HR Dashboard — DESIGN THEME

เอกสารระบบออกแบบ (Design System) สำหรับ HR Dashboard

---

## 🎨 Color Palette

| ชื่อ | Hex | ใช้ที่ไหน |
|---|---|---|
| **Background** | `#f4f6f9` | พื้นหลังทั้งหน้า |
| **Card White** | `#ffffff` | พื้นหลัง KPI / Chart / Table card |
| **Border** | `#dee2e6` | ขอบ Card ทุกประเภท |
| **Text Primary** | `#212529` | ตัวเลข KPI, ข้อความหลัก |
| **Text Secondary** | `#495057` | หัวตาราง, Label |
| **Text Muted** | `#6c757d` | KPI Title, Description |
| **Month Active** | `#212529` | ปุ่มกดเดือนที่ Active |
| **Shadow** | `rgba(0,0,0,0.06)` | box-shadow ทุก Card |

### Chart Color Map (Employee Type)
| Category | Color |
|---|---|
| PERM | `#4361EE` (Blue) |
| PWC | `#7B2FBE` (Purple) |
| SUB Thai | `#E63946` (Red) |
| SUB Myanmar | `#F4A261` (Orange) |
| SUB Cambodia | `#2A9D8F` (Teal) |
| OTHER | `#ADB5BD` (Gray) |

---

## 🔤 Typography

| Element | Font | Size | Weight |
|---|---|---|---|
| **Base** | Inter (Google Fonts) | 14px | 400 |
| **KPI Value** | Inter | 1.4–1.6rem | 700 |
| **KPI Title** | Inter | 0.7rem | 600 |
| **Table Header** | Inter | 0.77rem | 600 |
| **Table Cell** | Inter | 0.78rem | 400 |
| **Chart Title** | Inter | 0.88rem | 600 |
| **Month Button** | Inter | 0.8rem | 400 |

---

## 📐 Spacing & Border Radius

| Component | Padding | Border Radius |
|---|---|---|
| `.dashboard-container` | 16px (Desktop: 20–24px) | — |
| `.filter-card` | 12px 15px | 6px |
| `.kpi-card` | 12px 14px | 6px |
| `.chart-card` | 16px (Mobile: 10px) | 6px |
| `.data-table-container` | 0 | 6px |
| `.month-btn` | 5px 10px | 4px |

---

## 📱 Responsive Breakpoints

| Breakpoint | Screen Width | KPI Layout | Filter Layout | Chart Height |
|---|---|---|---|---|
| **Mobile** | < 576px | 2 col `col-6` | 2 per row | 180–220px |
| **Tablet** | 576–767px | 2–3 col `col-sm-4` | 2–3 per row | 220–280px |
| **Tablet L** | 768–1199px | 3–6 col `col-md-2` | Bootstrap grid | 280px |
| **Desktop** | ≥ 1200px | Auto `col-lg` | Auto `col-lg` | 280px |
| **XL Desktop** | ≥ 1400px | Auto `col-lg` | Auto `col-lg` | 280px |

### Bootstrap Grid Classes ที่ใช้

```html
<!-- KPI Cards -->
<div class="col-6 col-sm-4 col-md-2 col-lg">

<!-- Filter Dropdowns -->
<div class="col-6 col-sm-4 col-lg">

<!-- Charts -->
<div class="col-12 col-md-5">   <!-- Donut -->
<div class="col-12 col-md-7">   <!-- Bar -->

<!-- DataTable -->
<div class="table-responsive">  <!-- auto horizontal scroll -->
```

---

## 🃏 Component Specs

### KPI Card
```css
.kpi-card {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 12px 14px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    transition: box-shadow 0.2s;
}
.kpi-card:hover { box-shadow: 0 3px 10px rgba(0,0,0,0.10); }
```

### Chart Card
```css
.chart-card {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 16px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
}
```

### DataTable
```css
.data-table-container {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch; /* smooth scroll on iOS */
}
.table th { position: sticky; top: 0; z-index: 1; white-space: nowrap; }
.table td { white-space: nowrap; }
```

### Month Button
```css
.month-btn        { border: 1px solid #ced4da; background: #fff; border-radius: 4px; }
.month-btn:hover  { background: #e9ecef; }
.month-btn.active { background: #212529; color: #fff; }
```

---

## 📊 Chart Specifications

### 1. Headcount Trend — `trendChart`
- **Type**: Line (Area)
- **Height**: 220px (wrap: `#trendChart-wrap`)
- **Options**: Gradient fill, tension 0.4, datalabels แสดงตัวเลข

### 2. Headcount By Employee Type — `typeChart`
- **Type**: Doughnut
- **Height**: 280px (wrap: `#typeChart-wrap`)
- **Custom Plugin**: `calloutLines` (L-shape pointer lines), `centerText` (Total Headcount)
- **cutout**: 60%

### 3. Headcount By Function — `functionChart`
- **Type**: Bar
- **Height**: 280px (wrap: `#functionChart-wrap`)
- **Orientation**: Vertical, Red gradient

### 4. Turnover Rate — `turnoverChart`
- **Type**: Bar
- **Height**: 220px (wrap: `#turnoverChart-wrap`)
- **Orientation**: Vertical, Blue gradient

---

## 🖨️ Print Media Query
- ซ่อน Filter Card, Month Buttons, Navbar
- ลบ box-shadow, คงไว้แค่ border สีอ่อน
- ขนาดตัวอักษรตาราง 0.7rem

---

*บันทึกล่าสุด: 23 เมษายน 2026*
