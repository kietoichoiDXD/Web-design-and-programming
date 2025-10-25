<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC");
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once 'components/header.php'; ?>
<h2 class="text-xl mb-4">Danh sách Feedback</h2>
<a href="submit.php" class="bg-green-500 text-white p-2 mb-4 inline-block">Gửi Feedback Mới</a>
<?php if (empty($feedbacks)): ?>
	<p>Chưa có feedback nào.</p>
<?php else: ?>
	<?php foreach ($feedbacks as $fb): ?>
		<div class="border p-4 mb-4 <?php if (stripos($fb['title'], 'urgent') !== false) echo 'border-red-500 bg-yellow-100'; ?>">
			<h3 class="text-lg"><?php echo htmlspecialchars($fb['title']); ?></h3>
			<p><?php echo htmlspecialchars($fb['content']); ?></p>
			<p>Gửi bởi: <?php echo htmlspecialchars($fb['name']); ?> (<?php echo htmlspecialchars($fb['student_id']); ?>) - Email: <?php echo htmlspecialchars($fb['email']); ?></p>
			<p>Thời gian: <?php echo $fb['created_at']; ?></p>
		</div>
	<?php endforeach; ?>
<?php endif; ?>
<?php require_once 'components/footer.php'; ?>