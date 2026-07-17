<?php
require_once 'header.php';

// ดึงการตั้งค่าป๊อปอัพหน้าแรก
$popup_res = $conn->query("SELECT * FROM `settings` WHERE `key_name` IN ('popup_image', 'popup_active')");
$popup_settings = [];
if ($popup_res) {
    while ($row = $popup_res->fetch_assoc()) {
        $popup_settings[$row['key_name']] = $row['key_value'];
    }
}
$popup_image = isset($popup_settings['popup_image']) ? $popup_settings['popup_image'] : '';
$popup_active = isset($popup_settings['popup_active']) ? $popup_settings['popup_active'] : '0';
?>

<!-- ส่วนแสดงสไลด์ภาพ (Hero Carousel) -->
<section class="hero-slider">
    <!-- สไลด์ที่ 1 -->
    <div class="slide active" style="background: linear-gradient(135deg, #4d0076 0%, #005bc4 100%);">
        <div class="slide-overlay">
            <div class="slide-text">
                <h2>ยินดีต้อนรับสู่ โรงเรียนบ้านนาหลวง</h2>
                <p>มุ่งมั่นพัฒนาการศึกษาสู่มาตรฐาน ปลูกฝังคุณธรรม นำเทคโนโลยี</p>
            </div>
        </div>
    </div>
    <!-- สไลด์ที่ 2 -->
    <div class="slide" style="background: linear-gradient(135deg, #005bc4 0%, #00b4d8 100%);">
        <div class="slide-overlay">
            <div class="slide-text">
                <h2>กิจกรรมและการเรียนรู้ยุคใหม่</h2>
                <p>ส่งเสริมทักษะวิชาการ กีฬา และศิลปวัฒนธรรมอย่างรอบด้าน</p>
            </div>
        </div>
    </div>
    <!-- สไลด์ที่ 3 -->
    <div class="slide" style="background: linear-gradient(135deg, #1e293b 0%, #4a154b 100%);">
        <div class="slide-overlay">
            <div class="slide-text">
                <h2>ประสานความร่วมมือระหว่างโรงเรียนและชุมชน</h2>
                <p>เพื่อพัฒนาคุณภาพชีวิตและสร้างภูมิคุ้มกันที่ดีแก่ผู้เรียน</p>
            </div>
        </div>
    </div>
</section>

