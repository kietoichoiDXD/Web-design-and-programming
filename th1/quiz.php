<?php
define('STUDENT_ID', 'B20DCCN001');

$content = file_get_contents(__DIR__ . '/Quiz.txt');
$lines = preg_split('/\r?\n/', trim($content));

$questions = [];
$current_question = '';
$current_answers = [];
$current_correct = '';
foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '') continue;

    if (preg_match('/^\d+\./', $line)) {
        if ($current_question) {
            $questions[] = [
                'question' => $current_question,
                'answers' => $current_answers,
                'correct' => $current_correct
            ];
        }
        $current_question = $line;
        $current_answers = [];
        $current_correct = '';
    } elseif (preg_match('/^[A-Z]\./', $line)) {
        $current_answers[] = $line;
    } elseif (stripos($line, 'ANSWER:') !== false) {
        $current_correct = trim(str_ireplace('ANSWER:', '', $line));
    }
}
if ($current_question) {
    $questions[] = [
        'question' => $current_question,
        'answers' => $current_answers,
        'correct' => $current_correct
    ];
}

shuffle($questions);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài thi trắc nghiệm của sinh viên <?php echo STUDENT_ID; ?></title>
    <style>ul {list-style: none;}</style>
</head>
<body>
    <h1>Bài thi trắc nghiệm của sinh viên <?php echo STUDENT_ID; ?></h1>
    <?php foreach ($questions as $index => $q): ?>
        <h2>Câu <?php echo $index + 1; ?>: <?php echo htmlspecialchars($q['question']); ?></h2>
        <ul>
            <?php foreach ($q['answers'] as $answer): ?>
                <li><?php echo htmlspecialchars($answer); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</body>
</html>
<?php\n$questions = file(__DIR__ . '/Quiz.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);\n?>\n<!doctype html><html><head><meta charset="utf-8"><title>Quiz</title></head><body>\n<h1>Quiz</h1>\n<pre><?php echo htmlspecialchars(implode("\n", $questions)); ?></pre>\n</body></html>