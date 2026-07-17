<?php
require_once 'header.php';

// ฟังก์ชันสร้างรูปประจำตัว SVG ไดนามิก กรณีไม่มีการอัปโหลดรูปภาพ
function getAvatarSvg($name, $dept) {
    $hash = md5($name);
    // ชุดสีที่หลากหลาย สอดคล้องกับความต้องการของผู้ใช้
    $colors = ['#4a154b', '#1a365d', '#00b4d8', '#ffb703', '#2a9d8f', '#e76f51', '#7209b7', '#3f37c9'];
    $color_idx = hexdec(substr($hash, 0, 1)) % count($colors);
    $bg_color = $colors[$color_idx];
    
    // ดึงชื่อย่อเพื่อไปแสดงผล (ตัดคำนำหน้าออก)
    $clean_name = str_replace(['นาย', 'นางสาว', 'นาง', 'เด็กชาย', 'เด็กหญิง', 'ด.ช.', 'ด.ญ.'], '', $name);
    $initial = mb_substr(trim($clean_name), 0, 2);
    
    return '
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" style="width:100%; height:100%; display:block;">
        <defs>
            <linearGradient id="grad_' . $hash . '" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:' . $bg_color . ';stop-opacity:1" />
                <stop offset="100%" style="stop-color:#1e293b;stop-opacity:1" />
            </linearGradient>
        </defs>
        <circle cx="60" cy="60" r="58" fill="url(#grad_' . $hash . ')" />
        <!-- ลายเส้นหัวและบ่าการ์ตูน -->
        <circle cx="60" cy="48" r="22" fill="#ffffff" opacity="0.15" />
        <path d="M 25,95 C 25,75 95,75 95,95 Z" fill="#ffffff" opacity="0.15" />
        <!-- อักษรย่อชื่อ -->
        <text x="60" y="64" fill="#ffffff" font-size="30" font-family="Itim" font-weight="bold" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($initial) . '</text>
    </svg>';
}

// โหลดรายชื่อกลุ่มสาระ/ฝ่ายงานที่มีอยู่ในบุคลากร เพื่อจัดหมวดหมู่
$depts_query = $conn->query("SELECT DISTINCT `department` FROM `staff` ORDER BY 
    CASE `department` 
        WHEN 'ผู้บริหาร' THEN 1 
        WHEN 'กลุ่มสาระการเรียนรู้ภาษาไทย' THEN 2
        WHEN 'กลุ่มสาระการเรียนรู้คณิตศาสตร์' THEN 3
        WHEN 'กลุ่มสาระการเรียนรู้วิทยาศาสตร์และเทคโนโลยี' THEN 4
        WHEN 'กลุ่มสาระการเรียนรู้สังคมศึกษา ศาสนา และวัฒนธรรม' THEN 5
        WHEN 'กลุ่มสาระการเรียนรู้สุขศึกษาและพลศึกษา' THEN 6
        WHEN 'กลุ่มสาระการเรียนรู้ศิลปะ' THEN 7
        WHEN 'กลุ่มสาระการเรียนรู้การงานอาชีพ' THEN 8
        WHEN 'กลุ่มสาระการเรียนรู้ภาษาต่างประเทศ' THEN 9
        ELSE 10 
    END ASC");
?>

<!-- โซนแนะนำความคืบหน้า (Breadcrumbs Area) -->
<section style="background: var(--blue-sky-grad); color: var(--white); padding: 40px 0; text-align: center; margin-bottom: 40px;">
    <div class="container">
        <h2 style="font-size: 32px; text-shadow: 1px 1px 4px rgba(0,0,0,0.2); margin-bottom: 10px;">
            ข้อมูลครูและบุคลากรทางการศึกษา
        </h2>
        <div style="font-size: 15px; opacity: 0.9;">
            <a href="index.php" style="color: var(--color-yellow); font-weight: bold;"><i class="fa-solid fa-house"></i> หน้าแรก</a> 
            <i class="fa-solid fa-chevron-right" style="font-size:10px; margin: 0 10px;"></i> 
            <span>ข้อมูลครูและบุคลากร</span>
        </div>
    </div>
</section>

<!-- เนื้อหารวมรายชื่อครูแยกประเภท -->
<div class="container section-padding" style="padding-top: 0; min-height: 500px;">
    <?php if ($depts_query && $depts_query->num_rows > 0): ?>
        <?php while ($dept = $depts_query->fetch_assoc()): 
            $dept_name = $dept['department'];
            // ดึงข้อมูลครูในกลุ่มสาระ/หมวดหมู่นี้
            $stmt = $conn->prepare("SELECT * FROM `staff` WHERE `department` = ? ORDER BY `id` ASC");
            $stmt->bind_param("s", $dept_name);
            $stmt->execute();
            $staff_result = $stmt->get_result();
            ?>
            <div class="staff-dept-section">
                <h3 class="dept-title"><i class="fa-solid fa-user-group"></i> <?= htmlspecialchars($dept_name); ?></h3>
                
                <div class="staff-grid">
                    <?php while ($teacher = $staff_result->fetch_assoc()): ?>
                        <div class="staff-card">
                            <div class="staff-avatar-container">
                                <?php 
                                $photo_path = 'uploads/' . $teacher['photo'];
                                if (!empty($teacher['photo']) && file_exists($photo_path)): 
                                ?>
                                    <img src="<?= htmlspecialchars($photo_path); ?>" alt="<?= htmlspecialchars($teacher['name']); ?>">
                                <?php else: ?>
                                    <?= getAvatarSvg($teacher['name'], $teacher['department']); ?>
                                <?php endif; ?>
                            </div>
                            
                            <div class="staff-name"><?= htmlspecialchars($teacher['name']); ?></div>
                            <div class="staff-position"><?= htmlspecialchars($teacher['position']); ?></div>
                            
                            <?php if (!empty($teacher['qualification'])): ?>
                                <div class="staff-qualification">(<?= htmlspecialchars($teacher['qualification']); ?>)</div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php 
            $stmt->close();
        endwhile; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 40px; background: var(--white); border-radius: var(--border-radius); box-shadow: var(--card-shadow);">
            <p style="color: var(--text-muted);">ไม่พบข้อมูลบุคลากรในฐานข้อมูล กรุณาเพิ่มข้อมูลผู้บริหารและคุณครูในระบบแอดมิน</p>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'footer.php';
?>
