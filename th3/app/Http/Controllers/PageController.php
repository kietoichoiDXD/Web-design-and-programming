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