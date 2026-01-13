<?php

session_start();
include 'db.php';



$conn->query("CREATE TABLE IF NOT EXISTS likes (
    image_id INT NOT NULL,
    username VARCHAR(255) NOT NULL,
    PRIMARY KEY (image_id, username)
)");



if (isset($_POST['action']) && $_POST['action'] === 'toggle_like' && isset($_SESSION['user'])) {
    header('Content-Type: application/json');

    $image_id = intval($_POST['image_id']);
    $user = $_SESSION['user'];

    $check = $conn->query("SELECT * FROM likes WHERE image_id = $image_id AND username = '$user'");

    if ($check->num_rows > 0) {

        $conn->query("DELETE FROM likes WHERE image_id = $image_id AND username = '$user'");
        $liked = false;
    } else {

        $conn->query("INSERT INTO likes (image_id, username) VALUES ($image_id, '$user')");
        $liked = true;
    }

    $countRes = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE image_id = $image_id");
    $countRow = $countRes->fetch_assoc();

    echo json_encode(['success' => true, 'liked' => $liked, 'new_count' => $countRow['cnt']]);
    exit();
}



function getExifString($imagePath)
{
    if (!file_exists($imagePath)) return "";
    $ext = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg'])) return "";


    $exif = @exif_read_data($imagePath);
    if (!$exif) return "";

    $parts = [];
    if (!empty($exif['Model'])) $parts[] = $exif['Model'];
    if (!empty($exif['COMPUTED']['ApertureFNumber'])) $parts[] = $exif['COMPUTED']['ApertureFNumber'];
    if (!empty($exif['ExposureTime'])) $parts[] = $exif['ExposureTime'] . "s";
    if (!empty($exif['ISOSpeedRatings'])) {
        $iso = is_array($exif['ISOSpeedRatings']) ? $exif['ISOSpeedRatings'][0] : $exif['ISOSpeedRatings'];
        $parts[] = "ISO " . $iso;
    }

    return implode(" | ", $parts);
}


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}


