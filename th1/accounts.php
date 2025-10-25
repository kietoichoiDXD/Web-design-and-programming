<?php
$personal = "Nguyễn,Văn A,nguyenvana,B20DCCN001,password,nguyenvana@example.com\n";
file_put_contents(__DIR__ . '/accounts.csv', $personal, FILE_APPEND);

$file = fopen(__DIR__ . '/accounts.csv', 'r');
$headers = fgetcsv($file);
$data = [];
while ($row = fgetcsv($file)) {
    $data[] = $row;
}
fclose($file);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách Accounts</title>
    <style>
        table { border-collapse: collapse; }
        td, th { border: 1px solid black; padding: 5px; }
        .highlight { background-color: yellow; }
    </style>
</head>
<body>
    <h1>Danh sách Tài khoản</h1>
    <table>
        <thead>
            <tr>
                <?php foreach ($headers as $header): ?>
                    <th><?php echo htmlspecialchars($header); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
                <tr <?php if (strtolower($row[1]) === 'nguyễn') echo 'class="highlight"'; ?>>
                    <?php foreach ($row as $key => $value): ?>
                        <td>
                            <?php 
                            if ($headers[$key] === 'password') {
                                echo str_repeat('*', strlen($value));
                            } else {
                                echo htmlspecialchars($value);
                            }
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<?php\n// Simple login emulation reading accounts.csv\n$accounts = array_map('str_getcsv', file(__DIR__ . '/accounts.csv'));\n$headers = array_shift($accounts);\nif(\$_SERVER['REQUEST_METHOD'] === 'POST'){\n    $u = \$_POST['username'] ?? '';\n    $p = \$_POST['password'] ?? '';\n    foreach($accounts as $a){ if($a[0] === $u && $a[1] === $p){ echo "Logged in as ".htmlspecialchars($u); return; } }\n    echo "Invalid credentials";\n    return;\n}\n?>\n<!doctype html><html><head><meta charset="utf-8"><title>Accounts</title></head><body>\n<form method="post">\n<input name="username" placeholder="username"><br>\n<input name="password" placeholder="password" type="password"><br>\n<button type="submit">Login</button>\n</form>\n</body></html>