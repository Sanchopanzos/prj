
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProjectTry2</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header>
        <img src="{{ Vite::asset('resources/images/ZZZLogo.png') }}" alt="">

        <nav>
            <ul>
                <li><a href="{{ route('home') }}">Главная</a></li>
                <li><a href="{{ route('array') }}">Массивы</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <img src="{{ Vite::asset('resources/images/hollow.jpg') }}" alt="">
        <p>Hollows are supernatural disasters in Zenless Zone Zero. 
            They are dark, disordered dimensions that appear out of thin air, swallowing up large portions of the physical world. 
            People and objects left inside Hollows are subject to deadly Ether corruption, and monsters known as Ethereals roam within them. 
            Despite their many dangers, some people willingly enter Hollows in search of wealth, resources, and research data. 
            Proxies help guide these people in their exploration of Hollows, often breaking the law to do so.
        </p>
    </main>
</body>

<footer>
    <hr>
    <p>© 2024 Фамилия Имя Отчество</p>
</footer>

</html>