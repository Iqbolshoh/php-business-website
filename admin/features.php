<?php include 'check.php'; ?>
<?php

// Update a feature card (title + description; the icon is fixed in the database)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $query->eQuery(
        'UPDATE features SET title = ?, description = ? WHERE id = ?',
        [trim((string) $_POST['title']), trim((string) $_POST['description']), (int) $_POST['id']]
    );
    header('Location: features.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Features</title>
    <link href="../favicon.ico" rel="icon">
    <?php include 'includes/css.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php' ?>
        <div class="content-wrapper">

            <section class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($query->select('features') as $index => $feature): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= e($feature['title']) ?></td>
                                            <td><?= e($feature['description']) ?></td>
                                            <td>
                                                <a href="#" class="btn btn-warning" data-id="<?= (int) $feature['id'] ?>" data-title="<?= e($feature['title']) ?>" data-description="<?= e($feature['description']) ?>" data-icon="<?= e($feature['icon']) ?>">Edit</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Modal -->
            <div class="modal fade" id="editFeatureModal" tabindex="-1" role="dialog"
                aria-labelledby="editFeatureModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editFeatureModalLabel">Edit</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="" id="editFeatureForm">
                                <input type="hidden" name="id" id="editId" value="">
                                <div class="form-group">
                                    <label for="title">Title:</label>
                                    <input type="text" name="title" id="editTitle" class="form-control" maxlength="255"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="description">Description:</label>
                                    <textarea name="description" id="editDescription" class="form-control"
                                        required></textarea>
                                </div>
                                <button type="submit" name="update" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Main Footer -->
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- SCRIPTS -->
    <?php include 'includes/js.php'; ?>

    <script>
        // Open modal when the edit button is clicked
        $(document).ready(function () {
            $('.btn-warning').click(function (e) {
                e.preventDefault();

                // Fill the modal
                var id = $(this).data('id');
                var title = $(this).data('title');
                var description = $(this).data('description');
                var icon = $(this).data('icon');

                // Fill the modal fields
                $('#editId').val(id);
                $('#editTitle').val(title);
                $('#editDescription').val(description);

                // Show the modal
                $('#editFeatureModal').modal('show');
            });
        });
    </script>
</body>

</html>