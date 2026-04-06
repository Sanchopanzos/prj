<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование заявления</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container">
        <nav class="breadcrumb">
            <a href="{{ route('report.index') }}">Главная</a> &gt; Редактирование
        </nav>

        <div class="form-card">
            {{-- В action передаем ID отчета, который редактируем --}}
            <form method="POST" action="{{ route('reports.update', $report->id) }}">
                @csrf
                @method('put') {{-- ПУНКТ 7: Обязательно для обновления --}}

                <div class="form-group">
                    <label>Регистрационный номер авто:</label>
                    {{-- ПУНКТ 6: Выводим текущее значение через value --}}
                    <input type="text" name="number" class="form-input" value="{{ $report->number }}" required>
                </div>

                <div class="form-group">
                    <label>Описание нарушения:</label>
                    {{-- В textarea значение пишется МЕЖДУ тегами --}}
                    <textarea name="description" class="form-textarea" required>{{ $report->description }}</textarea>
                </div>

                <button type="submit" class="btn-red">Обновить данные</button>
            </form>
        </div>
    </div>
</body>
</html>
