<?php
// กำหนดการเชื่อมต่อฐานข้อมูล MySQL (ByetHost)
$db_host = "sql203.byethost7.com";
$db_user = "b7_42173302";
$db_pass = "270166";
$db_name = "b7_42173302_auto";

// 1. เชื่อมต่อ MySQL Server พร้อมเลือกฐานข้อมูล
$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ตั้งค่า charset เป็น utf8mb4
$conn->set_charset("utf8mb4");

// 4. สร้างตารางต่างๆ
// 4.1 ตาราง pages (เนื้อหาหน้าเมนูโรงเรียน)
$sql_pages = "CREATE TABLE IF NOT EXISTS `pages` (
    `id` VARCHAR(50) PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `content` LONGTEXT,
    `image` VARCHAR(255) DEFAULT '',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql_pages);

// ตรวจสอบและเพิ่มคอลัมน์ image กรณีมีตารางอยู่แล้ว
$check_col = $conn->query("SHOW COLUMNS FROM `pages` LIKE 'image'");
if ($check_col && $check_col->num_rows == 0) {
    $conn->query("ALTER TABLE `pages` ADD `image` VARCHAR(255) DEFAULT '' AFTER `content`");
}

// 4.2 ตาราง staff (ข้อมูลครูและบุคลากร)
$sql_staff = "CREATE TABLE IF NOT EXISTS `staff` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `position` VARCHAR(255) NOT NULL,
    `qualification` VARCHAR(255) DEFAULT '',
    `department` VARCHAR(100) NOT NULL,
    `photo` VARCHAR(255) DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql_staff);

// 4.3 ตาราง news (ข่าวประชาสัมพันธ์)
$sql_news = "CREATE TABLE IF NOT EXISTS `news` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `content` TEXT,
    `image` VARCHAR(255) DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql_news);

// 4.4 ตาราง gallery (ภาพกิจกรรม)
$sql_gallery = "CREATE TABLE IF NOT EXISTS `gallery` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `image` VARCHAR(255) DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql_gallery);

// 4.5 ตาราง visitor_counter (สถิติคนดูรายวัน)
$sql_visitor_counter = "CREATE TABLE IF NOT EXISTS `visitor_counter` (
    `visit_date` DATE PRIMARY KEY,
    `visit_count` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql_visitor_counter);

