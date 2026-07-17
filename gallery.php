<?php
require_once 'header.php';

// ดึงภาพกิจกรรมทั้งหมด
$gallery_query = $conn->query("SELECT * FROM `gallery` ORDER BY `created_at` DESC");
?>

<!-- โซนแนะนำความคืบหน้า (Breadcrumbs Area) -->
<section style="background: var(--blue-sky-grad); color: var(--white); padding: 40px 0; text-align: center; margin-bottom: 40px;">
    <div class="container">
        <h2 style="font-size: 32px; text-shadow: 1px 1px 4px rgba(0,0,0,0.2); margin-bottom: 10px;">
            ภาพกิจกรรมโรงเรียนบ้านนาหลวง
        </h2>
        <div style="font-size: 15px; opacity: 0.9;">
            <a href="index.php" style="color: var(--color-yellow); font-weight: bold;"><i class="fa-solid fa-house"></i> หน้าแรก</a> 
            <i class="fa-solid fa-chevron-right" style="font-size:10px; margin: 0 10px;"></i> 
            <span>ภาพกิจกรรมทั้งหมด</span>
        </div>
    </div>
</section>

<!-- เนื้อหาคลังภาพ -->
<div class="container section-padding" style="padding-top: 0; min-height: 500px;">
    
    <div style="background: var(--white); border-radius: var(--border-radius); box-shadow: var(--card-shadow); padding: 40px; border: 1px solid rgba(0,0,0,0.02); margin-bottom: 30px;">
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px; font-size:16px;">
            <i class="fa-solid fa-circle-info"></i> ท่านสามารถคลิกเลือกที่ภาพเพื่อดูรูปภาพขนาดใหญ่และชื่อหัวข้อกิจกรรมได้
        </p>

        <div class="gallery-grid">
            <?php if ($gallery_query && $gallery_query->num_rows > 0): ?>
                <?php while ($gal = $gallery_query->fetch_assoc()): 
                    $img = !empty($gal['image']) && file_exists('uploads/' . $gal['image']) ? 'uploads/' . $gal['image'] : 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&q=80&w=600';
                    ?>
                    <div class="gallery-item">
                        <img src="<?= htmlspecialchars($img); ?>" alt="<?= htmlspecialchars($gal['title']); ?>">
                        <div class="gallery-overlay">
                            <h4><?= htmlspecialchars($gal['title']); ?></h4>
                            <span><i class="fa-solid fa-magnifying-glass-plus"></i> คลิกเพื่อขยาย</span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- แสดงภาพแนะนำเบื้องต้น หากไม่มีข้อมูลในฐานข้อมูล -->
                <?php
                $mock_images = [
                    ['https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&q=80&w=600', 'กิจกรรมมอบประกาศนียบัตรนักเรียนดีเด่น'],
                    ['https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&q=80&w=600', 'กิจกรรมพัฒนาศักยภาพการเรียนรู้นอกห้องเรียน'],
                    ['https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=600', 'กิจกรรมแข่งขันกีฬาภายใน (กีฬาสี) ประจำปี'],
                    ['https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600', 'การส่งเสริมทักษะเทคโนโลยีและวิทยาการคำนวณ'],
                ];
                foreach ($mock_images as $mock):
                ?>
                    <div class="gallery-item">
                        <img src="<?= $mock[0]; ?>" alt="<?= $mock[1]; ?>">
                        <div class="gallery-overlay">
                            <h4><?= $mock[1]; ?></h4>
                            <span><i class="fa-solid fa-magnifying-glass-plus"></i> คลิกเพื่อขยาย</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
</div>

<?php
require_once 'footer.php';
?>
