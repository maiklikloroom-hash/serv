<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Предметы</title>
</head>
<body>
    <?php $base = $_SERVER['SCRIPT_NAME']; ?>

    <nav>
        <a href="<?php echo $base; ?>">Студенты</a> |
        <a href="<?php echo $base; ?>/Subjects">Предметы</a> |
        <a href="<?php echo $base; ?>/Uspishinst">Успеваемость</a>
    </nav>

    <hr>

    <form action="<?php echo $base; ?>/Subjects/addSubject" method="POST">
        <input type="text" name="name" placeholder="Название предмета" maxlength="255" required>
        <input type="submit" value="Добавить">
    </form>

    <hr>

    <?php if($subjects){ ?>
    <table>
        <tr>
            <th>Предмет</th>
            <th>Действие</th>
        </tr>
        <?php foreach($subjects as $s){ $fid = 'f'.(int)$s['id']; ?>
        <tr>
            <td>
                <form id="<?php echo $fid; ?>" method="POST" action="<?php echo $base; ?>/Subjects/actions"></form>
                <input type="text" name="name" form="<?php echo $fid; ?>" value="<?php echo htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8'); ?>" maxlength="255" required>
            </td>
            <td>
                <button type="submit" form="<?php echo $fid; ?>" name="update" value="<?php echo (int)$s['id']; ?>">Update</button>
                <button type="submit" form="<?php echo $fid; ?>" name="delete" value="<?php echo (int)$s['id']; ?>">Delete</button>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>

</body>
</html>
