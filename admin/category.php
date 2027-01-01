<?php
include 'check.php';

$productDir = __DIR__ . '/../assets/img/product';

// Add a category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add' && isset($_POST['category_name'])) {
    $query->eQuery('INSERT INTO category (category_name) VALUES (?)', [trim((string) $_POST['category_name'])]);
    header('Location: category.php');
    exit;
}

// Rename a category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit' && isset($_POST['id'])) {
    $query->eQuery('UPDATE category SET category_name = ? WHERE id = ?', [trim((string) $_POST['category_name']), (int) $_POST['id']]);
    header('Location: category.php');
    exit;
}

// Delete a category; its products go with it (ON DELETE CASCADE), so remove their image files first
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];
    $images = $query->eQuery(
        'SELECT i.image_url FROM product_images i JOIN products p ON p.id = i.product_id WHERE p.category_id = ?',
        [$deleteId]
    ) ?: [];
    foreach ($images as $image) {
        delete_file_in($productDir, $image['image_url']);
    }
    $query->eQuery('DELETE FROM category WHERE id = ?', [$deleteId]);
    exit('success');
}

$categories = $query->eQuery(
    'SELECT c.id, c.category_name, COUNT(p.id) AS product_count
     FROM category c LEFT JOIN products p ON c.id = p.category_id
     GROUP BY c.id, c.category_name ORDER BY c.id'
);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Category</title>
    <link href="../favicon.ico" rel="icon">
    <!-- CSS -->
    <?php include 'includes/css.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php'; ?>
        <div class="content-wrapper">
            <section class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-md-12">
                            <!-- Add Category Button -->
                            <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                                data-target="#addCategoryModal" id="addCategoryLabel">
                                Add Category
                            </button>

                            <!-- Add Category Modal -->
                            <div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog"
                                aria-labelledby="addCategoryLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addCategoryLabel">Add Category</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="" method="POST">
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="category_name">Category Name</label>
                                                    <input type="text" class="form-control" name="category_name"
                                                        maxlength="255" required>
                                                    <input type="hidden" name="action" value="add">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Add</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Table -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Categories</th>
                                        <th>Product Number</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $index => $category): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                            <td><?php echo $category['product_count']; ?></td>
                                            <td>
                                                <!-- Edit Button -->
                                                <button type="button" class="btn btn-warning" data-toggle="modal"
                                                    data-target="#editModal<?php echo $category['id']; ?>">Edit</button>

                                                <!-- Delete Button -->
                                                <button type="button" class="btn btn-danger"
                                                    onclick="deleteCategory(<?php echo $category['id']; ?>);">Delete</button>
                                            </td>
                                        </tr>

                                        <!-- Edit Category Modal -->
                                        <div class="modal fade" id="editModal<?php echo $category['id']; ?>" tabindex="-1"
                                            role="dialog" aria-labelledby="editLabel<?php echo $category['id']; ?>"
                                            aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="editLabel<?php echo $category['id']; ?>">Edit Category</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="" method="POST">
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label for="category_name">Category Name</label>
                                                                <input type="text" class="form-control" name="category_name"
                                                                    value="<?php echo htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                                                    maxlength="255" required>
                                                                <input type="hidden" name="action" value="edit">
                                                                <input type="hidden" name="id"
                                                                    value="<?php echo $category['id']; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-warning">Update</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Footer -->
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- JavaScript -->
    <?php include 'includes/js.php'; ?>

    <script>
        function deleteCategory(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this category!",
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
                            action: 'delete',
                            delete_id: id
                        },
                        success: function (response) {
                            Swal.fire("Deleted!", "Category deleted successfully!", "success").then(() => {
                                location.reload();
                            });
                        },
                        error: function (xhr, status, error) {
                            Swal.fire("Error!", "There was an error deleting the category.", "error");
                        }
                    });
                }
            });
        }
    </script>
</body>

</html>