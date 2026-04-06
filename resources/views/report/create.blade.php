<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создание заявления — Нарушений.нет</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <header class="header">
        <div class="container header-flex">
            <div class="logo">НАРУШЕНИЙ.<span class="red">НЕТ</span></div>
            <div class="user">Носова Ольга Петровна ▾</div>
        </div>
    </header>

    <div class="container">
        <nav class="breadcrumb">
            <a href="{{ route('report.index') }}">Главная</a> &gt; Создание заявления
        </nav>

        <div class="form-card">
            <form method="POST" action="{{ route('reports.store') }}">
                
                {{-- Пункт 3: Директива защиты от CSRF-атак --}}
                @csrf

                <div class="form-group">
                    <label>Регистрационный номер авто:</label>
                    <input type="text" name="number" class="form-input" placeholder="А123ВС 174" required>
                </div>

                <div class="form-group">
                    <label>Описание нарушения:</label>
                    <textarea name="description" class="form-textarea" placeholder="Опишите ситуацию..." required></textarea>
                </div>


                <button type="submit" class="btn-red">создать заявление</button>
            </form>
        </div>
    </div>

</body>
</html>
