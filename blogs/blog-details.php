<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("../common/config.php"); ?>
    <?php include("../common/plugins.php"); ?>
    <?php include("../common/head.php"); ?>

    <?php
        // Get blog ID from URL
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            die("Invalid blog ID!");
        }
        
        $blog_id = intval($_GET['id']);
        
        // Fetch blog data from database
        $sql = "SELECT * FROM blogs WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $blog_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $blog = $result->fetch_assoc();
        
        if (!$blog) {
            die("Blog not found!");
        }
        
        // Prepare data
        $title = htmlspecialchars($blog['page_title'] ?? $blog['cover_title'] ?? 'Blog');
        $meta_description = htmlspecialchars($blog['meta_description'] ?? '');
        $meta_keywords = htmlspecialchars($blog['meta_keywords'] ?? '');
        $og_image = !empty($blog['og_image']) ? '../admin/uploads/blogs/' . $blog['og_image'] : '../assets/images/about/blog1.jpg';
        $banner = !empty($blog['banner']) ? '../admin/uploads/blogs/' . $blog['banner'] : '../assets/images/about/blog1.jpg';
        $cover_title = htmlspecialchars($blog['cover_title'] ?? '');
        $content_title = htmlspecialchars($blog['content_title'] ?? '');
        $long_content = $blog['long_content'] ?? '';
        $publish_date = isset($blog['created_at']) ? date('d M Y', strtotime($blog['created_at'])) : date('d M Y');
    ?>

    <title><?= $title ?> | Ehsaas Nasha Mukti Kendra</title>
    <meta name="description" content="<?= $meta_description ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
    
    <!-- OG Tags -->
    <meta property="og:title" content="<?= $blog['og_title'] ?? $title ?>">
    <meta property="og:description" content="<?= $blog['og_description'] ?? $meta_description ?>">
    <meta property="og:image" content="<?= $og_image ?>">
    <meta property="og:type" content="article">
    
    <!-- Canonical URL -->
    <?php if (!empty($blog['canonical_url'])): ?>
    <link rel="canonical" href="<?= htmlspecialchars($blog['canonical_url']) ?>">
    <?php endif; ?>

    <!-- Dynamic Tags -->
    <?php 
    if (!empty($blog['google_tag'])) {
        if (strpos($blog['google_tag'], '<script') !== false || strpos($blog['google_tag'], '<noscript') !== false) {
            echo $blog['google_tag'];
        } else {
            echo '<meta name="google-site-verification" content="' . htmlspecialchars($blog['google_tag']) . '">';
        }
    }
    if (!empty($blog['json_tag'])) {
        if (strpos($blog['json_tag'], '<script') !== false) {
            echo $blog['json_tag'];
        } else {
            echo '<script type="application/ld+json">' . $blog['json_tag'] . '</script>';
        }
    }
    ?>
</head>

<body>

<?php include("../common/header.php"); ?>

<section class="blog-hero text-center">
    <div class="container">
        <h1 class="fade-left">
            <?= $cover_title ?>
        </h1>
        <p class="date fade-right"><?= $publish_date ?></p>
    </div>
</section>

<section class="blog-banner">
    <div class="blog-image-wrapper fade-left">
        <img src="<?= $banner ?>" alt="<?= $blog['banner_alt'] ?? $cover_title ?>">
    </div>
</section>

<section class="container blog-content py-4">

<h2 class="blog-heading fade-left">
    <?= $content_title ?>
</h2>

<?= html_entity_decode($long_content) ?>

</section>

<?php include("../common/footer.php"); ?>

<style>

.blog-hero {
    margin-top: 100px;
    background: linear-gradient(135deg, #28a745, #1e7e34);
    color: white;
    padding: 40px 20px;
    border-radius: 8px;
}

.blog-hero h1 {
    font-size: 26px;
    margin-bottom: 10px;
}

.blog-hero .date {
    font-size: 14px;
}

.blog-image-wrapper {
    max-width: 900px;
    margin: auto;
    overflow: hidden;
    border-radius: 10px;
}

.blog-image-wrapper img {
    width: 100%;
    transition: 0.4s;
}

.blog-image-wrapper:hover img {
    transform: scale(1.05);
}

.blog-content {
    max-width: 900px;
    margin: auto;
    font-size: 17px;
    line-height: 1.6;
    color: #333;
}

.blog-content h1, .blog-content h2, .blog-content h3, .blog-content h4 {
    margin-top: 25px;
    margin-bottom: 10px;
    color: #1e7e34;
    font-weight: 700;
}

.blog-content p {
    margin-bottom: 12px;
}

.blog-content ul, .blog-content ol {
    margin-bottom: 15px;
}

.process-box {
    background: #f8f9fa;
    padding: 15px;
    border-left: 4px solid #28a745;
}

.highlight-box {
    background: #eaf7ee;
    padding: 20px;
    border-radius: 8px;
    border: 1px dashed #28a745;
}

/* NEW STYLES FOR CONCLUSION */
.conclusion-section {
    margin-top: 40px;
    padding: 30px;
    background: #fff;
    border-top: 2px solid #eee;
}

.highlight-text {
    background: #f0fff4;
    padding: 15px;
    border-radius: 5px;
    font-style: italic;
    border-left: 5px solid #28a745;
}

.btn-custom-contact {
    display: inline-block;
    background: #28a745;
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.btn-custom-contact:hover {
    background: #1e7e34;
    color: white;
    transform: translateY(-3px);
}

/* ANIMATION */
.fade-left {
    opacity: 0;
    transform: translateX(-50px);
    transition: 0.8s;
}

.fade-right {
    opacity: 0;
    transform: translateX(50px);
    transition: 0.8s;
}

.fade-left.show,
.fade-right.show {
    opacity: 1;
    transform: translateX(0);
}

.blog-banner {
    width: 100%;
    margin-top: 20px;
}

.blog-banner img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

</style>

<script>
const elements = document.querySelectorAll('.fade-left, .fade-right');

function checkScroll() {
    const triggerBottom = window.innerHeight * 0.85;

    elements.forEach(el => {
        const top = el.getBoundingClientRect().top;
        if (top < triggerBottom) {
            el.classList.add('show');
        }
    });
}

window.addEventListener('scroll', checkScroll);
window.addEventListener('load', checkScroll);
</script>

</body>
</html>