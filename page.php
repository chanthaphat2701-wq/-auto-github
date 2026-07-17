<?php
require_once 'header.php';

// ดึงไอดีหน้าที่จะเปิดเผยแพร่
$page_id = isset($_GET['id']) ? trim($_GET['id']) : '';

// ตรวจสอบข้อมูลในฐานข้อมูล
$stmt = $conn->prepare("SELECT * FROM `pages` WHERE `id` = ?");
$stmt->bind_param("s", $page_id);
$stmt->execute();
$result = $stmt->get_result();
$page = $result->fetch_assoc();
$stmt->close();
?>

<!-- โซนแนะนำความคืบหน้า (Breadcrumbs Area) -->
<section style="background: var(--blue-sky-grad); color: var(--white); padding: 40px 0; text-align: center; margin-bottom: 40px;">
    <div class="container">
        <h2 style="font-size: 32px; text-shadow: 1px 1px 4px rgba(0,0,0,0.2); margin-bottom: 10px;">
            <?= $page ? htmlspecialchars($page['title']) : 'ไม่พบข้อมูลหน้านี้'; ?>
        </h2>
        <div style="font-size: 15px; opacity: 0.9;">
            <a href="index.php" style="color: var(--color-yellow); font-weight: bold;"><i class="fa-solid fa-house"></i> หน้าแรก</a> 
            <i class="fa-solid fa-chevron-right" style="font-size:10px; margin: 0 10px;"></i> 
            <span><?= $page ? htmlspecialchars($page['title']) : 'ข้อผิดพลาด'; ?></span>
        </div>
    </div>
</section>

<!-- เนื้อหาหน้าเว็บ -->
<div class="container section-padding" style="padding-top: 0; min-height: 500px;">
    <div style="background: var(--white); border-radius: var(--border-radius); box-shadow: var(--card-shadow); padding: 40px; border: 1px solid rgba(0,0,0,0.02);">
        
        <?php if ($page): ?>
            <!-- รูปภาพประกอบข่าว/หน้าเว็บ (ถ้ามี) -->
            <?php if (!empty($page['image']) && file_exists('uploads/' . $page['image'])): ?>
                <div style="text-align: center; margin-bottom: 30px;">
                    <img src="uploads/<?= htmlspecialchars($page['image']); ?>" alt="<?= htmlspecialchars($page['title']); ?>" style="max-width: 100%; max-height: 450px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                </div>
            <?php endif; ?>

            <!-- เนื้อหาจากฐานข้อมูล -->
            <article class="page-content" style="font-size: 18px; line-height: 1.8; color: var(--text-dark);">
                <?= $page['content']; ?>
            </article>
            
            <div style="margin-top: 45px; border-top: 1px solid rgba(0,0,0,0.08); padding-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 13px; color: var(--text-muted);">
                    <i class="fa-solid fa-clock-rotate-left"></i> อัปเดตล่าสุดเมื่อ: <?= date('d/m/Y H:i น.', strtotime($page['updated_at'])); ?>
                </span>
                <a href="index.php" class="btn-readmore" style="background: var(--secondary);"><i class="fa-solid fa-circle-arrow-left"></i> ย้อนกลับไปหน้าแรก</a>
            </div>
            
        <?php else: ?>
            <!-- กรณีไม่พบข้อมูลหน้า -->
            <div style="text-align: center; padding: 50px 20px;">
                <div style="font-size: 60px; color: var(--color-red); margin-bottom: 20px;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 style="font-size: 26px; color: var(--secondary); margin-bottom: 15px;">ขออภัย! ไม่พบข้อมูลของหน้านี้</h3>
                <p style="color: var(--text-muted); margin-bottom: 30px;">อาจเกิดจากข้อมูลยังไม่ได้ถูกตั้งค่า หรือหน้านี้ถูกนำออกจากระบบ</p>
                <a href="index.php" class="btn-readmore"><i class="fa-solid fa-house"></i> กลับสู่หน้าแรก</a>
            </div>
        <?php endif; ?>
        
    </div>
</div>

<?php
require_once 'footer.php';
?>
