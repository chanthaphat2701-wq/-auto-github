-- SQL Script สำหรับการนำเข้าฐานข้อมูลโรงเรียนบ้านนาหลวง จ.อุดรธานี
-- สามารถนำเข้า (Import) ไฟล์นี้ผ่านทาง phpMyAdmin (http://localhost/phpmyadmin/) ได้โดยตรง

-- 1. ลบการสร้างฐานข้อมูล เนื่องจากใช้ Shared Hosting (ByetHost) ที่มีฐานข้อมูลสำเร็จรูปอยู่แล้ว
-- (ให้เลือกฐานข้อมูล b7_42173302_auto ใน phpMyAdmin ก่อนกด Import)


-- 2. สร้างตารางเก็บข้อมูลเนื้อหาเมนูโรงเรียน (19 เมนู)
CREATE TABLE IF NOT EXISTS `pages` (
  `id` VARCHAR(50) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT,
  `image` VARCHAR(255) DEFAULT '',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. ป้อนข้อมูลตั้งต้นในตาราง pages
INSERT INTO `pages` (`id`, `title`, `content`) VALUES
('history', 'ประวัติโรงเรียน', '<p>โรงเรียนบ้านนาหลวง ตั้งอยู่ตำบลนาหลวง อำเภอเมือง จังหวัดอุดรธานี ก่อตั้งขึ้นเพื่อขยายโอกาสทางการศึกษาให้แก่เยาวชนในท้องถิ่น...</p>'),
('symbol', 'สัญลักษณ์โรงเรียน', '<p>สัญลักษณ์โรงเรียนบ้านนาหลวงประกอบด้วยตราสัญลักษณ์ที่สะท้อนถึงการศึกษา คุณธรรม และปัญญา...</p>'),
('vision', 'วิสัยทัศน์/ปรัชญา', '<p><strong>วิสัยทัศน์:</strong> มุ่งมั่นพัฒนาการศึกษาสู่มาตรฐาน ปลูกฝังคุณธรรม นำเทคโนโลยี รักษาสิ่งแวดล้อม น้อมนำหลักปรัชญาของเศรษฐกิจพอเพียง</p><p><strong>ปรัชญา:</strong> สุวิชาโน ภวํ โหติ - ผู้รู้ดี เป็นผู้เจริญ</p>'),
('mission', 'พันธกิจ', '<ul><li>พัฒนาหลักสูตรและการเรียนการสอนเทียบเท่าระดับมาตรฐาน</li><li>ส่งเสริมการพัฒนาคุณธรรม จริยธรรม และค่านิยมที่พึงประสงค์</li><li>ส่งเสริมการนำเทคโนโลยีมาประยุกต์ใช้ในการจัดการศึกษา</li></ul>'),
('structure', 'โครงสร้างของโรงเรียน', '<p>โครงสร้างการบริหารงานโรงเรียนบ้านนาหลวง แบ่งออกเป็น 4 ฝ่ายหลัก: ฝ่ายวิชาการ, ฝ่ายงบประมาณ, ฝ่ายบริหารทั่วไป และฝ่ายบริหารงานบุคคล</p>'),
('curriculum', 'หลักสูตรที่เปิดสอน', '<p>หลักสูตรการเรียนการสอนเปิดสอนในระดับชั้นอนุบาลปีที่ 2 ถึง ชั้นประถมศึกษาปีที่ 6 ตามหลักสูตรแกนกลางการศึกษาขั้นพื้นฐาน พุทธศักราช 2551 (ปรับปรุง พ.ศ. 2560)</p>'),
('executives', 'ทำเนียบผู้บริหาร', '<p>รายนามผู้บริหารโรงเรียนบ้านนาหลวงตั้งแต่อดีตจนถึงปัจจุบัน...</p>'),
('board', 'คณะกรรมการสถานศึกษา', '<p>รายชื่อคณะกรรมการสถานศึกษาขั้นพื้นฐาน โรงเรียนบ้านนาหลวง ผู้มีบทบาทสำคัญในการขับเคลื่อนและสนับสนุนการศึกษา...</p>'),
('students', 'คณะกรรมการนักเรียน', '<p>สภานักเรียนโรงเรียนบ้านนาหลวง ประจำปีการศึกษาปัจจุบัน...</p>'),
('buildings', 'ข้อมูลอาคารสถานที่', '<p>โรงเรียนบ้านนาหลวงมีอาคารเรียน อาคารอเนกประสงค์ ห้องสมุด ห้องปฏิบัติการคอมพิวเตอร์ และพื้นที่กิจกรรมอย่างครอบคลุมเพื่อความปลอดภัยและประโยชน์สูงสุดของนักเรียน...</p>'),
('emis', 'ระบบสารสนเทศเพื่อการบริหารการศึกษา (Host สพฐ.)', '<p>ระบบจัดเก็บข้อมูลนักเรียนรายบุคคล (DMC), ระบบกำหนดรหัสประจำตัวผู้เรียนเพื่อเข้ารับการบริการทางการศึกษา (G-code) และระบบสารสนเทศเพื่อการบริหารงานของ สพฐ. สามารถลิงก์เชื่อมโยงผ่านระบบควบคุมของ สพฐ. ได้ที่นี่</p>'),
('admin_academic', 'ฝ่ายบริหาร: วิชาการ', '<p>กลุ่มงานบริหารวิชาการ มุ่งมั่นพัฒนาคุณภาพผู้เรียน พัฒนาหลักสูตรสถานศึกษา และนวัตกรรมการจัดกิจกรรมการเรียนรู้...</p>'),
('admin_budget', 'ฝ่ายบริหาร: งบประมาณ', '<p>กลุ่มงานบริหารงบประมาณ ดำเนินการด้านการเงิน บัญชี พัสดุ และการบริหารสินทรัพย์อย่างโปร่งใส ตรวจสอบได้...</p>'),
('admin_general', 'ฝ่ายบริหาร: บริหารทั่วไป', '<p>กลุ่มงานบริหารทั่วไป ดำเนินงานด้านอาคารสถานที่ สัมพันธ์ชุมชน โภชนาการ และยานพาหนะ...</p>'),
('admin_personnel', 'ฝ่ายบริหาร: บริหารบุคคล', '<p>กลุ่มงานบริหารบุคคล ส่งเสริม พัฒนา และดูแลสวัสดิการของข้าราชการครูและบุคลากรทางการศึกษา...</p>'),
('quality_assurance', 'งานประกันคุณภาพการศึกษา', '<p>ระบบการประกันคุณภาพการศึกษาภายในสถานศึกษา เพื่อรองรับการประเมินคุณภาพภายนอกจาก สมศ. อย่างเป็นระบบ...</p>'),
('achievement_school', 'ผลงานโรงเรียน', '<p>รางวัลและเกียรติยศที่โรงเรียนบ้านนาหลวงได้รับจากการประกวดและประเมินผลในระดับต่างๆ...</p>'),
('achievement_student', 'ผลงานนักเรียน', '<p>ผลงานการแข่งขันทางวิชาการ กีฬา ศิลปหัตถกรรม และกิจกรรมสร้างสรรค์สังคมของนักเรียนโรงเรียนบ้านนาหลวง...</p>'),
('achievement_staff', 'ผลงานครูและบุคลากร', '<p>ผลงานและนวัตกรรมทางการศึกษาของข้าราชการครูและบุคลากรทางการศึกษาที่ได้รับรางวัลในระดับต่างๆ...</p>')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 4. สร้างตารางเก็บข้อมูลครูและบุคลากร
CREATE TABLE IF NOT EXISTS `staff` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `position` VARCHAR(255) NOT NULL,
  `qualification` VARCHAR(255) DEFAULT '',
  `department` VARCHAR(100) NOT NULL,
  `photo` VARCHAR(255) DEFAULT '',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. ป้อนข้อมูลบุคลากรตั้งต้น 6 ท่านตามที่โจทย์ระบุ
INSERT INTO `staff` (`id`, `name`, `position`, `qualification`, `department`, `photo`) VALUES
(1, 'นางกาญจนา บุญเงิน', 'ผู้อำนวยการโรงเรียน', 'ผู้อำนวยการชำนาญการพิเศษ', 'ผู้บริหาร', 'avatar1.png'),
(2, 'นายฟ้าปะทาน นวลป้อง', 'ครู', 'ครูชำนาญการ', 'กลุ่มสาระการเรียนรู้วิทยาศาสตร์และเทคโนโลยี', 'avatar2.png'),
(3, 'นางสาวพัชราวลี คำเถื่อน', 'ครู', 'ครู', 'กลุ่มสาระการเรียนรู้คณิตศาสตร์', 'avatar3.png'),
(4, 'นางสาวสิรินารถ จันทเลิง', 'ครู', 'ครูชำนาญการ', 'กลุ่มสาระการเรียนรู้ภาษาไทย', 'avatar4.png'),
(5, 'นางเสาวลักษณ์ ศรีโคตร', 'ครู', 'ครูชำนาญการพิเศษ', 'กลุ่มสาระการเรียนรู้ภาษาต่างประเทศ', 'avatar5.png'),
(6, 'นางสาวกรรณิการ์ โคตรโยธี', 'ครูผู้ช่วย', '', 'กลุ่มสาระการเรียนรู้สังคมศึกษา ศาสนา และวัฒนธรรม', 'avatar6.png')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 6. สร้างตารางเก็บข้อมูลข่าวสาร
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT,
  `image` VARCHAR(255) DEFAULT '',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. สร้างตารางเก็บคลังภาพกิจกรรม
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `image` VARCHAR(255) DEFAULT '',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. สร้างตารางนับผู้เข้าชมรายวัน
CREATE TABLE IF NOT EXISTS `visitor_counter` (
  `visit_date` DATE NOT NULL,
  `visit_count` INT DEFAULT 0,
  PRIMARY KEY (`visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. สร้างตารางเก็บ IP ป้องกันคนดูซ้ำรายวัน
CREATE TABLE IF NOT EXISTS `visitor_ips` (
  `ip` VARCHAR(45) NOT NULL,
  `visit_date` DATE NOT NULL,
  PRIMARY KEY (`ip`, `visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. สร้างตารางเก็บการตั้งค่าเว็บไซต์ (ป๊อปอัพหน้าแรก)
CREATE TABLE IF NOT EXISTS `settings` (
  `key_name` VARCHAR(50) NOT NULL,
  `key_value` TEXT,
  PRIMARY KEY (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`key_name`, `key_value`) VALUES
('popup_image', ''),
('popup_active', '0')
ON DUPLICATE KEY UPDATE `key_name`=`key_name`;