<!-- ส่วนเนื้อหาหลักและคอลัมน์ข้าง -->
<div class="container section-padding">
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; align-items: start; min-height: 500px;">
        
        <!-- ฝั่งซ้าย: ข่าวประชาสัมพันธ์และภาพกิจกรรม -->
        <div>
            <!-- ข่าวประชาสัมพันธ์ -->
            <div class="admin-title-row" style="margin-bottom:20px; border-bottom: 2px solid var(--accent-blue); padding-bottom: 10px;">
                <h2 style="color: var(--secondary);"><i class="fa-solid fa-bullhorn"></i> ข่าวประชาสัมพันธ์ล่าสุด</h2>
                <a href="news.php" class="btn-readmore" style="font-size:12px;">ดูข่าวทั้งหมด</a>
            </div>

            <div class="grid-container" style="margin-bottom: 50px;">
                <?php
                // ดึงข่าวล่าสุด 3 ข่าว
                $news_query = $conn->query("SELECT * FROM `news` ORDER BY `created_at` DESC LIMIT 3");
                if ($news_query && $news_query->num_rows > 0) {
                    while ($news = $news_query->fetch_assoc()) {
                        $img = !empty($news['image']) && file_exists('uploads/' . $news['image']) ? 'uploads/' . $news['image'] : 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?auto=format&fit=crop&q=80&w=600';
                        ?>
                        <div class="news-card">
                            <div class="news-img" style="background-image: url('<?= htmlspecialchars($img); ?>');">
                                <span class="news-date"><?= date('d M Y', strtotime($news['created_at'])); ?></span>
                            </div>
                            <div class="news-body">
                                <h3><?= htmlspecialchars($news['title']); ?></h3>
                                <p><?= mb_strimwidth(strip_tags($news['content']), 0, 100, '...'); ?></p>
                                <a href="news.php?id=<?= $news['id']; ?>" class="btn-readmore">อ่านรายละเอียด</a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    // แสดงข่าวแนะนำเริ่มต้น หากไม่มีในฐานข้อมูล
                    ?>
                    <div class="news-card">
                        <div class="news-img" style="background-image: url('https://images.unsplash.com/photo-1546410531-bb4caa6b424d?auto=format&fit=crop&q=80&w=600');">
                            <span class="news-date">แนะนำ</span>
                        </div>
                        <div class="news-body">
                            <h3>ประกาศการเปิดภาคเรียน ประจำปีการศึกษาปัจจุบัน</h3>
                            <p>โรงเรียนบ้านนาหลวง ขอแจ้งกำหนดการเปิดภาคเรียนและการเตรียมความพร้อมสำหรับผู้ปกครองและนักเรียน...</p>
                            <a href="#" class="btn-readmore">แนะนำระบบ</a>
                        </div>
                    </div>
                    
                    <div class="news-card">
                        <div class="news-img" style="background-image: url('https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&q=80&w=600');">
                            <span class="news-date">แนะนำ</span>
                        </div>
                        <div class="news-body">
                            <h3>กิจกรรมปฐมนิเทศนักเรียนและประชุมผู้ปกครอง</h3>
                            <p>เพื่อสร้างความเข้าใจและร่วมมือร่วมใจในการพัฒนาเยาวชน โรงเรียนจึงกำหนดจัดกิจกรรมประชุมผู้ปกครองภาคเรียนที่ 1...</p>
                            <a href="#" class="btn-readmore">แนะนำระบบ</a>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>

            <!-- ภาพกิจกรรมล่าสุด -->
            <div class="admin-title-row" style="margin-bottom:20px; border-bottom: 2px solid var(--accent-blue); padding-bottom: 10px;">
                <h2 style="color: var(--secondary);"><i class="fa-solid fa-images"></i> ภาพกิจกรรมล่าสุด</h2>
                <a href="gallery.php" class="btn-readmore" style="font-size:12px;">ดูภาพทั้งหมด</a>
            </div>

            <div class="gallery-grid">
                <?php
                // ดึงภาพกิจกรรมล่าสุด 6 ภาพ
                $gallery_query = $conn->query("SELECT * FROM `gallery` ORDER BY `created_at` DESC LIMIT 6");
                if ($gallery_query && $gallery_query->num_rows > 0) {
                    while ($gal = $gallery_query->fetch_assoc()) {
                        $img = !empty($gal['image']) && file_exists('uploads/' . $gal['image']) ? 'uploads/' . $gal['image'] : 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&q=80&w=600';
                        ?>
                        <div class="gallery-item">
                            <img src="<?= htmlspecialchars($img); ?>" alt="<?= htmlspecialchars($gal['title']); ?>">
                            <div class="gallery-overlay">
                                <h4><?= htmlspecialchars($gal['title']); ?></h4>
                                <span><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    // แสดงภาพกิจกรรมเริ่มต้น หากไม่มีในฐานข้อมูล
                    $mock_images = [
                        ['https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&q=80&w=600', 'กิจกรรมวันสถาปนาโรงเรียน'],
                        ['https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&q=80&w=600', 'บรรยากาศกิจกรรมในห้องสมุดสร้างสรรค์'],
                        ['https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=600', 'การส่งเสริมทักษะวิทยาศาสตร์และเทคโนโลยี'],
                    ];
                    foreach ($mock_images as $mock) {
                        ?>
                        <div class="gallery-item">
                            <img src="<?= $mock[0]; ?>" alt="<?= $mock[1]; ?>">
                            <div class="gallery-overlay">
                                <h4><?= $mock[1]; ?></h4>
                                <span><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>

        <!-- ฝั่งขวา: ลิงก์ที่เกี่ยวข้องและข้อมูลด่วน -->
        <div>
            <h2 style="color: var(--secondary); margin-bottom: 20px; border-bottom: 2px solid var(--color-yellow); padding-bottom: 10px;"><i class="fa-solid fa-link"></i> ลิงก์ที่เกี่ยวข้อง</h2>
            
            <div class="sidebar-links">
                <!-- DLTV -->
                <a href="https://www.dltv.ac.th" target="_blank" class="link-card dltv">
                    <div class="link-icon" style="color: var(--color-yellow);">
                        <i class="fa-solid fa-tv"></i>
                    </div>
                    <div class="link-info">
                        <h4>DLTV มูลนิธิการศึกษาทางไกล</h4>
                        <p>ในพระบรมราชูปถัมภ์</p>
                    </div>
                </a>

                <!-- สพป.นครพนม เขต ๑ -->
                <a href="http://www.nkp1.go.th" target="_blank" class="link-card obec">
                    <div class="link-icon" style="color: var(--color-green);">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="link-info">
                        <h4>สพป.นครพนม เขต ๑</h4>
                        <p>สำนักงานเขตพื้นที่การศึกษาประถมศึกษา</p>
                    </div>
                </a>

                <!-- Facebook โรงเรียน -->
                <a href="https://www.facebook.com" target="_blank" class="link-card fb">
                    <div class="link-icon" style="color: var(--primary);">
                        <i class="fa-brands fa-facebook-f"></i>
                    </div>
                    <div class="link-info">
                        <h4>Facebook โรงเรียน</h4>
                        <p>ติดตามกิจกรรมข่าวสารบน Facebook</p>
                    </div>
                </a>
            </div>

            <!-- กล่องแนะนำเขตการศึกษาด่วน -->
            <div style="background: var(--white); padding: 25px; border-radius: var(--border-radius); box-shadow: var(--card-shadow); margin-top: 30px; border: 1px solid rgba(0,0,0,0.03);">
                <h3 style="color: var(--primary); margin-bottom: 15px;"><i class="fa-solid fa-map-pin"></i> ข้อมูลติดต่อด่วน</h3>
                <p style="font-size: 14px; color: var(--text-dark); margin-bottom: 10px;">
                    <strong>ที่อยู่:</strong> ตำบลนาหลวง อำเภอเมือง จังหวัดอุดรธานี 41000
                </p>
                <p style="font-size: 14px; color: var(--text-dark); margin-bottom: 10px;">
                    <strong>โทรศัพท์:</strong> 042-XXXXXX (เบอร์ติดต่อกลาง)
                </p>
                <div style="background: var(--bg-light); padding: 15px; border-radius: 8px; font-size:13px; color:var(--text-muted); margin-top:15px; border-left: 4px solid var(--color-yellow);">
                    <i class="fa-solid fa-circle-info"></i> สำหรับหน่วยงานภายนอก หรือผู้ปกครองที่ต้องการติดต่อประสานงาน กรุณาติดต่อทางอีเมลหรือโทรศัพท์ในวันและเวลาราชการ
                </div>
            </div>
        </div>

    </div>
</div>

<?php if ($popup_active === '1' && !empty($popup_image) && file_exists('uploads/' . $popup_image)): ?>
<!-- Welcome Popup Modal -->
<div id="welcomePopup" class="welcome-popup-modal">
    <div class="welcome-popup-content">
        <button id="welcomePopupClose" class="welcome-popup-close" title="ปิดหน้าต่าง">&times;</button>
        <img src="uploads/<?= htmlspecialchars($popup_image); ?>" alt="ประชาสัมพันธ์โรงเรียนบ้านนาหลวง">
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const welcomePopup = document.getElementById('welcomePopup');
    const welcomePopupClose = document.getElementById('welcomePopupClose');
    
    if (welcomePopup && welcomePopupClose) {
        // ตรวจสอบว่าเคยแสดงป๊อปอัพไปแล้วหรือยังในเซสชันนี้
        if (!sessionStorage.getItem('welcome_popup_shown')) {
            // แสดงป๊อปอัพหลังจากหน้าเว็บโหลดเสร็จเล็กน้อย เพื่อความนุ่มนวล (300ms)
            setTimeout(() => {
                welcomePopup.classList.add('active');
            }, 300);
            
            // ฟังก์ชันสำหรับปิดป๊อปอัพ
            const closePopup = () => {
                welcomePopup.classList.remove('active');
                sessionStorage.setItem('welcome_popup_shown', 'true');
            };
            
            // ปิดเมื่อคลิกปุ่มกากบาท
            welcomePopupClose.addEventListener('click', closePopup);
            
            // ปิดเมื่อคลิกพื้นที่ด้านนอกรูปภาพ
            welcomePopup.addEventListener('click', (e) => {
                if (e.target === welcomePopup) {
                    closePopup();
                }
            });
            
            // ปิดเมื่อกดปุ่ม Escape บนคีย์บอร์ด
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && welcomePopup.classList.contains('active')) {
                    closePopup();
                }
            });
        }
    }
});
</script>
<?php endif; ?>

<?php
require_once 'footer.php';
?>
