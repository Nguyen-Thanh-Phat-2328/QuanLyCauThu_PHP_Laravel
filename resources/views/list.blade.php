<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        table {
            width: 800px;
        }

        h1, table {
            margin: 10px auto;
            text-align: center;
        }

        tr, td, th {
            padding: 10px 20px;
            border: 1px solid #000;
        }

        #button {
            float: right;
            margin: 2px;
            margin-right: 10px;
        }
    </style>

    <table>
        <h1>Quản lý cầu thủ</h1>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên cầu thủ</th>
                <th>Tuổi</th>
                <th>Quốc tịch</th>
                <th>Vị trí</th>
                <th>Lương</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach($data as $key => $value) {
                    ?>
                        <tr>
                            <td><?php echo $value->id ?></td>
                            <td><?php echo $value->name ?></td>
                            <td><?php echo $value->age ?></td>
                            <td><?php echo $value->country ?></td>
                            <td><?php echo $value->position ?></td>
                            <td><?php echo $value->salary ?></td>
                            <td><a href="{{ url('/player/edit/' . $value->id) }}">edit</a></td>
                            <td><a href="{{ url('/player/delete/' . $value->id) }}">delete</a></td>
                        </tr>
                    <?php
                }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8"><a href="{{ url('/player/add') }}"><button id="addButton">Thêm cầu thủ</button></a></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>