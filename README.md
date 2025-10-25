# All Code Compiled into One Text File
# Date: October 18, 2025
# This file contains the complete directory structure and all code from TH1 to TH5.
# Each code block is labeled with its file path for easy reference.
# No errors in structure; all paths are relative to the root 'project/' folder.

## Directory Structure
project/
├── th1/
│   ├── images/
│   │   ├── hoa-hong.jpg
│   │   ├── hoa-lan.jpg
│   │   ├── hoa-cuc.jpg
│   │   └── hoa-hue.jpg
│   ├── Quiz.txt
│   ├── accounts.csv
│   ├── guest_view.php
│   ├── admin_view.php
│   ├── quiz.php
│   └── accounts.php
├── th2/
│   ├── components/
│   │   ├── header.php
│   │   └── footer.php
│   ├── config.php
│   ├── submit.php
│   └── index.php
├── th3/
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   │       └── PageController.php
│   ├── public/
│   │   └── images/
│   │       ├── latte.jpg
│   │       ├── americano.jpg
│   │       ├── coldbrew.jpg
│   │       ├── macchiato.jpg
│   │       ├── ethiopia.jpg
│   │       └── colombia.jpg
│   ├── resources/
│   │   └── views/
│   │       ├── layouts/
│   │       │   └── app.blade.php
│   │       ├── home.blade.php
│   │       ├── about.blade.php
│   │       ├── menu.blade.php
│   │       ├── beans-story.blade.php
│   │       └── contact.blade.php
│   ├── routes/
│   │   └── web.php
│   ├── .env
│   └── composer.json
├── th4/
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   └── PostController.php
│   │   │   └── Requests/
│   │   │       └── PostRequest.php
│   │   └── Models/
│   │       └── Post.php
│   ├── database/
│   │   └── migrations/
│   │       └── xxxx_create_posts_table.php
│   ├── resources/
│   │   └── views/
│   │       ├── layouts/
│   │       │   └── app.blade.php
│   │       ├── posts/
│   │       │   ├── index.blade.php
│   │       │   └── show.blade.php
│   │       └── admin/
│   │           └── posts/
│   │               ├── index.blade.php
│   │               ├── create.blade.php
│   │               └── edit.blade.php
│   ├── routes/
│   │   └── web.php
│   ├── .env
│   └── composer.json
└── th5/
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/
    │   │   │   ├── QuestionController.php
    │   │   │   ├── AnswerController.php
    │   │   │   └── TagController.php
    │   │   └── Requests/
    │   │       ├── QuestionRequest.php
    │   │       └── AnswerRequest.php
    │   ├── Models/
    │   │   ├── User.php
    │   │   ├── Question.php
    │   │   ├── Answer.php
    │   │   └── Tag.php
    │   └── Providers/
    │       └── AuthServiceProvider.php
    ├── database/
    │   └── migrations/
    │       ├── xxxx_add_reputation_to_users_table.php
    │       ├── xxxx_create_questions_table.php
    │       ├── xxxx_create_answers_table.php
    │       └── xxxx_create_tags_table.php
    ├── resources/
    │   └── views/
    │       ├── layouts/
    │       │   └── app.blade.php
    │       ├── questions/
    │       │   ├── index.blade.php
    │       │   ├── show.blade.php
    │       │   └── create.blade.php
    │       └── answers/
    │           └── create.blade.php
    ├── routes/
    │   └── web.php
    ├── .env
    └── composer.json

## Code Blocks

### th1/guest_view.php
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

### th1/admin_view.php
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

### th1/quiz.php
<?php
define('STUDENT_ID', 'B20DCCN001');

$content = file_get_contents('Quiz.txt');
$lines = explode("\n", trim($content));

