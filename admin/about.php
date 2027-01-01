<?php include 'check.php';

$imageDir = __DIR__ . '/../assets/img';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_about'])) {
        $about = $query->getById('about', $_POST['id'] ?? 0);
        $fields = [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'p1' => trim((string) ($_POST['p1'] ?? '')),
            'p2' => trim((string) ($_POST['p2'] ?? '')),
        ];

        $file = $_FILES['image'] ?? null;
        if ($about && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            $newImage = store_uploaded_image($file['tmp_name'], $file['error'], $file['size'], $imageDir, 'about_');
            if ($newImage) {
                // Stored as "assets/img/<file>"; remove the old file only after the new one is in place.
                delete_file_in($imageDir, basename((string) $about['image']));
                $fields['image'] = 'assets/img/' . $newImage;
            } else {
                $error = 'Please choose a JPEG, PNG, GIF or WebP image up to 5 MB.';
            }
        }

        if ($about && !$error) {
            $query->update('about', $fields, 'WHERE id = ?', [$about['id']]);
            header('Location: about.php?updated=true');
            exit();
        }
    } elseif (isset($_POST['update_ul_items'])) {
        $query->eQuery('UPDATE about_ul_items SET list_item = ? WHERE id = ?', [trim((string) $_POST['list_item']), (int) $_POST['ul_item_id']]);
        header('Location: about.php?updated=true');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>About Us</title>
    <link href="../favicon.ico" rel="icon">
    <?php include 'includes/css.php'; ?>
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

                    <div class="row">
                        <div class="col-12">

                            <!-- Data from 'about' table -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Title</th>
                                        <th>Comment</th>
                                        <th>Paragraph</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($query->select('about') as $item): ?>
                                        <tr>
                                            <td><?= (int) $item['id'] ?></td>
                                            <td><?= e($item['title']) ?></td>
                                            <td><?= e($item['p1']) ?></td>
                                            <td><?= e($item['p2']) ?></td>
                                            <td><img src="../<?= e($item['image']) ?>" alt="Image" style="width: 100px; height: auto;"></td>
                                            <td>
                                                <button class="btn btn-warning" data-toggle="modal" data-target="#editAboutModal" data-id="<?= (int) $item['id'] ?>">Edit</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editAboutModal" tabindex="-1" role="dialog"
                                aria-labelledby="editAboutModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editAboutModalLabel">Edit About</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="editAboutForm" method="POST" action=""
                                                enctype="multipart/form-data">
                                                <input type="hidden" name="id" id="editAboutId">
                                                <div class="form-group">
                                                    <label for="title">Title:</label>
                                                    <input type="text" name="title" id="editAboutTitle"
                                                        class="form-control" required maxlength="255">
                                                </div>
                                                <div class="form-group">
                                                    <label for="p1">P1:</label>
                                                    <textarea name="p1" id="editAboutP1" class="form-control"
                                                        required></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label for="p2">P2:</label>
                                                    <textarea name="p2" id="editAboutP2" class="form-control"
                                                        required></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label for="image">Image:</label>
                                                    <input type="file" name="image" class="form-control"
                                                        accept="image/*">
                                                </div>
                                                <button type="submit" name="update_about"
                                                    class="btn btn-primary">Update</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-12">
                            <h2 class="m-0">About UL Items</h2>

                            <!-- Data from 'about_ul_items' table -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>List Item</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($query->select('about_ul_items') as $ulItem): ?>
                                        <tr>
                                            <td><?= (int) $ulItem['id'] ?></td>
                                            <td><?= e($ulItem['list_item']) ?></td>
                                            <td>
                                                <button class="btn btn-warning" data-toggle="modal" data-target="#editUlItemModal" data-id="<?= (int) $ulItem['id'] ?>">Edit</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Edit UL Item Modal -->
                            <div class="modal fade" id="editUlItemModal" tabindex="-1" role="dialog"
                                aria-labelledby="editUlItemModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editUlItemModalLabel">Edit UL Item</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="editUlItemForm" method="POST" action="">
                                                <input type="hidden" name="ul_item_id" id="editUlItemId">
                                                <div class="form-group">
                                                    <label for="list_item">List Item:</label>
                                                    <textarea name="list_item" id="editUlItemList" class="form-control"
                                                        required></textarea>
                                                </div>
                                                <button type="submit" name="update_ul_items"
                                                    class="btn btn-primary">Update</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </section>
        </div>

        <!-- Main Footer -->
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- SCRIPTS -->
    <?php include 'includes/js.php'; ?>
    <script>
        // For the 'About' edit modal
        $('#editAboutModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var id = button.data('id');

            // Get other required data
            var title = button.closest('tr').find('td:eq(1)').text();
            var p1 = button.closest('tr').find('td:eq(2)').text();
            var p2 = button.closest('tr').find('td:eq(3)').text();

            var modal = $(this);
            modal.find('#editAboutId').val(id);
            modal.find('#editAboutTitle').val(title);
            modal.find('#editAboutP1').val(p1);
            modal.find('#editAboutP2').val(p2);
        });

        // For the 'UL Item' edit modal
        $('#editUlItemModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var id = button.data('id');
            var list_item = button.closest('tr').find('td:eq(1)').text();

            var modal = $(this);
            modal.find('#editUlItemId').val(id);
            modal.find('#editUlItemList').val(list_item);
        });
    </script>

</body>

</html>