<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Нарушений.нет — Список заявлений</title>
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
        <div style="margin-bottom: 30px;">
            <a href="{{ route('report.create') }}" class="btn-red">создать заявление</a>
        </div>

        <div class="report-grid">
            @foreach($reports as $report)
                <div class="report-card">
                    <div class="card-top">
                        <span>{{ $report->created_at->format('d.m.Y') }}</span>
                        <form method="POST" action="{{ route('reports.destroy', $report->id) }}" style="display:inline;">
                            @method('delete') 
                            @csrf
                            <input type="submit" value="Удалить" class="btn-delete">
                            <a href="{{ route('reports.edit', $report->id) }}" style="text-decoration: none;">✏️</a>    
                        </form>
                    </div>

                    <h3 class="card-title">{{ $report->number }}</h3>

                    <p>{{ $report->description }}</p>

                    <div class="status-row">
                        Статус заявления: <span class="status-val">новое</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
