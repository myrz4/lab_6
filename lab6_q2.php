<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lab 6 - PHP2</title>
</head>
<body>

<?php
$students = [
    ["name" => "Alice", "program" => "BIP", "age" => 21],
    ["name" => "Bob",   "program" => "BIS", "age" => 20],
    ["name" => "Raju",  "program" => "BIT", "age" => 22]
];
?>

<!-- FORCE EXACT BORDER LIKE THE PHOTO -->
<table border="2" cellspacing="0" cellpadding="6">
    <tr>
        <th>Name</th>
        <th>Program</th>
        <th>Age</th>
    </tr>

    <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['name'] ?></td>
            <td><?= $s['program'] ?></td>
            <td><?= $s['age'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>