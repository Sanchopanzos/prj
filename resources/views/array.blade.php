<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список товаров</title>
    <style>
        .controls { 
            text-align: center; 
            padding: 20px; 
            background: #f8f9fa;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 0 5px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-family: sans-serif;
        }
        .btn:hover { background-color: #0056b3; }
        .btn-reset { background-color: #6c757d; }

        .product-grid {
            display: flex;      
            flex-wrap: wrap;    
            gap: 20px;          
            padding: 20px;
            justify-content: center; 
        }

        .product-card { 
            border: 1px solid #ccc;
            padding: 15px;
            width: 200px;      
            text-align: center;
            border-radius: 10px; 
            transition: transform 0.2s;
        }
        
        .product-card:hover { transform: scale(1.02); }

        .product-card img {
            max-width: 100%;    
            height: auto;
            border-radius: 5px;
        }
        h3 { font-size: 1.1em; margin: 10px 0; font-family: sans-serif; }
        p { color: #28a745; font-weight: bold; font-family: sans-serif; }
    </style>
</head>
<body>

<div class="controls">
    <a href="{{ route('array.shuffle') }}" class="btn">Перемешать</a>
    <a href="{{ route('array.sort') }}" class="btn">Сортировать (по цене)</a>
    <a href="{{ route('array.filter') }}" class="btn">Дороже 1000 ₽</a>
    <a href="{{ route('array') }}" class="btn btn-reset">Сбросить</a>
</div>

<!-- <div class="controls">
    <a href="{{ route('home') }}" class="btn" style="background-color: #28a745;">← На главную</a>
    
    <a href="{{ route('array.shuffle') }}" class="btn">Перемешать</a>
</div> -->

<div class="product-grid">
    @foreach($array as $item)
        <div class="product-card"> 
            <img src="{{ Vite::asset('resources/images/' . $item['path']) }}" alt="{{ $item['title'] }}">
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['price'] }} ₽</p>
        </div>
    @endforeach
</div>

</body>
</html>
