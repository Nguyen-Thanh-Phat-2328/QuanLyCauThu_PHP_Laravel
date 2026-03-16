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
        table{
            margin: 0 auto;
            border: 1px solid #000;
        }

        tr, td, th{
            padding: 5px 40px;
            border: 1px solid #000;
        }
    </style>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sinh viên</th>
                <th>Giới tính</th>
                <th>Tuổi</th>
                <th>Lớp</th>
                <th>Sửa</th>
                <th>Xóa</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $dem = 1;
                foreach ($data as $key => $value) {
                    ?>
                        <tr>
                            <td><?php echo $dem ?></td>
                            <td><?php echo $value -> name ?></td>
                            <td><?php echo $value -> gender ?></td>
                            <td><?php echo $value -> age ?></td>
                            <td><?php echo $value -> class ?></td>
                            <td><a href="{{ url('/student/edit/' . $value -> id) }}">edit</a></td>
                            <td><a href="{{ url('/student/delete/' . $value -> id) }}">delete</a></td>
                        </tr>
                    <?php
                    $dem++;
                }    
            ?>
        </tbody>
        <tFoot>
            <tr>
                <td colspan="7" style="text-align: center; padding: 10px 0px;"><a href="{{ url('/student/add') }}" style="text-decoration: none; padding: 2px 8px; background: #767676; color: #ffffff; border-radius: 5px;">Thêm sinh viên</a></td>
            </tr>
        </tFoot>
    </table>
</body>
</html>