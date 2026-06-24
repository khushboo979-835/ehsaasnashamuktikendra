<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="assets/"
    data-template="vertical-menu-template-free">
<?php include 'common/head.php'; ?>
<?php include 'common/session.php'; ?>

<body>

    <?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    include 'common/config.php';

    if (isset($_GET['id'])) {
        $news_id = intval($_GET['id']);

        // Fetch existing news data
        $sql = "SELECT * FROM news WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $news_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $news = $result->fetch_assoc();

        if (!$news) {
            die("News not found!");
        }
    } else {
        die("Invalid News ID");
    }

    // Handle form submit
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $uploadDir = 'uploads/news/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        function uploadImage($inputName, $oldFile = '')
        {
            global $uploadDir;

            if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES[$inputName]['tmp_name'];
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9-_\.]/', '', $_FILES[$inputName]['name']);
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($tmpName, $targetPath)) {
                    if (!empty($oldFile) && file_exists($uploadDir . $oldFile)) {
                        unlink($uploadDir . $oldFile);
                    }
                    return $fileName;
                }
            }
            return $oldFile;
        }

        // Sanitize Fields
        $google_tag = $_POST['google_tag'] ?? '';
        $json_tag = $_POST['json_tag'] ?? '';
        $long_content = $_POST['long_content'] ?? '';

        if (isset($_POST['is_encoded']) && $_POST['is_encoded'] == '1') {
            if (!empty($_POST['encoded_google_tag'])) $google_tag = base64_decode($_POST['encoded_google_tag']);
            if (!empty($_POST['encoded_json_tag'])) $json_tag = base64_decode($_POST['encoded_json_tag']);
            if (!empty($_POST['encoded_long_content'])) $long_content = base64_decode($_POST['encoded_long_content']);
        }

        $page_title = $_POST['page_title'];
        $slug = $_POST['slug'];
        $meta_title = $_POST['meta_title'];
        $meta_description = $_POST['meta_description'];
        $meta_keywords = $_POST['meta_keywords'];
        $canonical_url = $_POST['canonical_url'];
        $og_title = $_POST['og_title'];
        $og_description = $_POST['og_description'];
        $og_alt = $_POST['og_alt'];
        $twitter_title = $_POST['twitter_title'];
        $twitter_description = $_POST['twitter_description'];
        $twitter_alt = $_POST['twitter_alt'];
        $cover_title = $_POST['cover_title'];
        $cover_desc = $_POST['cover_desc'];
        $cover_alt = $_POST['cover_alt'];
        $banner_alt = $_POST['banner_alt'];
        $content_title = $_POST['content_title'];
        $category = intval($_POST['category'] ?? 0);
        $publish_date = $_POST['publish_date'] ?? date('Y-m-d');

        // Handle Images
        $og_image = uploadImage('og_image', $news['og_image']);
        $cover_image = uploadImage('cover_image', $news['cover_image']);
        $banner = uploadImage('banner', $news['banner']);
        $twitter_image = uploadImage('twitter_image', $news['twitter_image']);

        // Update Query
        $sql = "UPDATE news SET 
            google_tag = ?, json_tag = ?, page_title = ?, slug = ?, meta_title = ?, meta_description = ?, meta_keywords = ?, canonical_url = ?,
            og_title = ?, og_description = ?, og_image = ?, og_alt = ?, 
            twitter_title = ?, twitter_description = ?, twitter_image = ?, twitter_alt = ?, 
            cover_title = ?, cover_desc = ?, cover_image = ?, cover_alt = ?, 
            banner = ?, banner_alt = ?, content_title = ?, long_content = ?,
            category = ?, publish_date = ?
        WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssssssssssssssssssiis",
            $google_tag, $json_tag, $page_title, $slug, $meta_title, $meta_description, $meta_keywords, $canonical_url,
            $og_title, $og_description, $og_image, $og_alt,
            $twitter_title, $twitter_description, $twitter_image, $twitter_alt,
            $cover_title, $cover_desc, $cover_image, $cover_alt,
            $banner, $banner_alt, $content_title, $long_content,
            $category, $publish_date, $news_id
        );

        if ($stmt->execute()) {
            echo "<script>alert('News updated successfully!'); window.location.href = 'news.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
        }
    }
    ?>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include 'common/sidebar.php'; ?>

            <div class="layout-page">
                <?php include 'common/header.php'; ?>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row justify-content-center">
                            <div class="col-12 col-lg-11 mb-4">
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <select name="category" class="form-select">
                                            <?php
                                            $catSql = "SELECT * FROM categories";
                                            $catRes = $conn->query($catSql);
                                            while($cat = $catRes->fetch_assoc()) {
                                                $selected = ($cat['id'] == $news['category']) ? 'selected' : '';
                                                echo "<option value='{$cat['id']}' $selected>{$cat['category_name']}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Google Tag</label>
                                        <textarea name="google_tag" class="form-control"><?= htmlspecialchars($news['google_tag']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">JSON Tag</label>
                                        <textarea name="json_tag" class="form-control"><?= htmlspecialchars($news['json_tag']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Page Title</label>
                                        <input type="text" name="page_title" class="form-control" value="<?= htmlspecialchars($news['page_title']) ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($news['slug']) ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($news['meta_title']) ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Description</label>
                                        <textarea name="meta_description" class="form-control"><?= htmlspecialchars($news['meta_description']) ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Detailed Content</label>
                                        <textarea name="long_content" id="content"><?= htmlspecialchars($news['long_content']) ?></textarea>
                                    </div>

                                    <!-- Add more fields as needed following the pattern above -->

                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-primary">Update News</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'common/footer.php'; ?>

    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('content', {
            allowedContent: true,
            extraPlugins: 'sourcearea',
            height: 500
        });

        const newsForm = document.querySelector('form');
        if (newsForm) {
            newsForm.addEventListener('submit', function(e) {
                for (var instanceName in CKEDITOR.instances) {
                    CKEDITOR.instances[instanceName].updateElement();
                }

                const fieldsToEncode = ['google_tag', 'json_tag', 'long_content'];
                fieldsToEncode.forEach(name => {
                    const el = document.getElementsByName(name)[0];
                    if (el) {
                        try {
                            const encodedValue = btoa(unescape(encodeURIComponent(el.value)));
                            const hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.name = 'encoded_' + name;
                            hidden.value = encodedValue;
                            newsForm.appendChild(hidden);
                        } catch (err) {
                            console.error('Encoding failed for ' + name, err);
                        }
                    }
                });

                const encodedInput = document.createElement('input');
                encodedInput.type = 'hidden';
                encodedInput.name = 'is_encoded';
                encodedInput.value = '1';
                this.appendChild(encodedInput);
            });
        }
    </script>
</body>
</html>
