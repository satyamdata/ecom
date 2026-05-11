<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body{
            background:#f4f6f9;
            font-family:Arial, sans-serif;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
        }

        .page-title{
            font-weight:bold;
            color:#343a40;
        }

        .table thead{
            background:#0d6efd;
            color:white;
        }

        .salary{
            color:green;
            font-weight:bold;
        }

        .btn-custom{
            border-radius:8px;
        }

        .table{
            border-radius:10px;
            overflow:hidden;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- Heading -->
    <div class="text-center mb-5">
        <h1 class="page-title">
            Employee Management System
        </h1>
    </div>

    <div class="row">

        <!-- Add Employee Form -->
        <div class="col-md-4">

            <div class="card p-4">

                <h3 class="mb-4 text-primary">
                    <i class="fa fa-user-plus"></i>
                    Add Employee
                </h3>

                <form method="post"
                      action="<?= base_url('Dash_controller/addEmployee'); ?>">

                    <div class="mb-3">
                        <label class="form-label">Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter Name"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter Email"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Department</label>

                        <input type="text"
                               name="department"
                               class="form-control"
                               placeholder="Department"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Salary</label>

                        <input type="number"
                               name="salary"
                               class="form-control"
                               placeholder="Salary"
                               required>
                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100 btn-custom">

                        <i class="fa fa-save"></i>
                        Save Employee
                    </button>

                </form>

            </div>
        </div>

        <!-- Employee Table -->
        <div class="col-md-8">

            <div class="card p-4">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h3 class="text-success">
                        <i class="fa fa-users"></i>
                        Employee List
                    </h3>

                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Salary</th>
                                <th width="140">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if(!empty($employees)){ ?>

                            <?php foreach($employees as $emp){ ?>

                            <tr>

                                <td><?= $emp->id; ?></td>

                                <td><?= $emp->name; ?></td>

                                <td><?= $emp->email; ?></td>

                                <td>
                                    <span class="badge bg-info">
                                        <?= $emp->department; ?>
                                    </span>
                                </td>

                                <td class="salary">
                                    ₹ <?= number_format($emp->salary); ?>
                                </td>

                                <td>

                                    <!-- Edit Button -->
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= $emp->id; ?>">

                                        <i class="fa fa-edit"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    <a href="<?= base_url('Dash_controller/deleteEmployee/'.$emp->id); ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this employee?')">

                                        <i class="fa fa-trash"></i>
                                    </a>

                                </td>

                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade"
                                 id="editModal<?= $emp->id; ?>"
                                 tabindex="-1">

                                <div class="modal-dialog">

                                    <div class="modal-content">

                                        <form method="post"
                                              action="<?= base_url('Dash_controller/updateEmployee'); ?>">

                                            <div class="modal-header bg-warning">

                                                <h5 class="modal-title">
                                                    Edit Employee
                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal">
                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <input type="hidden"
                                                       name="id"
                                                       value="<?= $emp->id; ?>">

                                                <div class="mb-3">
                                                    <label>Name</label>

                                                    <input type="text"
                                                           name="name"
                                                           class="form-control"
                                                           value="<?= $emp->name; ?>"
                                                           required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Email</label>

                                                    <input type="email"
                                                           name="email"
                                                           class="form-control"
                                                           value="<?= $emp->email; ?>"
                                                           required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Department</label>

                                                    <input type="text"
                                                           name="department"
                                                           class="form-control"
                                                           value="<?= $emp->department; ?>"
                                                           required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Salary</label>

                                                    <input type="number"
                                                           name="salary"
                                                           class="form-control"
                                                           value="<?= $emp->salary; ?>"
                                                           required>
                                                </div>

                                            </div>

                                            <div class="modal-footer">

                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">

                                                    Close
                                                </button>

                                                <button type="submit"
                                                        class="btn btn-warning">

                                                    Update Employee
                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted">

                                    No Employees Found
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>