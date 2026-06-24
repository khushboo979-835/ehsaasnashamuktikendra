<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("../common/config.php"); ?>
    <?php include("../common/plugins.php"); ?>
    <?php include("../common/head.php"); ?>

    <!-- SEO -->
    <meta name="description" content="Best Nasha Mukti Kendra in Gorakhpur for addiction recovery and rehabilitation services.">
    <meta name="keywords" content="Nasha Mukti Kendra Gorakhpur, Rehab Centre, Drug Addiction Treatment">
    <title>Blogs | Ehsaas Nasha Mukti Kendra</title>
</head>

<body>
    <?php include("../common/header.php"); ?>

    <!-- ================================================ -->
    <section class="py-4">
        <div class="container">
            <div class="breadcrumb-box p-3 d-flex justify-content-between align-items-center flex-wrap">
                <h1 class="h3 fw-bold mb-0">Blogs</h1>
                <ul class="breadcrumb-list d-flex flex-wrap mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= $base_url ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item active">Blogs</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- =============================================================================== -->
    <style>
        .blogs a {
            text-decoration: none;
            color: inherit;
        }

        .blog-card {
            transition: 0.3s ease;
        }

        .blog-card:hover {
            transform: translateY(-8px);
        }

        .blog-img {
            overflow: hidden;
            height: 220px;
        }

        .blog-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s ease;
        }

        .blog-card:hover img {
            transform: scale(1.1);
        }

        .blog-title {
            font-size: 18px;
            transition: 0.3s;
        }

        .blog-card:hover .blog-title {
            color: #28a745;
        }

        .blog-desc {
            font-size: 14px;
            color: #555;
        }

        .read-more {
            font-weight: 600;
            color: #28a745;
            font-size: 14px;
        }

        .animate-text {
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <section class="py-5 blogs">
        <div class="container">
            <div class="row justify-content-center align-items-center">

                <div class="head-title mb-4 text-center">
                    <h2 class="animate-text">Our <span>Blogs</span></h2>
                    <p class="fst-italic">
                        We are committed to providing high-quality rehabilitation and recovery services.
                    </p>
                </div>

                <!-- BLOG CARDS FROM DATABASE -->
                <?php
                    $sql = "SELECT id, cover_title, cover_desc, cover_image, DATE_FORMAT(created_at, '%d %b %Y') as publish_date FROM blogs ORDER BY created_at DESC";
                    $result = $conn->query($sql);
                    
                    if ($result && $result->num_rows > 0) {
                        while ($blog = $result->fetch_assoc()) {
                            $blog_id = $blog['id'];
                            $title = htmlspecialchars($blog['cover_title']);
                            $desc = htmlspecialchars(substr($blog['cover_desc'], 0, 150));
                            $image = !empty($blog['cover_image']) ? '../admin/uploads/blogs/' . $blog['cover_image'] : '../assets/images/about/blog1.jpg';
                            $date = $blog['publish_date'];
                            ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="blog-details.php?id=<?= $blog_id ?>" class="blog-card">
                        <div class="card shadow h-100 border-0">

                            <!-- Image -->
                            <div class="blog-img">
                               <img src="<?= $image ?>" alt="<?= $title ?>">
                            </div>

                            <!-- Content -->
                            <div class="card-body">
                                <h5 class="fw-bold mb-2 blog-title">
                                    <?= $title ?>
                                </h5>

                                <p class="text-muted small mb-2"><?= $date ?></p>

                                <p class="blog-desc">
                                    <?= $desc ?>...
                                </p>

                                <span class="read-more">Read More →</span>
                            </div>

                        </div>
                    </a>
                </div>
                            <?php
                        }
                    } else {
                        echo '<p class="text-center col-12">No blogs available yet.</p>';
                    }
                ?>

            </div>
        </div>
    </section>

    <!-- =================================================== -->
    <?php include("../common/footer.php"); ?>
</body>

</html>