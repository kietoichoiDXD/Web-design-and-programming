<?php
require_once 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = trim($_POST['title'] ?? '');
	$content = trim($_POST['content'] ?? '');
	$name = trim($_POST['name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$student_id = trim($_POST['student_id'] ?? '');

	if (empty($title)) $errors[] = 'Tiêu đề không được để trống.';
	if (empty($content)) $errors[] = 'Nội dung không được để trống.';
	if (empty($name)) $errors[] = 'Tên không được để trống.';
	if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
	if ($student_id !== 'B20DCCN001') $errors[] = 'MSSV không hợp lệ.';

	if (empty($errors)) {
		$stmt = $pdo->prepare("INSERT INTO feedback (title, content, name, email, student_id) VALUES (?, ?, ?, ?, ?)");
		$stmt->execute([$title, $content, $name, $email, $student_id]);
		header('Location: index.php');
		exit;
	}
}
?>

<?php require_once 'components/header.php'; ?>
<h2 class="text-xl mb-4">Gửi Feedback</h2>
<?php if (!empty($errors)): ?>
	<ul class="text-red-500 mb-4">
		<?php foreach ($errors as $error): ?>
			<li><?php echo $error; ?></li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>
<form method="POST" class="space-y-4">
	<input type="hidden" name="student_id" value="B20DCCN001">
	<div>
		<label>Tiêu đề:</label>
		<input type="text" name="title" class="border p-2 w-full" required value="<?php echo htmlspecialchars($title ?? ''); ?>">
	</div>
	<div>
		<label>Nội dung:</label>
		<textarea name="content" class="border p-2 w-full" required><?php echo htmlspecialchars($content ?? ''); ?></textarea>
	</div>
	<div>
		<label>Tên:</label>
		<input type="text" name="name" class="border p-2 w-full" required value="<?php echo htmlspecialchars($name ?? ''); ?>">
	</div>
	<div>
		<label>Email:</label>
		<input type="email" name="email" class="border p-2 w-full" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
	</div>
	<button type="submit" class="bg-blue-500 text-white p-2">Gửi</button>
</form>
<?php require_once 'components/footer.php'; ?>