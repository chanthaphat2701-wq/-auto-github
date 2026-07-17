<?php
require_once 'header.php';

// รับค่าไอดีข่าว
$news_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
?>

<!-- โซนแนะนำความคืบหน้า (Breadcrumbs Area) -->
<section style="background: var(--blue-sky-grad); color: var(--white); padding: 40px 0; text-align: center; margin-bottom: 40px;">
    <div class="container">
        <?php if ($news_id > 0): 
            $stmt = $conn->prepare("SELECT `title` FROM `news` WHERE `id` = ?");
            $stmt->bind_param("i", $news_id);
            $stmt->execute();
            $title_res = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        ?>
            <h2 style="font-size: 26px; text-shadow: 1px 1px 4px rgba(0,0,0,0.2); margin-bottom: 10px;">
                <?= $title_res ? htmlspecialchars($title_res['title']) : 'ไม่พบข้อมูลข่าวสาร'; ?>
            </h2>
        <?php else: ?>
            <h2 style="font-size: 32px; text-shadow: 1px 1px 4px rgba(0,0,0,0.2); margin-bottom: 10px;">
                ข่าวประชาสัมพันธ์ทั้งหมด
            </h2>
        <?php endif; ?>
        
        <div style="font-size: 15px; opacity: 0.9;">
            <a href="index.php" style="color: var(--color-yellow); font-weight: bold;"><i class="fa-solid fa-house"></i> หน้าแรก</a> 
            <i class="fa-solid fa-chevron-right" style="font-size:10px; margin: 0 10px;"></i> 
            <?php if ($news_id > 0): ?>
                <a href="news.php" style="color: var(--white);">ข่าวประชาสัมพันธ์</a>
                <i class="fa-solid fa-chevron-right" style="font-size:10px; margin: 0 10px;"></i> 
                <span>รายละเอียดข่าว</span>
            <?php else: ?>
                <span>ข่าวประชาสัมพันธ์</span>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="container section-padding" style="padding-top: 0; min-height: 500px;">
    
    <?php if ($news_id > 0): 
        // ----------------- หน้าแสดงรายละเอียดข่าวเดี่ยว -----------------
        $stmt = $conn->prepare("SELECT * FROM `news` WHERE `id` = ?");
        $stmt->bind_param("i", $news_id);
        $stmt->execute();
        $news = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($news):
            $img = !empty($news['image']) && file_exists('uploads/' . $news['image']) ? 'uploads/' . $news['image'] : 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?auto=format&fit=crop&q=80&w=1200';
            ?>
            <div style="background: var(--white); border-radius: var(--border-radius); box-shadow: var(--card-shadow); padding: 40px; border: 1px solid rgba(0,0,0,0.02);">
                <div style="text-align: center; margin-bottom: 30px;">
                    <img src="<?= htmlspecialchars($img); ?>" alt="<?= htmlspecialchars($news['title']); ?>" style="max-width: 100%; max-height: 500px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                </div>
                
                <h1 style="color: var(--secondary); font-size: 28px; margin-bottom: 15px; line-height: 1.4;">
                    <?= htmlspecialchars($news['title']); ?>
                </h1>
                
                <div style="font-size: 14px; color: var(--text-muted); margin-bottom: 25px; border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
                    <i class="fa-solid fa-calendar-days"></i> วันที่เขียนข่าว: <?= date('d/m/Y H:i น.', strtotime($news['created_at'])); ?>
                </div>
                
                <article style="font-size: 17px; line-height: 1.8; color: var(--text-dark); white-space: pre-line;">
                    <?= htmlspecialchars($news['content']); ?>
                </article>
                
                <div style="margin-top: 40px; border-top: 1px solid rgba(0,0,0,0.08); padding-top: 20px; text-align: right;">
                    <a href="news.php" class="btn-readmore"><i class="fa-solid fa-newspaper"></i> กลับไปหน้ารวมข่าว</a>
                </div>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 50px 20px; background: var(--white); border-radius: var(--border-radius); box-shadow: var(--card-shadow);">
                <h3 style="font-size: 24px; color: var(--color-red);">ไม่พบข้อมูลข่าวประชาสัมพันธ์ดังกล่าว</h3>
                <a href="news.php" class="btn-readmore" style="margin-top: 20px;">กลับสู่หน้ารวมข่าว</a>
            </div>
        <?php endif; ?>

    <?php else: 
        // ----------------- หน้าแสดงรายการข่าวทั้งหมด -----------------
        $news_query = $conn->query("SELECT * FROM `news` ORDER BY `created_at` DESC");
        ?>
        <div class="grid-container">
            <?php if ($news_query && $news_query->num_rows > 0): ?>
                <?php while ($news = $news_query->fetch_assoc()): 
                    $img = !empty($news['image']) && file_exists('uploads/' . $news['image']) ? 'uploads/' . $news['image'] : 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?auto=format&fit=crop&q=80&w=600';
                    ?>
                    <div class="news-card">
                        <div class="news-img" style="background-image: url('<?= htmlspecialchars($img); ?>');">
                            <span class="news-date"><?= date('d M Y', strtotime($news['created_at'])); ?></span>
                        </div>
                        <div class="news-body">
                            <h3><?= htmlspecialchars($news['title']); ?></h3>
                            <p><?= mb_strimwidth(strip_tags($news['content']), 0, 120, '...'); ?></p>
                            <a href="news.php?id=<?= $news['id']; ?>" class="btn-readmore">อ่านรายละเอียด</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- กรณีไม่มีข้อมูลข่าวเลย -->
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px 20px; background: var(--white); border-radius: var(--border-radius); box-shadow: var(--card-shadow);">
                    <p style="color: var(--text-muted); font-size: 16px;">ยังไม่มีข่าวประชาสัมพันธ์ในขณะนี้</p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
</div>

<?php
require_once 'footer.php';
?>
