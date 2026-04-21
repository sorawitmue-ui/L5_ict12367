<!DOCTYPE html>
<html>
<head>
    <title>เพิ่มข้อมูล</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>เพิ่มข้อมูลพนักงาน</h2>

    <form action="L5insertData.php" method="POST">

        <input type="text" name="fname" class="form-control mb-2" placeholder="ชื่อ" required>
        <input type="text" name="lname" class="form-control mb-2" placeholder="นามสกุล" required>

        เพศ:
        <input type="radio" name="gender" value="ชาย"> ชาย
        <input type="radio" name="gender" value="หญิง"> หญิง
        <br><br>

        ทักษะ:
        <input type="checkbox" name="skills[]" value="PHP"> PHP
        <input type="checkbox" name="skills[]" value="Java"> Java
        <input type="checkbox" name="skills[]" value="Python"> Python
        <br><br>

        <button type="submit" class="btn btn-success">บันทึก</button>
        <button type="reset" class="btn btn-warning">ล้าง</button>
        <a href="L5index.php" class="btn btn-primary">กลับ</a>

    </form>
</div>

</body>
</html>