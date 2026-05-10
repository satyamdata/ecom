<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
</head>
<body>

    <h1>Employee List</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Salary</th>
        </tr>

        <?php foreach($employees as $emp){ ?>

        <tr>
            <td><?php echo $emp->id; ?></td>
            <td><?php echo $emp->name; ?></td>
            <td><?php echo $emp->email; ?></td>
            <td><?php echo $emp->department; ?></td>
            <td><?php echo $emp->salary; ?></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>