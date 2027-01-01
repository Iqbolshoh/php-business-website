<?php
include 'check.php';

$imageDir = __DIR__ . '/../assets/img';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update the services intro block (bioServices)
    if (isset($_POST['update_bio_services'])) {
        $bio = $query->getById('bioServices', $_POST['id'] ?? 0);
        $fields = [
            'h2' => trim((string) ($_POST['h2'] ?? '')),
            'p1' => trim((string) ($_POST['p1'] ?? '')),
            'h3' => trim((string) ($_POST['h3'] ?? '')),
            'p2' => trim((string) ($_POST['p2'] ?? '')),
        ];

        $file = $_FILES['image'] ?? null;
        if ($bio && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            $newImage = store_uploaded_image($file['tmp_name'], $file['error'], $file['size'], $imageDir, 'services_');
            if ($newImage) {
                // Remove the old file only after the new one is in place.
                delete_file_in($imageDir, basename((string) $bio['image']));
                $fields['image'] = $newImage;
            } else {
                $error = 'Please choose a JPEG, PNG, GIF or WebP image up to 5 MB.';
            }
        }

        if ($bio && !$error) {
            $query->update('bioServices', $fields, 'WHERE id = ?', [$bio['id']]);
            header('Location: ourServices.php?updated=true');
            exit();
        }
    }

    // Update one skill bar (ourServices)
    if (isset($_POST['update_our_services'])) {
        $skillLevel = max(0, min(100, (int) ($_POST['skill_level'] ?? 0)));
        $query->eQuery(
            'UPDATE ourServices SET service_name = ?, skill_level = ? WHERE id = ?',
            [trim((string) $_POST['service_name']), $skillLevel, (int) $_POST['id']]
        );
        header('Location: ourServices.php?updated=true');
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
    <title>Our Services</title>
    <link href="../favicon.ico" rel="icon">
    <!-- css -->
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

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Title</th>
                                        <th>Comment</th>
                                        <th>Subtitle</th>
                                        <th>Paragraph</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($query->select('bioServices') as $service): ?>
                                        <tr>
                                            <td><?= (int) $service['id'] ?></td>
                                            <td><?= e($service['h2']) ?></td>
                                            <td><?= e($service['p1']) ?></td>
                                            <td><?= e($service['h3']) ?></td>
                                            <td><?= e($service['p2']) ?></td>
                                            <td><img src="../assets/img/<?= e($service['image']) ?>" alt="<?= e($service['h2']) ?>" style="width: 100px; height: auto;"></td>
                                            <td>
                                                <button class="btn btn-warning edit-service"
                                                    data-id="<?= (int) $service['id'] ?>"
                                                    data-h2="<?= e($service['h2']) ?>"
                                                    data-p1="<?= e($service['p1']) ?>"
                                                    data-h3="<?= e($service['h3']) ?>"
                                                    data-p2="<?= e($service['p2']) ?>"
                                                    data-image="<?= e($service['image']) ?>">
                                                    Edit
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Our Services Table -->
                            <h3>Our Services List</h3>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Service Name</th>
                                        <th>Skill Level</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($query->select('ourServices') as $service): ?>
                                        <tr>
                                            <td><?= (int) $service['id'] ?></td>
                                            <td><?= e($service['service_name']) ?></td>
                                            <td><?= (int) $service['skill_level'] ?></td>
                                            <td>
                                                <button class="btn btn-warning edit-our-service" ourServices-id="<?= (int) $service['id'] ?>" serviceName="<?= e($service['service_name']) ?>" skillLevel="<?= (int) $service['skill_level'] ?>">Edit</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Main Footer -->
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editServiceModal" tabindex="-1" role="dialog" aria-labelledby="editServiceModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editServiceModalLabel">Edit Service</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="service-id" required>

                        <div class="form-group">
                            <label for="h2">Title:</label>
                            <input type="text" class="form-control" name="h2" id="h2" placeholder="Enter the title"
                                maxlength="255" required>
                        </div>

                        <div class="form-group">
                            <label for="p1">Comment:</label>
                            <textarea class="form-control" name="p1" id="p1" placeholder="Enter the comment"
                                required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="image">Image:</label>
                            <input type="file" class="form-control" name="image" id="image" accept="image/*">
                        </div>

                        <div class="form-group">
                            <label for="h3">Additional Title:</label>
                            <input type="text" class="form-control" name="h3" id="h3"
                                placeholder="Enter additional title" required>
                        </div>

                        <div class="form-group">
                            <label for="p2">Additional Paragraph:</label>
                            <textarea class="form-control" name="p2" id="p2" placeholder="Enter additional paragraph"
                                required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" name="update_bio_services">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Services Edit Modal -->
    <div class="modal fade" id="editOurServiceModal" tabindex="-1" role="dialog"
        aria-labelledby="editOurServiceModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editOurServiceModalLabel">Edit Service</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="editServiceForm">
                        <input type="hidden" name="id" id="our-service-id" value="">
                        <div class="form-group">
                            <label for="service_name">Service Name:</label>
                            <input type="text" class="form-control" name="service_name" id="service_name"
                                maxlength="255" required>
                        </div>
                        <div class="form-group">
                            <label for="skill_level">Skill Level:</label>
                            <input type="number" class="form-control" name="skill_level" id="skill_level" min="0" max="100"
                                required>
                        </div>
                        <button type="submit" class="btn btn-primary" name="update_our_services">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <?php include 'includes/js.php'; ?>

    <script>
        document.querySelectorAll('.edit-our-service').forEach(button => {
            button.addEventListener('click', () => {
                const id = button.getAttribute('ourServices-id');
                const serviceName = button.getAttribute('serviceName');
                const skillLevel = button.getAttribute('skillLevel');

                document.getElementById('our-service-id').value = id;
                document.getElementById('service_name').value = serviceName;
                document.getElementById('skill_level').value = skillLevel;

                $('#editOurServiceModal').modal('show');
            });
        });

        document.querySelectorAll('.edit-service').forEach(button => {
            button.addEventListener('click', () => {
                const id = button.getAttribute('data-id');
                const h2 = button.getAttribute('data-h2');
                const p1 = button.getAttribute('data-p1');
                const image = button.getAttribute('data-image');
                const h3 = button.getAttribute('data-h3');
                const p2 = button.getAttribute('data-p2');

                document.getElementById('service-id').value = id;
                document.getElementById('h2').value = h2;
                document.getElementById('p1').value = p1;
                document.getElementById('h3').value = h3;
                document.getElementById('p2').value = p2;

                if (image) {
                    document.getElementById('image').setAttribute('data-image-url', image);
                }

                $('#editServiceModal').modal('show');
            });
        });
    </script>

</body>

</html>