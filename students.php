<?php
session_start();

/*  NEW SESSION ON EVERY REFRESH  */
if($_SERVER['REQUEST_METHOD'] == 'GET' && !isset($_GET['edit'])){
    session_destroy();
    session_start();
}

if(!isset($_SESSION['students'])){
    $_SESSION['students'] = [];
}

/* INSERT */
if(isset($_POST['add'])){
    $_SESSION['students'][] = [
        "name" => $_POST['name'],
        "regno" => $_POST['regno'],
        "department" => $_POST['department'],
        "semester" => $_POST['semester']
    ];
    echo "<script>alert('Record Inserted Successfully');</script>";
}

/* DELETE */
if(isset($_GET['delete'])){
    unset($_SESSION['students'][$_GET['delete']]);
    echo "<script>alert('Record Deleted Successfully');</script>";
}

/* EDIT */
$editData = null;
if(isset($_GET['edit'])){
    $editData = $_SESSION['students'][$_GET['edit']];
}

/* UPDATE */
if(isset($_POST['update'])){
    $_SESSION['students'][$_POST['index']] = [
        "name" => $_POST['name'],
        "regno" => $_POST['regno'],
        "department" => $_POST['department'],
        "semester" => $_POST['semester']
    ];
    echo "<script>alert('Record Updated Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <style>
        body{
            font-family: Arial;
            background: linear-gradient(135deg,#355c7d,#6c5b7b,#c06c84);
            margin:0;
            padding:0;
        }
        .container{
            width:90%;
            margin:40px auto;
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,0.3);
        }
        h2{
            text-align:center;
        }
        table{
            width:100%;
            border-collapse:collapse;
        }
        th,td{
            padding:10px;
            border:1px solid #ccc;
            text-align:center;
        }
        th{
            background:#243b55;
            color:white;
        }
        button{
            padding:6px 12px;
            border:none;
            color:white;
            cursor:pointer;
            border-radius:4px;
        }
        .edit{background:#f39c12;}
        .delete{background:#e74c3c;}
        .update{background:#27ae60;}
        .new{background:#243b55;}
        a{text-decoration:none;color:white;}
        form input,form select{
            padding:6px;
            margin:5px;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Student Records</h2>

<?php if($editData): ?>
<form method="POST">
    <input type="hidden" name="index" value="<?= $_GET['edit']; ?>">
    <input type="text" name="name" value="<?= $editData['name']; ?>" required>
    <input type="text" name="regno" value="<?= $editData['regno']; ?>" required>

    <select name="department">
        <option><?= $editData['department']; ?></option>
        <option>BSCS</option><option>BSIT</option>
        <option>BBA</option><option>BSSE</option>
    </select>

    <select name="semester">
        <option><?= $editData['semester']; ?></option>
        <option>1</option><option>2</option><option>3</option>
        <option>4</option><option>5</option><option>6</option>
        <option>7</option><option>8</option>
    </select>

    <button type="submit" name="update" class="update">Update</button>
</form>
<?php endif; ?>

<table>
<tr>
<th>Name</th>
<th>Reg No</th>
<th>Department</th>
<th>Semester</th>
<th>Actions</th>
</tr>

<?php foreach($_SESSION['students'] as $index=>$s): ?>
<tr>
<td><?= $s['name']; ?></td>
<td><?= $s['regno']; ?></td>
<td><?= $s['department']; ?></td>
<td><?= $s['semester']; ?></td>
<td>
<a href="?edit=<?= $index; ?>"><button class="edit">Edit</button></a>
<a href="?delete=<?= $index; ?>"><button class="delete">Delete</button></a>
</td>
</tr>
<?php endforeach; ?>

</table>

<br>
<a href="form.php"><button class="new">Add New Student</button></a>

</div>

</body>
</html>