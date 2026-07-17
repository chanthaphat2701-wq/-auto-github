<?php
require_once 'db_connect.php';
// รันตัวนับผู้เข้าชมเมื่อมีการเปิดหน้าเว็บ
countVisitor($conn);
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โรงเรียนบ้านนาหลวง จ.อุดรธานี | ยินดีต้อนรับ</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- แถบวิ่งยินดีต้อนรับ (ไหลช้าๆ ตามที่กำหนดใน style.css) -->
    <div class="marquee-container">
        <div class="marquee-content">
            🎉 ยินดีต้อนรับเข้าสู่เว็บไซต์โรงเรียนบ้านนาหลวง จ.อุดรธานี 🎉
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        </div>
    </div>

    <!-- ส่วนหัวตราโรงเรียน -->
    <header class="brand-section">
        <div class="container">
            <div class="school-logo-container">
                <div class="school-logo-circle">
                    <i class="fa-solid fa-school"></i>
                </div>
                <div class="school-title">
                    <h1>โรงเรียนบ้านนาหลวง</h1>
                    <p>สำนักงานเขตพื้นที่การศึกษาประถมศึกษาอุดรธานี เขต 1</p>
                </div>
            </div>
        </div>
    </header>

    <!-- แถบนำทาง เมนูหลัก -->
    <nav class="navbar">
        <div class="container nav-container">
            <button class="nav-toggle" id="navToggle" aria-label="เมนูหลัก">
                <i class="fa-solid fa-bars"></i>
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="index.php"><i class="fa-solid fa-house"></i> หน้าแรก</a></li>

                <li class="has-dropdown">
                    <a href="#">ข้อมูลโรงเรียน <i class="fa-solid fa-chevron-down" style="font-size:12px;"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="page.php?id=history"><i class="fa-solid fa-book-open"></i> ประวัติโรงเรียน</a></li>
                        <li><a href="page.php?id=symbol"><i class="fa-solid fa-award"></i> สัญลักษณ์โรงเรียน</a></li>
                        <li><a href="page.php?id=vision"><i class="fa-solid fa-lightbulb"></i> วิสัยทัศน์/ปรัชญา</a>
                        </li>
                        <li><a href="page.php?id=mission"><i class="fa-solid fa-bullseye"></i> พันธกิจ</a></li>
                        <li><a href="page.php?id=structure"><i class="fa-solid fa-sitemap"></i> โครงสร้างของโรงเรียน</a>
                        </li>
                        <li><a href="page.php?id=buildings"><i class="fa-solid fa-building"></i> ข้อมูลอาคารสถานที่</a>
                        </li>
                    </ul>
                </li>

                <li class="has-dropdown">
                    <a href="#">การจัดการศึกษา <i class="fa-solid fa-chevron-down" style="font-size:12px;"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="page.php?id=curriculum"><i class="fa-solid fa-graduation-cap"></i>
                                หลักสูตรที่เปิดสอน</a></li>
                        <li><a href="page.php?id=quality_assurance"><i class="fa-solid fa-shield-halved"></i>
                                งานประกันคุณภาพการศึกษา</a></li>
                        <li><a href="page.php?id=emis"><i class="fa-solid fa-network-wired"></i> ระบบสารสนเทศ (Host
                                สพฐ.)</a></li>
                    </ul>
                </li>

                <li class="has-dropdown">
                    <a href="#">ฝ่ายบริหาร <i class="fa-solid fa-chevron-down" style="font-size:12px;"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="page.php?id=admin_academic"><i class="fa-solid fa-book"></i> วิชาการ</a></li>
                        <li><a href="page.php?id=admin_budget"><i class="fa-solid fa-wallet"></i> งบประมาณ</a></li>
                        <li><a href="page.php?id=admin_general"><i class="fa-solid fa-gears"></i> บริหารทั่วไป</a></li>
                        <li><a href="page.php?id=admin_personnel"><i class="fa-solid fa-user-gear"></i> บริหารบุคคล</a>
                        </li>
                    </ul>
                </li>

                <li class="has-dropdown">
                    <a href="#">บุคลากร <i class="fa-solid fa-chevron-down" style="font-size:12px;"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="page.php?id=executives"><i class="fa-solid fa-user-tie"></i> ทำเนียบผู้บริหาร</a>
                        </li>
                        <li><a href="page.php?id=board"><i class="fa-solid fa-users-line"></i> คณะกรรมการสถานศึกษา</a>
                        </li>
                        <li><a href="page.php?id=students"><i class="fa-solid fa-people-group"></i>
                                คณะกรรมการนักเรียน</a></li>
                        <li><a href="staff.php"><i class="fa-solid fa-users"></i> ข้อมูลครูและบุคลากร</a></li>
                    </ul>
                </li>

                <li class="has-dropdown">
                    <a href="#">ผลงาน/เกียรติยศ <i class="fa-solid fa-chevron-down" style="font-size:12px;"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="page.php?id=achievement_school"><i class="fa-solid fa-trophy"></i>
                                ผลงานโรงเรียน</a></li>
                        <li><a href="page.php?id=achievement_student"><i class="fa-solid fa-medal"></i>
                                ผลงานนักเรียน</a></li>
                        <li><a href="page.php?id=achievement_staff"><i class="fa-solid fa-user-graduate"></i>
                                ผลงานครูและบุคลากร</a></li>
                    </ul>
                </li>

                <li><a href="news.php"><i class="fa-solid fa-newspaper"></i> ข่าวประชาสัมพันธ์</a></li>
                <li><a href="gallery.php"><i class="fa-solid fa-images"></i> ภาพกิจกรรม</a></li>
            </ul>

            <!-- ปุ่มเปิดระบบหลังบ้านแอดมิน -->
            <div>
                <a href="admin/login.php" class="btn-readmore"
                    style="background:var(--color-yellow); color:var(--black); font-weight:bold; padding: 8px 15px; font-size:14px;"><i
                        class="fa-solid fa-lock"></i> ผู้ดูแลระบบ</a>
            </div>
        </div>
    </nav>