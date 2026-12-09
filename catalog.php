<?php
$file = file_get_contents("books.json");
$data = json_decode($file, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("Invalid JSON: " . json_last_error_msg());
}

$books = $data['books'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$totalCopies = 0;
$availableBooks = 0;

foreach ($books as $b) {
    $totalCopies += $b['copies'];

    if ($b['available'] === true) {
        $availableBooks++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SLCB Library Catalog</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            padding: 30px;
        }

        h1 {
            color: #123b63;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #123b63;
            color: white;
        }

        tr:nth-child(even) {
            background: #eaf2f8;
        }

        .summary {
            margin-top: 20px;
            padding: 15px;
            background: white;
        }
    </style>
</head>

<body>

<h1>St. Louis College of Bulanao Library</h1>

<table>
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Year</th>
        <th>Genres</th>
        <th>Shelf</th>
        <th>Status</th>
    </tr>

    <?php foreach ($books as $b): ?>
    <tr>
        <td>
            <?php echo e($b['title']); ?>

            <?php if ($b['subtitle'] !== null): ?>
                <br>
                <small><?php echo e($b['subtitle']); ?></small>
            <?php endif; ?>
        </td>

        <td><?php echo e($b['author']); ?></td>

        <td><?php echo e($b['year']); ?></td>

        <td><?php echo e(implode(', ', $b['genres'])); ?></td>

        <td>
            Floor <?php echo e($b['shelf']['floor']); ?>
            · <?php echo e($b['shelf']['section']); ?>
        </td>

        <td>
            <?php echo $b['available'] ? 'Available' : 'Borrowed'; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="summary">
    <h3>Total Copies: <?php echo $totalCopies; ?></h3>
    <h3>Available Books: <?php echo $availableBooks; ?></h3>
</div>

</body>
</html>