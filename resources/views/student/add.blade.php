<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Thêm sinh viên</h2>
    <form action="" method="post">
        @csrf
        Nhập tên
        <input type="text" name="name">
        <p></p>
        Chọn giới tính
        <select name="gender" id="">
            <option value="1">Nam</option>
            <option value="2">Nữ</option>
        </select>
        <p></p>
        Nhập tuổi
        <input type="text" name="age">
        <p></p>
        Nhập lớp
        <input type="text" name="class">
        <p></p>

        <button type="submit" name="submit">Thêm sinh viên</button>
    </form>
</body>
</html>