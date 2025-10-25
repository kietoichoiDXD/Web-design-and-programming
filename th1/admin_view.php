<?php
$flowers = [
    [
        'name' => 'Hoa Hồng',
        'description' => 'Hoa Hồng là biểu tượng của tình yêu, với mùi hương quyến rũ và màu sắc rực rỡ.',
        'image' => 'images/hoa-hong.jpg'
    ],
    [
        'name' => 'Hoa Lan',
        'description' => 'Hoa Lan nở quanh năm, thơm ngát và dễ trồng.',
        'image' => 'images/hoa-lan.jpg'
    ],
    [
        'name' => 'Hoa Cúc Dài Hơn Hai Mươi Ký Tự Để Test',
        'description' => 'Hoa Cúc là loài hoa phổ biến, nở vào mùa thu.',
        'image' => 'images/hoa-cuc.jpg'
    ],
    [
        'name' => 'Hoa Huệ',
        'description' => 'Hoa Huệ có mùi thơm dễ chịu, thích hợp cho ban công.',
        'image' => 'images/hoa-hue.jpg'
    ]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin View - Quản lý Hoa</title>
</head>
<body>
    <h1>Quản lý Danh sách Hoa</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Tên Hoa</th>
                <th>Mô tả</th>
                <th>Hình ảnh</th>
                <th>Đánh giá</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($flowers as $flower): ?>
                <tr>
                    <td><?php echo htmlspecialchars($flower['name']); ?></td>
                    <td><?php echo htmlspecialchars($flower['description']); ?></td>
                    <td><img src="<?php echo htmlspecialchars($flower['image']); ?>" alt="<?php echo htmlspecialchars($flower['name']); ?>" width="100"></td>
                    <td>
                        <?php
                        $desc_lower = strtolower($flower['description']);
                        if (strpos($desc_lower, 'nở') !== false || strpos($desc_lower, 'thơm') !== false) {
                            echo 'Ưa chuộng';
                        } else {
                            echo 'Bình thường';
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<?php\n// Very small admin view to show accounts.csv\n$csv = array_map('str_getcsv', file(__DIR__ . '/accounts.csv'));\n?>\n<!doctype html><html><head><meta charset="utf-8"><title>Admin View</title></head><body>\n<h1>Admin - Accounts</h1>\n<table border="1">\n<?php foreach($csv as $row): ?><tr><?php foreach($row as $col): ?><td><?php echo htmlspecialchars($col); ?></td><?php endforeach; ?></tr><?php endforeach; ?>\n</table>\n</body></html>