// 4.6 ตาราง visitor_ips (เก็บ IP กันนับซ้ำในแต่ละวัน)
$sql_visitor_ips = "CREATE TABLE IF NOT EXISTS `visitor_ips` (
    `ip` VARCHAR(45) NOT NULL,
    `visit_date` DATE NOT NULL,
    PRIMARY KEY (`ip`, `visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql_visitor_ips);

// 4.7 ตาราง settings (เก็บค่าตั้งค่าของเว็บ เช่น ป๊อปอัพ)
$sql_settings = "CREATE TABLE IF NOT EXISTS `settings` (
    `key_name` VARCHAR(50) PRIMARY KEY,
    `key_value` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql_settings);

// ป้อนข้อมูลตั้งต้นในตาราง settings หากยังไม่มี
$check_popup_img = $conn->query("SELECT COUNT(*) as cnt FROM `settings` WHERE `key_name` = 'popup_image'")->fetch_assoc();
if ($check_popup_img['cnt'] == 0) {
    $conn->query("INSERT INTO `settings` (`key_name`, `key_value`) VALUES ('popup_image', '')");
}
$check_popup_active = $conn->query("SELECT COUNT(*) as cnt FROM `settings` WHERE `key_name` = 'popup_active'")->fetch_assoc();
if ($check_popup_active['cnt'] == 0) {
    $conn->query("INSERT INTO `settings` (`key_name`, `key_value`) VALUES ('popup_active', '0')");
}

// 5. ป้อนข้อมูลตั้งต้นในตาราง pages หากข้อมูลว่างอยู่
$check_pages = $conn->query("SELECT COUNT(*) as cnt FROM `pages`")->fetch_assoc();
if ($check_pages['cnt'] == 0) {
    $default_pages = [
        'history' => ['ประวัติโรงเรียน', '<p>โรงเรียนบ้านนาหลวง ตั้งอยู่ตำบลนาหลวง อำเภอเมือง จังหวัดอุดรธานี ก่อตั้งขึ้นเพื่อขยายโอกาสทางการศึกษาให้แก่เยาวชนในท้องถิ่น...</p>'],
        'symbol' => ['สัญลักษณ์โรงเรียน', '<p>สัญลักษณ์โรงเรียนบ้านนาหลวงประกอบด้วยตราสัญลักษณ์ที่สะท้อนถึงการศึกษา คุณธรรม และปัญญา...</p>'],
        'vision' => ['วิสัยทัศน์/ปรัชญา', '<p><strong>วิสัยทัศน์:</strong> มุ่งมั่นพัฒนาการศึกษาสู่มาตรฐาน ปลูกฝังคุณธรรม นำเทคโนโลยี รักษาสิ่งแวดล้อม น้อมนำหลักปรัชญาของเศรษฐกิจพอเพียง</p><p><strong>ปรัชญา:</strong> สุวิชาโน ภวํ โหติ - ผู้รู้ดี เป็นผู้เจริญ</p>'],
        'mission' => ['พันธกิจ', '<ul><li>พัฒนาหลักสูตรและการเรียนการสอนเทียบเท่าระดับมาตรฐาน</li><li>ส่งเสริมการพัฒนาคุณธรรม จริยธรรม และค่านิยมที่พึงประสงค์</li><li>ส่งเสริมการนำเทคโนโลยีมาประยุกต์ใช้ในการจัดการศึกษา</li></ul>'],
        'structure' => ['โครงสร้างของโรงเรียน', '<p>โครงสร้างการบริหารงานโรงเรียนบ้านนาหลวง แบ่งออกเป็น 4 ฝ่ายหลัก: ฝ่ายวิชาการ, ฝ่ายงบประมาณ, ฝ่ายบริหารทั่วไป และฝ่ายบริหารงานบุคคล</p>'],
        'curriculum' => ['หลักสูตรที่เปิดสอน', '<p>หลักสูตรการเรียนการสอนเปิดสอนในระดับชั้นอนุบาลปีที่ 2 ถึง ชั้นประถมศึกษาปีที่ 6 ตามหลักสูตรแกนกลางการศึกษาขั้นพื้นฐาน พุทธศักราช 2551 (ปรับปรุง พ.ศ. 2560)</p>'],
        'executives' => ['ทำเนียบผู้บริหาร', '<p>รายนามผู้บริหารโรงเรียนบ้านนาหลวงตั้งแต่อดีตจนถึงปัจจุบัน...</p>'],
        'board' => ['คณะกรรมการสถานศึกษา', '<p>รายชื่อคณะกรรมการสถานศึกษาขั้นพื้นฐาน โรงเรียนบ้านนาหลวง ผู้มีบทบาทสำคัญในการขับเคลื่อนและสนับสนุนการศึกษา...</p>'],
        'students' => ['คณะกรรมการนักเรียน', '<p>สภานักเรียนโรงเรียนบ้านนาหลวง ประจำปีการศึกษาปัจจุบัน...</p>'],
        'buildings' => ['ข้อมูลอาคารสถานที่', '<p>โรงเรียนบ้านนาหลวงมีอาคารเรียน อาคารอเนกประสงค์ ห้องสมุด ห้องปฏิบัติการคอมพิวเตอร์ และพื้นที่กิจกรรมอย่างครอบคลุมเพื่อความปลอดภัยและประโยชน์สูงสุดของนักเรียน...</p>'],
        'emis' => ['ระบบสารสนเทศเพื่อการบริหารการศึกษา (Host สพฐ.)', '<p>ระบบจัดเก็บข้อมูลนักเรียนรายบุคคล (DMC), ระบบกำหนดรหัสประจำตัวผู้เรียนเพื่อเข้ารับการบริการทางการศึกษา (G-code) และระบบสารสนเทศเพื่อการบริหารงานของ สพฐ. สามารถลิงก์เชื่อมโยงผ่านระบบควบคุมของ สพฐ. ได้ที่นี่</p>'],
        'admin_academic' => ['ฝ่ายบริหาร: วิชาการ', '<p>กลุ่มงานบริหารวิชาการ มุ่งมั่นพัฒนาคุณภาพผู้เรียน พัฒนาหลักสูตรสถานศึกษา และนวัตกรรมการจัดกิจกรรมการเรียนรู้...</p>'],
        'admin_budget' => ['ฝ่ายบริหาร: งบประมาณ', '<p>กลุ่มงานบริหารงบประมาณ ดำเนินการด้านการเงิน บัญชี พัสดุ และการบริหารสินทรัพย์อย่างโปร่งใส ตรวจสอบได้...</p>'],
        'admin_general' => ['ฝ่ายบริหาร: บริหารทั่วไป', '<p>กลุ่มงานบริหารทั่วไป ดำเนินงานด้านอาคารสถานที่ สัมพันธ์ชุมชน โภชนาการ และยานพาหนะ...</p>'],
        'admin_personnel' => ['ฝ่ายบริหาร: บริหารบุคคล', '<p>กลุ่มงานบริหารบุคคล ส่งเสริม พัฒนา และดูแลสวัสดิการของข้าราชการครูและบุคลากรทางการศึกษา...</p>'],
        'quality_assurance' => ['งานประกันคุณภาพการศึกษา', '<p>ระบบการประกันคุณภาพการศึกษาภายในสถานศึกษา เพื่อรองรับการประเมินคุณภาพภายนอกจาก สมศ. อย่างเป็นระบบ...</p>'],
        'achievement_school' => ['ผลงานโรงเรียน', '<p>รางวัลและเกียรติยศที่โรงเรียนบ้านนาหลวงได้รับจากการประกวดและประเมินผลในระดับต่างๆ...</p>'],
        'achievement_student' => ['ผลงานนักเรียน', '<p>ผลงานการแข่งขันทางวิชาการ กีฬา ศิลปหัตถกรรม และกิจกรรมสร้างสรรค์สังคมของนักเรียนโรงเรียนบ้านนาหลวง...</p>'],
        'achievement_staff' => ['ผลงานครูและบุคลากร', '<p>ผลงานและนวัตกรรมทางการศึกษาของข้าราชการครูและบุคลากรทางการศึกษาที่ได้รับรางวัลในระดับต่างๆ...</p>']
    ];

    $stmt = $conn->prepare("INSERT INTO `pages` (`id`, `title`, `content`) VALUES (?, ?, ?)");
    foreach ($default_pages as $id => $data) {
        $stmt->bind_param("sss", $id, $data[0], $data[1]);
        $stmt->execute();
    }
    $stmt->close();
}

// 6. ป้อนข้อมูลตั้งต้นในตาราง staff หากข้อมูลว่างอยู่
$check_staff = $conn->query("SELECT COUNT(*) as cnt FROM `staff`")->fetch_assoc();
if ($check_staff['cnt'] == 0) {
    $default_staff = [
        ['นางกาญจนา บุญเงิน', 'ผู้อำนวยการโรงเรียน', 'ผู้อำนวยการชำนาญการพิเศษ', 'ผู้บริหาร', 'avatar1.png'],
        ['นายฟ้าปะทาน นวลป้อง', 'ครู', 'ครูชำนาญการ', 'กลุ่มสาระการเรียนรู้วิทยาศาสตร์และเทคโนโลยี', 'avatar2.png'],
        ['นางสาวพัชราวลี คำเถื่อน', 'ครู', 'ครู', 'กลุ่มสาระการเรียนรู้คณิตศาสตร์', 'avatar3.png'],
        ['นางสาวสิรินารถ จันทเลิง', 'ครู', 'ครูชำนาญการ', 'กลุ่มสาระการเรียนรู้ภาษาไทย', 'avatar4.png'],
        ['นางเสาวลักษณ์ ศรีโคตร', 'ครู', 'ครูชำนาญการพิเศษ', 'กลุ่มสาระการเรียนรู้ภาษาต่างประเทศ', 'avatar5.png'],
        ['นางสาวกรรณิการ์ โคตรโยธี', 'ครูผู้ช่วย', '', 'กลุ่มสาระการเรียนรู้สังคมศึกษา ศาสนา และวัฒนธรรม', 'avatar6.png']
    ];

    $stmt = $conn->prepare("INSERT INTO `staff` (`name`, `position`, `qualification`, `department`, `photo`) VALUES (?, ?, ?, ?, ?)");
    foreach ($default_staff as $st) {
        $stmt->bind_param("sssss", $st[0], $st[1], $st[2], $st[3], $st[4]);
        $stmt->execute();
    }
    $stmt->close();
}

// ฟังก์ชันนับผู้เข้าชม (Unique Daily Visitor Counter)
function countVisitor($conn)
{
    $ip = $_SERVER['REMOTE_ADDR'];
    // ถ้าผ่าน proxy
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }

    $today = date('Y-m-d');

    // ตรวจสอบว่า IP นี้เข้าชมในวันนี้หรือยัง
    $stmt = $conn->prepare("SELECT COUNT(*) as visited FROM `visitor_ips` WHERE `ip` = ? AND `visit_date` = ?");
    $stmt->bind_param("ss", $ip, $today);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($res['visited'] == 0) {
        // เพิ่ม IP สำหรับวันนี้
        $stmt_insert = $conn->prepare("INSERT IGNORE INTO `visitor_ips` (`ip`, `visit_date`) VALUES (?, ?)");
        $stmt_insert->bind_param("ss", $ip, $today);
        $stmt_insert->execute();
        $stmt_insert->close();

        // ตรวจสอบและอัปเดตสถิติรายวัน
        $stmt_check = $conn->prepare("SELECT COUNT(*) as has_date FROM `visitor_counter` WHERE `visit_date` = ?");
        $stmt_check->bind_param("s", $today);
        $stmt_check->execute();
        $res_date = $stmt_check->get_result()->fetch_assoc();
        $stmt_check->close();

        if ($res_date['has_date'] == 0) {
            $stmt_init = $conn->prepare("INSERT INTO `visitor_counter` (`visit_date`, `visit_count`) VALUES (?, 1)");
            $stmt_init->bind_param("s", $today);
            $stmt_init->execute();
            $stmt_init->close();
        } else {
            $stmt_upd = $conn->prepare("UPDATE `visitor_counter` SET `visit_count` = `visit_count` + 1 WHERE `visit_date` = ?");
            $stmt_upd->bind_param("s", $today);
            $stmt_upd->execute();
            $stmt_upd->close();
        }
    }
}

// ฟังก์ชันดึงจำนวนผู้เข้าชมวันนี้และยอดรวมทั้งหมด
function getVisitorStats($conn)
{
    $today = date('Y-m-d');

    // จำนวนคนดูวันนี้
    $stmt_today = $conn->prepare("SELECT `visit_count` FROM `visitor_counter` WHERE `visit_date` = ?");
    $stmt_today->bind_param("s", $today);
    $stmt_today->execute();
    $res_today = $stmt_today->get_result()->fetch_assoc();
    $stmt_today->close();

    $today_count = $res_today ? $res_today['visit_count'] : 0;

    // ยอดรวมสะสมทั้งหมด
    $res_total = $conn->query("SELECT SUM(`visit_count`) as total_count FROM `visitor_counter`")->fetch_assoc();
    $total_count = $res_total['total_count'] ? $res_total['total_count'] : 0;

    return [
        'today' => $today_count,
        'total' => $total_count
    ];
}
?>