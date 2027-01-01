<?php
include 'check.php';

$productDir = __DIR__ . '/../assets/img/product';
$error = null;

// Delete a product and its image files (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];
    foreach ($query->select('product_images', '*', 'WHERE product_id = ?', [$deleteId]) as $image) {
        delete_file_in($productDir, $image['image_url']);
    }
    $query->eQuery('DELETE FROM products WHERE id = ?', [$deleteId]);
    exit('success');
}

// Add a product with up to 10 images
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $files = $_FILES['image'] ?? null;
    $totalFiles = $files && is_array($files['name']) ? count($files['name']) : 0;
    $category = $query->getById('category', $_POST['category_id'] ?? 0);

    if ($totalFiles === 0 || $totalFiles > 10) {
        $error = 'Please upload between 1 and 10 images.';
    } elseif (!$category) {
        $error = 'Please choose an existing category.';
    } elseif (!is_numeric($_POST['price'] ?? '') || $_POST['price'] < 0) {
        $error = 'Please enter a valid price.';
    } else {
        $uploadedImages = [];
        for ($i = 0; $i < $totalFiles; $i++) {
            $name = store_uploaded_image($files['tmp_name'][$i], $files['error'][$i], $files['size'][$i], $productDir);
            if ($name) {
                $uploadedImages[] = $name;
            }
        }

        if ($uploadedImages) {
            $query->eQuery(
                'INSERT INTO products (product_name, description, price, category_id) VALUES (?, ?, ?, ?)',
                [trim((string) $_POST['product_name']), trim((string) $_POST['description']), $_POST['price'], $category['id']]
            );
            $productId = $query->lastInsertId();
            foreach ($uploadedImages as $uploadedImage) {
                $query->eQuery('INSERT INTO product_images (product_id, image_url) VALUES (?, ?)', [$productId, $uploadedImage]);
            }
            header('Location: products.php');
            exit;
        }
        $error = 'Only JPEG, PNG, GIF or WebP images up to 5 MB are accepted.';
    }
}

$products = $query->eQuery(
    'SELECT p.*, c.category_name,
            (SELECT image_url FROM product_images i WHERE i.product_id = p.id ORDER BY i.id LIMIT 1) AS image_url
     FROM products p LEFT JOIN category c ON c.id = p.category_id ORDER BY p.id'
);
$categories = $query->select('category');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Products</title>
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
                        <div class="col-md-12">

                            <!-- Add Product Modal -->
                            <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                                data-target="#addCategoryModal">
                                Add Product
                            </button>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Product Name</th>
                                        <th>Image</th>
                                        <th>Price</th>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="productTable">
                                    <?php foreach ($products as $i => $product): ?>
                                        <tr id="product<?= (int) $product['id'] ?>">
                                            <td><?= $i + 1 ?></td>
                                            <td><?= e($product['product_name']) ?></td>
                                            <td><?php if ($product['image_url']): ?><img src="../assets/img/product/<?= e($product['image_url']) ?>"
                                                    alt="<?= e($product['product_name']) ?>"
                                                    style="width: 100px;"><?php endif; ?></td>
                                            <td><?= e($product['price']) ?></td>
                                            <td><?= e($product['description']) ?></td>
                                            <td><?= e($product['category_name'] ?? '') ?></td>
                                            <td>
                                                <button type="button" class="btn btn-danger"
                                                    onclick="deleteProduct(<?= (int) $product['id'] ?>)">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Add Category Modal -->
                            <div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog"
                                aria-labelledby="addCategoryLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="productModalLabel">Add Product</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="productForm" method="POST" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="add">
                                                <div class="form-group">
                                                    <label for="product_name">Product Name</label>
                                                    <input type="text" class="form-control" name="product_name"
                                                        id="productName" maxlength="255" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="price">Price</label>
                                                    <input type="number" class="form-control" name="price"
                                                        id="productPrice" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="description">Description</label>
                                                    <textarea class="form-control" name="description"
                                                        id="productDescription" required></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label for="category_id">Select Category</label>
                                                    <select class="form-control" name="category_id" id="category_id"
                                                        required>
                                                        <option value="">Select Category</option>
                                                        <?php foreach ($categories as $category): ?>
                                                            <option value="<?= (int) $category['id'] ?>">
                                                                <?php echo htmlspecialchars($category['category_name']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="image">Upload Images (up to 10)</label>
                                                    <input type="file" class="form-control" name="image[]"
                                                        id="productImage" accept="image/*" multiple required>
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
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
    </div>

    <?php include 'includes/js.php'; ?>

    <script>
        function deleteProduct(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this product!",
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
                            if (response === 'success') {
                                $('#product' + id).remove();
                                Swal.fire("Deleted!", "Product deleted successfully!", "success");
                            } else {
                                Swal.fire("Error!", "An error occurred!", "error");
                            }
                        },
                        error: function () {
                            Swal.fire("Error!", "An error occurred with the AJAX request!", "error");
                        }
                    });
                }
            });
        }
    </script>

</body>

</html>