<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body{
            font-family: Arial;
            background: linear-gradient(135deg,#141e30,#243b55);
            margin:0;
            padding:0;
        }
        .box{
            width:400px;
            background:white;
            padding:25px;
            margin:80px auto;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,0.4);
        }
        h2{
            text-align:center;
            color:#243b55;
        }
        input,select{
            width:100%;
            padding:10px;
            margin:8px 0;
            border-radius:6px;
            border:1px solid #ccc;
        }
        button{
            width:100%;
            padding:10px;
            background:#243b55;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }
        button:hover{
            background:#16222a;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Student Registration</h2>
    <form method="POST" action="students.php">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="text" name="regno" placeholder="Registration Number" required>

        <select name="department" required>
            <option value="">Select Department</option>
            <option>BSCS</option>
            <option>BSIT</option>
            <option>BBA</option>
            <option>BSSE</option>
        </select>

        <select name="semester" required>
            <option value="">Select Semester</option>
            <option>1</option><option>2</option><option>3</option>
            <option>4</option><option>5</option><option>6</option>
            <option>7</option><option>8</option>
        </select>

        <button type="submit" name="add">Submit</button>
    </form>
</div>

</body>
</html>