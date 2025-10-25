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
    <title>Guest View - Danh sách Hoa</title>
</head>
<body>
    <h1>14 loại hoa tuyệt đẹp thích hợp trồng để khoe hương sắc dịp xuân hè</h1>
    <?php foreach ($flowers as $flower): ?>
        <div>
            <h2><?php echo htmlspecialchars($flower['name']); ?></h2>
            <img src="<?php echo htmlspecialchars($flower['image']); ?>" alt="<?php echo htmlspecialchars($flower['name']); ?>" width="200">
            <p <?php if (strlen($flower['name']) > 20) echo 'style="font-style: italic;"'; ?>>
                <?php echo htmlspecialchars($flower['description']); ?>
            </p>
        </div>
    <?php endforeach; ?>
</body>
</html>
<?php\n// Simple guest view - lists images in images/\n$images = array_filter(scandir(__DIR__ . '/images'), function($f){ return preg_match('/\\.(jpg|jpeg|png|gif)$/i', $f); });\n?>\n<!doctype html>\n<html><head><meta charset="utf-8"><title>Guest View</title></head><body>\n<h1>Guest View - Flower Gallery</h1>\n<ul>\n<?php foreach($images as $img): ?>\n  <li><img src="images/<?php echo htmlspecialchars($img); ?>" style="height:100px"></li>\n<?php endforeach; ?>\n</ul>\n</body></html>