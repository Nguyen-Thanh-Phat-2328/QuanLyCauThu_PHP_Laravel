<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <style>
        .err {
            color: red;
        }
    </style>

    <form action="" method="post">
        @csrf
        <label for="name">nhập tên cầu thủ</label>
        <input type="text" name="name" id="name" placeholder="thanhphat">
        <p class="err"></p>

        <label for="age">nhập tuổi cầu thủ</label>
        <input type="text" name="age" id="age" placeholder="18">
        <p class="err"></p>

        <label for="country">nhập quốc tịch cầu thủ</label>
        <input type="text" name="country" id="country" placeholder="vietnam">
        <p class="err"></p>

        <label for="position">nhập vị trí cầu thủ</label>
        <input type="text" name="position" id="position" placeholder="tiendao">
        <p class="err"></p>

        <label for="salary">nhập lương cầu thủ</label>
        <input type="text" name="salary" id="salary" placeholder="1000$">
        <p class="err"></p>

        <button name="submit">Thêm</button>

        <p class="err"><?php echo $err ?></p>
    </form>
    <a href="{{ url('/player/list') }}"><button>Trang chủ</button></a>
</body>
</html>