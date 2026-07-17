<?php
// ดึงข้อมูลคนดู
$stats = getVisitorStats($conn);
?>
<!-- ส่วนแสดงตัวนับจำนวนผู้เข้าชมรายวันและยอดรวม -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-box">
                <div class="count"><i class="fa-solid fa-eye"></i> <span
                        id="todayCount"><?= number_format($stats['today']); ?></span></div>
                <div class="label">ผู้เข้าชมวันนี้ (Unique Visitors)</div>
            </div>
            <div class="stat-box">
                <div class="count"><i class="fa-solid fa-users"></i> <span
                        id="totalCount"><?= number_format($stats['total']); ?></span></div>
                <div class="label">ผู้เข้าชมทั้งหมดสะสม</div>
            </div>
        </div>
    </div>
</section>

<!-- Footer หลัก -->
<footer class="main-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>โรงเรียนบ้านนาหลวง</h3>
                <p>สำนักงานเขตพื้นที่การศึกษาประถมศึกษาอุดรธานี เขต 1</p>
                <p><i class="fa-solid fa-location-dot"></i> ตำบลนาหลวง อำเภอเมือง จังหวัดอุดรธานี 41000</p>
                <p><i class="fa-solid fa-envelope"></i> contact@naluangudon.ac.th</p>
            </div>
            <div class="footer-col">
                <h3>ลิงก์ภายนอกที่เกี่ยวข้อง</h3>
                <ul>
                    <li><a href="https://www.dltv.ac.th" target="_blank"><i class="fa-solid fa-circle-arrow-right"></i>
                            DLTV มูลนิธิการศึกษาทางไกลผ่านดาวเทียม</a></li>
                    <li><a href="http://www.nkp1.go.th" target="_blank"><i class="fa-solid fa-circle-arrow-right"></i>
                            สพป.นครพนม เขต ๑</a></li>
                    <li><a href="https://www.facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i>
                            Facebook โรงเรียนบ้านนาหลวง</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>เมนูยอดนิยม</h3>
                <ul>
                    <li><a href="page.php?id=history">ประวัติโรงเรียน</a></li>
                    <li><a href="staff.php">ทำเนียบบุคลากร</a></li>
                    <li><a href="news.php">ข่าวประชาสัมพันธ์</a></li>
                    <li><a href="gallery.php">ภาพกิจกรรมโรงเรียน</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div>
                &copy; 2026 โรงเรียนบ้านนาหลวง จ.อุดรธานี. สงวนลิขสิทธิ์.
            </div>
            <div>
                by ดร.ฉันทพัฒน์ วงศ์เเพทย์ โรงเรียนสันป่าตองวิทยาคม | <a href="admin/login.php"
                    style="color:var(--color-yellow);"><i class="fa-solid fa-user-shield"></i> ล็อกอินระบบจัดการ</a>
            </div>
        </div>
    </div>
</footer>

<!-- Lightbox Modal สำหรับขยายดูรูปภาพในระบบ (ข่าว / กิจกรรม) -->
<div id="lightboxModal" class="lightbox-modal">
    <div class="lightbox-content">
        <button id="lightboxClose" class="lightbox-close">&times;</button>
        <img id="lightboxImg" src="" alt="ขยายรูปภาพ">
        <div id="lightboxTitle" class="lightbox-title"></div>
    </div>
</div>

<!-- เชื่อมโยงสคริปต์ JavaScript -->
<script src="assets/js/main.js"></script>
</body>

</html>