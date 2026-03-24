<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public $products = [
        ['title' => 'Клавиатура RGB', 'price' => 1500, 'path' => 'item1.jpg'],
        ['title' => 'Мышь игровая', 'price' => 800, 'path' => 'item2.jpg'],
        ['title' => 'Монитор 24"', 'price' => 12000, 'path' => 'item3.jpg'],
        ['title' => 'Коврик XL', 'price' => 300, 'path' => 'item4.jpg'],
        ['title' => 'Наушники', 'price' => 2500, 'path' => 'item5.jpg'],
        ['title' => 'USB-хаб', 'price' => 1200, 'path' => 'item6.jpg'],
        ['title' => 'Веб-камера', 'price' => 3500, 'path' => 'item7.jpg'],
        ['title' => 'Колонки 2.0', 'price' => 950, 'path' => 'item8.jpg'],
    ];

    public function showIndex()
    {
        return view('home'); 
    }

    public function showArray() 
    {
        return view('array', ['array' => $this->products]);
    }


    public function shuffleArray()
    {
        $data = $this->products;
        shuffle($data);
        return view('array', ['array' => $data]);
    }

    public function sortArray()
    {
        $data = $this->products;
        usort($data, fn($a, $b) => $a['price'] <=> $b['price']);
        return view('array', ['array' => $data]);
    }

    public function filterArray()
    {
        $data = array_filter($this->products, fn($item) => $item['price'] > 1000);
        return view('array', ['array' => $data]);
    }
}
