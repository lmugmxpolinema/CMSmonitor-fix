<?php 
include('check_session.php');
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Project CMS</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
    :root {
        --main-orange: #FF5722;
    }
    .navbar {
        box-shadow: 0 2px 4px rgba(0,0,0,.1);
        background-color: var(--main-orange) !important;
    }
    .user-welcome {
        color: #fff;
        font-weight: 500;
    }
    .btn-primary {
        background-color: var(--main-orange);
        border-color: var(--main-orange);
    }
    .btn-primary:hover {
        background-color: #f4511e;
        border-color: #f4511e;
    }
    .card-header {
        background-color: var(--main-orange) !important;
    }
    .table a.contact-link {
        color: #007bff !important;
        text-decoration: underline !important;
        font-weight: 500;
        transition: all 0.2s ease-in-out;
        word-break: break-word;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .table a.contact-link:hover {
        color: #0056b3 !important;
        text-decoration-color: rgba(0, 86, 179, 0.8) !important;
        text-decoration-thickness: 2px;
    }
    .table td,
    .table th {
        vertical-align: middle;
    }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">PROJECT MONITORING CMS</a>
            <div class="ml-auto d-flex align-items-center">
                <span class="text-white mr-3">
                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12 col-sm-12">
                <div class="card shadow-lg mt-5">
                    <div class="card-header text-center">
                        <h3>Project Monitoring CMS</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th class="text-left">Nama Project</th>
                                        <th>Nama Tim Awal</th>
                                        <th>Kontak Tim Awal</th>
                                        <th>Nama Tim Lanjutan</th>
                                        <th>Kontak Tim Lanjutan</th>
                                        <th>Status</th>
                                        <th>Google Drive Link</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM projects ORDER BY id ASC";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        $no = 1; // Counter untuk nomor urut
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>
                                                <td>" . $no . "</td>
                                                <td class='text-left'>" . $row['project_name'] . "</td>
                                                <td>" . $row['initial_team_name'] . "</td>
                                                <td><a href='" . (preg_match('/^https?:\/\//', $row['initial_team_contact']) ? $row['initial_team_contact'] : 'https://' . $row['initial_team_contact']) . "' target='_blank' class='contact-link'>" . $row['initial_team_contact'] . "</a></td>
                                                <td>" . $row['followup_team_name'] . "</td>
                                                <td><a href='" . (preg_match('/^https?:\/\//', $row['followup_team_contact']) ? $row['followup_team_contact'] : 'https://' . $row['followup_team_contact']) . "' target='_blank' class='contact-link'>" . $row['followup_team_contact'] . "</a></td>
                                                <td>" . $row['status_project'] . "</td>
                                                <td><a href='" . $row['google_drive_link'] . "' target='_blank' class='btn btn-info btn-sm btn-custom'>
                                                        <i class='fas fa-link'></i> Lihat Project
                                                    </a></td> <!-- Menambahkan link ke Google Drive -->
                                                <td class='action-buttons'>
                                                    <a href='edit_project.php?id=" . $row['id'] . "' class='btn btn-primary btn-sm btn-custom'>
                                                        <i class='fas fa-edit'></i> Edit
                                                    </a>
                                                    <a href='delete_project.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm btn-custom' onclick='return confirm(\"Apakah Anda yakin ingin menghapus project ini?\")'>
                                                        <i class='fas fa-trash'></i> Hapus
                                                    </a>
                                                </td>
                                            </tr>";
                                            $no++; // Increment nomor urut
                                        }
                                    } else {
                                        echo "<tr><td colspan='8' class='text-center'>Tidak ada data</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-right">
                            <a href="add_project.php" class="btn btn-success mt-3 btn-custom">
                                <i class="fas fa-plus"></i> Tambah Project
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