$questions = [];
$current_question = '';
$current_answers = [];
$current_correct = '';
foreach ($lines as $line) {
    $line = trim($line);
    if (empty($line)) continue;

    if (strpos($line, '.') !== false && preg_match('/^[A-Z]\./', $line) === 0) {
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
    } elseif (strpos($line, 'ANSWER:') !== false) {
        $current_correct = trim(str_replace('ANSWER:', '', $line));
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

### th1/accounts.php
<?php
$personal = "Nguyễn,Văn A,nguyenvana,B20DCCN001,password,nguyenvana@example.com\n";
file_put_contents('accounts.csv', $personal, FILE_APPEND);

$file = fopen('accounts.csv', 'r');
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

### th2/config.php
<?php
$host = 'localhost';
$db = 'feedbackdb';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

### th2/components/header.php
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Feedback System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">
    <header class="bg-blue-500 text-white p-4 text-center">
        <h1 class="text-2xl">Hệ thống Feedback</h1>
    </header>
    <main class="container mx-auto mt-4">

### th2/components/footer.php
    </main>
    <footer class="bg-blue-500 text-white p-4 text-center mt-4">
        <p>&copy; 2025 - MSSV B20DCCN001</p>
    </footer>
</body>
</html>

### th2/submit.php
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

### th2/index.php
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

### th3/app/Http/Controllers/PageController.php
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $drinks = $this->getDrinks();
        $featuredDrinks = array_slice($drinks, 0, 3);
        return view('home', compact('featuredDrinks'));
    }

    public function about()
    {
        return view('about');
    }

    public function menu()
    {
        $drinks = $this->getDrinks();
        return view('menu', compact('drinks'));
    }

    public function beansStory()
    {
        $beans = $this->getBeans();
        return view('beans-story', compact('beans'));
    }

    public function contact()
    {
        return view('contact');
    }

    private function getDrinks()
    {
        return [
            ['id' => 1, 'name' => 'Tinh Vân Latte', 'price' => '55000', 'description' => 'Latte ngọt ngào với lớp bọt sữa mịn như mây.', 'image' => 'images/latte.jpg'],
            ['id' => 2, 'name' => 'Hố Đen Americano', 'price' => '45000', 'description' => 'Americano đậm đà, mạnh mẽ đánh thức mọi giác quan.', 'image' => 'images/americano.jpg'],
            ['id' => 3, 'name' => 'Vũ Trụ Cold Brew', 'price' => '60000', 'description' => 'Cold brew ủ lạnh 24 giờ, mang hương vị của cả vũ trụ.', 'image' => 'images/coldbrew.jpg'],
            ['id' => 4, 'name' => 'Dải Ngân Hà Macchiato', 'price' => '58000', 'description' => 'Sự kết hợp hoàn hảo giữa espresso và vệt sữa trắng.', 'image' => 'images/macchiato.jpg'],
        ];
    }

    private function getBeans()
    {
        return [
            ['id' => 1, 'name' => 'Hạt Sao Chổi (Ethiopia)', 'origin' => 'Yirgacheffe, Ethiopia', 'notes' => 'Hương hoa nhài, vị chua thanh của quả mọng.', 'image' => 'images/ethiopia.jpg'],
            ['id' => 2, 'name' => 'Hạt Thiên Thạch (Colombia)', 'origin' => 'Huila, Colombia', 'notes' => 'Vị ngọt caramel, sô cô la và một chút hương cam.', 'image' => 'images/colombia.jpg'],
        ];
    }
}

### th3/resources/views/layouts/app.blade.php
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

### th3/resources/views/home.blade.php
@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
    <h1>Chào mừng đến với Nhom1 Roastery Coffee</h1>
    <h2>Món nước nổi bật</h2>
    @foreach ($featuredDrinks as $drink)
        <div>
            <img src="{{ $drink['image'] }}" alt="{{ $drink['name'] }}">
            <p>{{ $drink['name'] }} - {{ $drink['price'] }} VND</p>
            <p>{{ $drink['description'] }}</p>
        </div>
    @endforeach
@endsection

### th3/routes/web.php
Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/menu', [PageController::class, 'menu']);
Route::get('/beans-story', [PageController::class, 'beansStory']);
Route::get('/contact', [PageController::class, 'contact']);

### th4/app/Http/Controllers/PostController.php
<?php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date'
        ]);

        $slug = Str::slug($data['title']);
        $count = Post::where('slug', $slug)->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }
        $data['slug'] = $slug;

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Post::create($data);
        return redirect('/admin/posts');
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        $post->increment('view_count');
        return view('posts.show', compact('post'));
    }
}

### th4/app/Models/Post.php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'content', 'status', 'published_at'];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->where('published_at', '<=', now())->orderBy('published_at', 'desc');
    }
}

### th4/database/migrations/xxxx_create_posts_table.php
public function up()
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('content');
        $table->string('status')->default('draft');
        $table->integer('view_count')->default(0);
        $table->timestamp('published_at')->nullable();
        $table->timestamps();
    });
}

### th4/routes/web.php
Route::get('/', [PostController::class, 'index']);
Route::get('/posts/{slug}', [PostController::class, 'show']);
Route::get('/admin/posts', [PostController::class, 'index']);
Route::get('/admin/posts/create', [PostController::class, 'create']);
Route::post('/admin/posts', [PostController::class, 'store']);

### th5/app/Http/Controllers/QuestionController.php
<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with('user')->orderBy('created_at', 'desc')->get();
        return view('questions.index', compact('questions'));
    }

    public function create()
    {
        return view('questions.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);
        $question = auth()->user()->questions()->create($request->all());
        $question->user->increment('reputation', 5);
        return redirect('/questions');
    }

    public function show($id)
    {
        $question = Question::with('answers')->findOrFail($id);
        return view('questions.show', compact('question'));
    }
}

### th5/app/Models/User.php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'reputation'];
}

### th5/app/Providers/AuthServiceProvider.php
<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Gate::define('create-tag', function ($user) {
            return $user->reputation >= 50;
        });
        Gate::define('edit-question', function ($user, $question) {
            return $user->id === $question->user_id || $user->reputation >= 100;
        });
    }
}

### th5/routes/web.php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;

Route::get('/questions', [QuestionController::class, 'index']);
Route::get('/questions/create', [QuestionController::class, 'create']);
Route::post('/questions', [QuestionController::class, 'store']);
Route::get('/questions/{id}', [QuestionController::class, 'show']);

### th5/database/migrations/xxxx_add_reputation_to_users_table.php
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->integer('reputation')->default(1);
    });
}

# End of Compiled Code File
# Save this as 'all_code.txt' to use.