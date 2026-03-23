<style>
    .product-grid {
        display: flex;      /* Включаем Flexbox */
        flex-wrap: wrap;    /* Разрешаем перенос на новую строку */
        gap: 20px;          /* Расстояние между карточками */
        padding: 20px;
        justify-content: center; /* Центрируем сетку */
    }
    
    /* Имя класса должно совпадать с тем, что в HTML ниже */
    .product-card { 
        border: 1px solid #ccc;
        padding: 15px;
        width: 200px;       /* Ширина одной карточки */
        text-align: center;
        border-radius: 10px; /* Немного скруглим углы для красоты */
    }
    
    .product-card img {
        max-width: 100%;    
        height: auto;
        border-radius: 5px;
    }
</style>

<div class="product-grid"> <!-- Общий контейнер -->
    @foreach($array as $item)
        <div class="product-card"> <!-- Карточка товара -->
            <!-- Путь к картинке склеивается через точку -->
            <img src="{{ Vite::asset('resources/images/' . $item['path']) }}" alt="{{ $item['title'] }}">
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['price'] }} ₽</p>
        </div>
    @endforeach
</div>
