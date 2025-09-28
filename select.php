<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="container mt-5">
    <h2 class="mb-4">Student Records</h2>

    <div class="d-flex justify-content-between mb-3">
        <a href="insert.php" class="btn btn-success">➕ Add Student</a>
        
        <!-- Sorting dropdown -->
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                Sort By
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="select.php?sort=name">Name</a></li>
                <li><a class="dropdown-item" href="select.php?sort=email">Email</a></li>
            </ul>
        </div>
    </div>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Sorting logic
        $sort = isset($_GET['sort']) ? $_GET['sort'] : "id";
        $allowed = ["id", "name", "email"];
        if (!in_array($sort, $allowed)) $sort = "id";

        $result = $conn->query("SELECT * FROM students ORDER BY $sort ASC");
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['course']}</td>
                <td>
                    <a href='update.php?id={$row['id']}' class='btn btn-warning btn-sm'>✏️ Edit</a>
                    <!-- Delete Button triggers Modal -->
                    <button class='btn btn-danger btn-sm' data-bs-toggle='modal' data-bs-target='#deleteModal{$row['id']}'>🗑 Delete</button>

                    <!-- Modal -->
                    <div class='modal fade' id='deleteModal{$row['id']}' tabindex='-1'>
                        <div class='modal-dialog modal-dialog-centered'>
                            <div class='modal-content'>
                                <div class='modal-header bg-danger text-white'>
                                    <h5 class='modal-title'>Confirm Delete</h5>
                                    <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                                </div>
                                <div class='modal-body'>
                                    Are you sure you want to delete <strong>{$row['name']}</strong>?
                                </div>
                                <div class='modal-footer'>
                                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancel</button>
                                    <a href='delete.php?id={$row['id']}' class='btn btn-danger'>Yes, Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>
