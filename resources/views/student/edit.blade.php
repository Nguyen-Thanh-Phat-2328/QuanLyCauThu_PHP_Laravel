<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Sửa sinh viên</h2>
    <form action="" method="post">
        @csrf
        Nhập tên
        <input type="text" name="name" value="<?php echo $student[0]->name ?>">
        <p></p>
        Chọn giới tính
        <select name="gender" id="">
            <option value="1" <?php echo $student[0]->gender == 'Nam' ? 'selected' : '' ?>>Nam</option>
            <option value="2" <?php echo $student[0]->gender == 'Nữ' ? 'selected' : '' ?>>Nữ</option>
        </select>
        <p></p>
        Nhập tuổi
        <input type="text" name="age" value="<?php echo $student[0]->age ?>">
        <p></p>
        Nhập lớp
        <input type="text" name="class" value="<?php echo $student[0]->class ?>">
        <p></p>

        <button type="submit" name="submit">Sửa sinh viên</button>
    </form>
</body>
</html>