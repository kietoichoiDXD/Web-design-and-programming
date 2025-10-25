<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<title>@yield('title') - Nhom1 Roastery Coffee</title>
	<script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
	<header class="bg-blue-500 text-white p-4">
		<nav>
			<a href="/">Trang chủ</a> |
			<a href="/about">Giới thiệu</a> |
			<a href="/menu">Thực đơn</a> |
			<a href="/beans-story">Câu chuyện hạt cà phê</a> |
			<a href="/contact">Liên hệ</a>
		</nav>
	</header>
	<main class="p-4">
		@yield('content')
	</main>
	<footer class="bg-blue-500 text-white p-4 text-center">
		&copy; 2025 Nhom1 Roastery Coffee
	</footer>
</body>
</html>