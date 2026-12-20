<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // دالة private ترجع مصفوفة تحتوي على 6 وجبات (أكثر من 5 عناصر و4 حقول لكل عنصر)
    private function getProducts(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'برجر أطلب كلاسيك',
                'restaurant' => 'برجر هاوس',
                'category' => 'برجر',
                'price' => 35,
                'description' => 'قطعة لحم بقري مشوية مع جبنة شيدر وخس وطماطم وصوص أطلب الخاص.',
            ],
            2 => [
                'id' => 2,
                'name' => 'بيتزا مارجريتا إيطالي',
                'restaurant' => 'بيتزا روما',
                'category' => 'بيتزا',
                'price' => 55,
                'description' => 'عجينة رقيقة مع صلصة طماطم طازجة وجبنة موزاريلا وأوراق الريحان.',
            ],
            3 => [
                'id' => 3,
                'name' => 'وجبة شاورما عربي دبل',
                'restaurant' => 'شاورما السلطان',
                'category' => 'شاورما',
                'price' => 45,
                'description' => 'شاورما دجاج متبلة مع بطاطا مقلية، مخلل، وثومية كريمية.',
            ],
            4 => [
                'id' => 4,
                'name' => 'سوبر كرانشي تشيكن',
                'restaurant' => 'كنتاكي أطلب',
                'category' => 'برجر',
                'price' => 40,
                'description' => 'صدور دجاج مقرمشة مع صوص حار وخس وخبز بريوش طازج.',
            ],
            5 => [
                'id' => 5,
                'name' => 'بيتزا بيبروني حارة',
                'restaurant' => 'بيتزا روما',
                'category' => 'بيتزا',
                'price' => 65,
                'description' => 'شرائح بيبروني بقري مع جبنة موزاريلا وفلفل هالبينو.',
            ],
            6 => [
                'id' => 6,
                'name' => 'كريب شاورما جبن',
                'restaurant' => 'شاورما السلطان',
                'category' => 'شاورما',
                'price' => 30,
                'description' => 'عجينة كريب محشوة بشاورما دجاج وجبنة موزاريلا سايحة.',
            ],
        ];
    }

    // عرض كل العناصر
    public function index()
    {
        $products = $this->getProducts();
        return view('products.index', compact('products'));
    }

    // عرض عنصر واحد حسب الرقم مع abort(404)
    public function show(string $id)
    {
        $products = $this->getProducts();

        if (!isset($products[$id])) {
            abort(404);
        }

        $product = $products[$id];
        return view('products.show', compact('product'));
    }

    // دالة البونص: فلترة الوجبات حسب التصنيف
    public function category(string $name)
    {
        $allProducts = $this->getProducts();
        $products = array_filter($allProducts, function ($item) use ($name) {
            return $item['category'] === $name;
        });

        return view('products.index', compact('products', 'name'));
    }
}