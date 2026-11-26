<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q2</title>
</head>
<body>
    <?php
        $students = [
            [
                'name' => 'Nashihin',
                'program' => 'BIK',
                'age' => 21
            ],
            [
                'name' => 'Aiqa',
                'program' => 'BIS',
                'age' => 20
            ],
            [
                'name' => 'Janna',
                'program' => 'BIT',
                'age' => 22
            ]
        ];
    ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Name</th>
            <th>Program</th>
            <th>Age</th>
        </tr>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['program']; ?></td>
            <td><?php echo $student['age']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>