if (isset($_GET['delete_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $id = intval($_GET['delete_id']);

    $res = $conn->query("SELECT filename FROM images WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        if (file_exists("uploads/" . $row['filename'])) unlink("uploads/" . $row['filename']);

        $conn->query("DELETE FROM images WHERE id = $id");
    }
    header("Location: index.php");
    exit();
}


if (isset($_POST['submit']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $title = htmlspecialchars($_POST['title']);
    $category = $_POST['category'] ?? 'Други';
    $file = $_FILES['image'];


    $newName = time() . "_" . str_replace(' ', '_', $file['name']);


    if (move_uploaded_file($file['tmp_name'], "uploads/" . $newName)) {

        $stmt = $conn->prepare("INSERT INTO images (title, filename, category) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $newName, $category);
        $stmt->execute();
    }
}



$cat_filter = isset($_GET['cat']) ? $_GET['cat'] : 'Всички';

$sql = "SELECT * FROM images";
if ($cat_filter !== 'Всички') $sql .= " WHERE category = '$cat_filter'";
$sql .= " ORDER BY uploaded_at DESC";
$images = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <title>G_RAW studio</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>


    <header class="hero-section">


        <nav>
            <a href="#" class="logo">G_RAW</a>
            <div class="nav-links">
                <a href="#about">About</a>
                <a href="#portfolio">Portfolio</a>
                <a href="logout.php">Изход (<?php echo $_SESSION['user']; ?>)</a>
            </div>
        </nav>


        <div class="hero-content">
            <span class="sub-headline">Photographer</span>
            <h1>G_RAW Studios</h1>
        </div>


        <div class="camera-settings">
            <div class="setting-item">
                <i class="fas fa-clock"></i>
                <span>1/2500s</span>
            </div>
            <div class="setting-item">
                <i class="fas fa-dot-circle"></i>
                <span>f/1.8</span>
            </div>
            <div class="setting-item">
                <span style="border: 1px solid white; padding: 0 4px; font-size: 0.7rem;">ISO</span>
                <span>100</span>
            </div>
            <div class="setting-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>Barselona</span>
            </div>
        </div>
    </header>


    <section class="what-i-do" id="about">

        <div class="section-header">
            <div class="profile-container">
                <div class="profile-img-frame">
                    <img src="pictures/DSC_6645.jpg">
                </div>
                <div class="profile-info">
                    <h3 class="profile-name">Georgi Iliev</h3>
                    <p class="profile-bio">Capturing the world through my lens with over 4 years of professional experience.</p>
                </div>
            </div>

            <h2>What I do.</h2>
            <p>The areas that i am specialized in.</p>
        </div>


        <div class="services-grid">

            <div class="service-card">
                <img src="pictures/nail_product.png">
                <div class="card-content">
                    <span class="card-title">Product Photography</span>
                    <p class="card-desc">Elevating your brand with crisp, high-end product imagery. We focus on lighting, texture, and composition to make your products stand out and convert.</p>

                </div>
            </div>

            <div class="service-card">
                <img src="pictures/DSC_7856.jpg">
                <div class="card-content">
                    <span class="card-title">Architecture Photography</span>
                    <p class="card-desc">Capturing the soul of spaces. Whether it's interior design or exterior structures, we highlight the lines, light, and atmosphere of your architecture.</p>

                </div>
            </div>

            <div class="service-card">
                <img src="pictures/DSC_5980.jpg">
                <div class="card-content">
                    <span class="card-title">Brand Photography</span>
                    <p class="card-desc">Visual storytelling for your personal or corporate brand. We create authentic images that resonate with your audience and communicate your values.</p>
                </div>
            </div>

            <div class="service-card">
                <img src="pictures/DSC_5693.jpg">
                <div class="card-content">
                    <span class="card-title">Car Photography</span>
                    <p class="card-desc">Speed, elegance, and power. We capture the essence of automotive design with dynamic angles and professional editing techniques.</p>
                </div>
            </div>
        </div>
    </section>


    <section class="process-section" id="process">
        <div class="section-header">
            <h2 style="color:black;">How I Work.</h2>
            <p style="color:#555;">From concept to final delivery.</p>
        </div>

        <div class="process-grid">
            <div class="process-step">
                <div class="step-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3>1. Consultation</h3>
                <p>We start by discussing your vision, goals, and requirements. We plan the shoot details to ensure everything aligns with your brand identity.</p>
            </div>
            <div class="process-step">
                <div class="step-icon">
                    <i class="fas fa-camera-retro"></i>
                </div>
                <h3>2. The Shoot</h3>
                <p>On the scheduled day, we bring professional equipment and creativity. We guide the process to capture the perfect shots efficiently.</p>
            </div>
            <div class="process-step">
                <div class="step-icon">
                    <i class="fas fa-magic"></i>
                </div>
                <h3>3. Editing</h3>
                <p>Post-production is where the magic happens. We retouch, color grade, and refine every image to meet high professional standards.</p>
            </div>
            <div class="process-step">
                <div class="step-icon">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <h3>4. Delivery</h3>
                <p>You receive your high-resolution images via a secure private gallery, ready for web, print, or social media use.</p>
            </div>
        </div>
    </section>


    <main class="main-content" id="portfolio">


        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <div class="upload-strip">
                <h3>Добави нов кадър</h3>
                <form method="POST" enctype="multipart/form-data" class="upload-form">
                    <input type="text" name="title" placeholder="Заглавие" required>
                    <select name="category">
                        <option value="Други">Категория</option>
                        <option value="Природа">Природа</option>
                        <option value="Портрети">Портрети</option>
                        <option value="Архитектура">Архитектура</option>
                    </select>
                    <div class="file-input-container">
                        <input type="file" name="image" id="real-file" hidden required>

                        <label for="real-file" class="custom-file-btn">
                            <i class="fas fa-cloud-upload-alt"></i> ИЗБЕРИ СНИМКА
                        </label>
                        <span id="file-chosen">Няма избран файл</span>
                    </div>
                    <button type="submit" name="submit" class="btn-black">Качи</button>
                </form>
            </div>
        <?php endif; ?>


        <div class="filter-tabs">
            <a href="index.php?cat=Всички#portfolio" class="<?php echo $cat_filter == 'Всички' ? 'active' : ''; ?>">Всички</a>
            <a href="index.php?cat=Природа#portfolio" class="<?php echo $cat_filter == 'Природа' ? 'active' : ''; ?>">Природа</a>
            <a href="index.php?cat=Портрети#portfolio" class="<?php echo $cat_filter == 'Портрети' ? 'active' : ''; ?>">Портрети</a>
            <a href="index.php?cat=Архитектура#portfolio" class="<?php echo $cat_filter == 'Архитектура' ? 'active' : ''; ?>">Архитектура</a>
        </div>


        <div class="photo-grid">
            <?php while ($row = $images->fetch_assoc()): ?>
                <?php

                $imgId = $row['id'];
                $curUser = isset($_SESSION['user']) ? $_SESSION['user'] : '';


                $likeQ = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE image_id = $imgId");
                $likeCnt = $likeQ->fetch_assoc()['cnt'];


                $userLiked = false;
                if ($curUser) {
                    $checkU = $conn->query("SELECT * FROM likes WHERE image_id = $imgId AND username = '$curUser'");
                    if ($checkU->num_rows > 0) $userLiked = true;
                }
                ?>
                <div class="photo-item">
                    <div class="img-box">
                        <?php $exifData = getExifString("uploads/" . $row['filename']); ?>
                        <img src="uploads/<?php echo $row['filename']; ?>" alt="" data-exif="<?php echo htmlspecialchars($exifData); ?>">

                        <div class="hover-actions">
                            <a href="uploads/<?php echo $row['filename']; ?>" download class="action-btn"><i class="fas fa-download"></i></a>

                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a href="index.php?delete_id=<?php echo $row['id']; ?>" class="action-btn"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="meta-info">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="meta-tag"><?php echo $row['category']; ?></span>
                            <button class="like-btn <?php echo $userLiked ? 'liked' : ''; ?>" onclick="toggleLike(<?php echo $imgId; ?>, this)">
                                <i class="<?php echo $userLiked ? 'fas' : 'far'; ?> fa-heart"></i>
                                <span class="like-count"><?php echo $likeCnt; ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    </main>


    <div id="lightbox">
        <button class="lightbox-close">&times;</button>
        <button class="lightbox-nav" id="lb-prev"><i class="fas fa-chevron-left"></i></button>
        <div class="lightbox-content-wrapper">
            <img id="lightbox-img" src="">
            <div class="lightbox-details" id="lightbox-details"></div>
        </div>
        <button class="lightbox-nav" id="lb-next"><i class="fas fa-chevron-right"></i></button>
    </div>

    <script src="script.js"></script>
</body>

</html>