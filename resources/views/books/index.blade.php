<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Библиотека — Список книг</title>
    <style>
        body { font-family: sans-serif; max-width: 850px; margin: 20px auto; padding: 0 15px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        nav svg { width: 20px; height: 20px; }
    </style>
</head>
<body>
    <h1>Каталог книг библиотеки</h1>

    @if ($books->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Автор</th>
                    <th>Год</th>
                    <th>Доступность</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author->name }}</td>
                        <td>{{ $book->year }}</td>
                        <td>{{ $book->is_available ? 'Доступна' : 'Выдана' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div>
            {{ $books->links() }}
        </div>
    @else
        <p>Книг в библиотеке пока нет.</p>
    @endif
</body>
</html>
