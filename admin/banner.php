<?php include 'check.php'; ?>
<?php

$bannerDir = __DIR__ . '/../assets/img/banners';
$error = null;

// Add a banner
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $file = $_FILES['image'] ?? null;
    $newImageName = $file ? store_uploaded_image($file['tmp_name'], $file['error'], $file['size'], $bannerDir, 'banner_') : null;

    if ($newImageName) {
        $query->insert('banners', [
            'image' => $newImageName,
            'title' => trim((string) ($_POST['title'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'button_text' => trim((string) ($_POST['button_text'] ?? '')),
            'button_link' => trim((string) ($_POST['button_link'] ?? '')),
        ]);
        header('Location: banner.php');
        exit;
    }
    $error = 'Please choose a JPEG, PNG, GIF or WebP image up to 5 MB.';
}

// Delete a banner (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $banner = $query->getById('banners', $_POST['delete_id']);
    if ($banner) {
        delete_file_in($bannerDir, $banner['image']);
        $query->delete('banners', 'WHERE id = ?', [$banner['id']]);
        exit('success');
    }
    http_response_code(404);
    exit('not found');
}

$banners = $query->select('banners');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Banner Management</title>
    <!-- CSS files -->
    <?php include 'includes/css.php'; ?>
    <link href="../favicon.ico" rel="icon">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php' ?>
        <div class="content-wrapper">

            <section class="content">
                <div class="container-fluid">
                    <?php if ($error): ?>
                        <div class="alert alert-danger mt-3"><?= e($error) ?></div>
                    <?php endif; ?>

                    <!-- Button to add banners -->
                    <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                        data-target="#addBannerModal">
                        Add Banner
                    </button>

                    <!-- Add Banner modal -->
                    <div class="modal fade" id="addBannerModal" tabindex="-1" role="dialog"
                        aria-labelledby="addBannerModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addBannerModalLabel">Add Banner</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="image">Select Image</label>
                                            <input type="file" class="form-control" id="image" name="image"
                                                accept="image/*" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="title">Title</label>
                                            <input type="text" class="form-control" id="title" name="title"
                                                placeholder="Title" maxlength="255" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea class="form-control" id="description" name="description"
                                                placeholder="Description" required></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="button_text">Button Text</label>
                                            <input type="text" class="form-control" id="button_text" name="button_text"
                                                placeholder="Button text" maxlength="100" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="button_link">Button Link</label>
                                            <input type="text" class="form-control" id="button_link" name="button_link"
                                                placeholder="Button link" maxlength="255" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Close</button>
                                        <button type="submit" name="add" class="btn btn-primary">Add</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Banner list -->
                    <div class="card-header">
                    </div>
                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>№</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Button Text</th>
                                <th>Button Link</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($banners as $index => $banner): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><img src="../assets/img/banners/<?= e($banner['image']) ?>"
                                            alt="<?= e($banner['title']) ?>" width="100"></td>
                                    <td><?= e($banner['title']) ?></td>
                                    <td><?= e($banner['description']) ?></td>
                                    <td><?= e($banner['button_text']) ?></td>
                                    <td><?= e($banner['button_link']) ?></td>
                                    <td>
                                        <button onclick="deleteBanner(<?= (int) $banner['id'] ?>)" type="button"
                                            class="btn btn-danger">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Footer -->
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- JS files -->
    <?php include 'includes/js.php'; ?>

    <script>
        function deleteBanner(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this banner!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        type: 'POST',
                        url: '',
                        data: {
                            delete_id: id
                        },
                        success: function (response) {
                            Swal.fire("Deleted!", "Banner deleted successfully!", "success").then(() => {
                                location.reload();
                            });
                        },
                        error: function (xhr, status, error) {
                            Swal.fire("Error!", "There was an error deleting the banner.", "error");
                        }
                    });
                }
            });
        }
    </script>

</body>

</html>