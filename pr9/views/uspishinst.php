<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Успеваемость</title>
</head>
<body>
    <?php $base = $_SERVER['SCRIPT_NAME']; ?>

    <nav>
        <a href="<?php echo $base; ?>">Студенты</a> |
        <a href="<?php echo $base; ?>/Subjects">Предметы</a> |
        <a href="<?php echo $base; ?>/Uspishinst">Успеваемость</a>
    </nav>

    <hr>

    <form action="<?php echo $base; ?>/Uspishinst/addRecord" method="POST">
        <select name="student_id" required>
            <?php foreach($students as $st){ ?>
            <option value="<?php echo (int)$st['id']; ?>"><?php echo htmlspecialchars($st['name'], ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } ?>
        </select>
        <select name="subject_id" required>
            <?php foreach($subjects as $sb){ ?>
            <option value="<?php echo (int)$sb['id']; ?>"><?php echo htmlspecialchars($sb['name'], ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } ?>
        </select>
        <input type="number" name="grade" placeholder="Оценка" min="0" max="100" required>
        <input type="submit" value="Добавить">
    </form>

    <hr>

    <form action="<?php echo $base; ?>/Uspishinst" method="GET">
        <input type="text" name="q" placeholder="Поиск" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="submit" value="Найти">
        <a href="<?php echo $base; ?>/Uspishinst">Сбросить</a>
    </form>

    <hr>

    <?php if($records){ ?>
    <table>
        <tr>
            <th>Студент</th>
            <th>Предмет</th>
            <th>Оценка</th>
            <th>Действие</th>
        </tr>
        <?php foreach($records as $r){ $fid = 'f'.(int)$r['id']; ?>
        <tr>
            <td>
                <form id="<?php echo $fid; ?>" method="POST" action="<?php echo $base; ?>/Uspishinst/actions"></form>
                <select name="student_id" form="<?php echo $fid; ?>">
                    <?php foreach($students as $st){ ?>
                    <option value="<?php echo (int)$st['id']; ?>"<?php echo ((int)$st['id'] === (int)$r['student_id']) ? ' selected' : ''; ?>><?php echo htmlspecialchars($st['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php } ?>
                </select>
            </td>
            <td>
                <select name="subject_id" form="<?php echo $fid; ?>">
                    <?php foreach($subjects as $sb){ ?>
                    <option value="<?php echo (int)$sb['id']; ?>"<?php echo ((int)$sb['id'] === (int)$r['subject_id']) ? ' selected' : ''; ?>><?php echo htmlspecialchars($sb['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php } ?>
                </select>
            </td>
            <td><input type="number" name="grade" form="<?php echo $fid; ?>" value="<?php echo (int)$r['grade']; ?>" min="0" max="100" required></td>
            <td>
                <button type="submit" form="<?php echo $fid; ?>" name="update" value="<?php echo (int)$r['id']; ?>">Update</button>
                <button type="submit" form="<?php echo $fid; ?>" name="delete" value="<?php echo (int)$r['id']; ?>">Delete</button>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>

</body>
</html>
