@extends('layouts.app')

@section('content')
    <style>
        code {
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 1.15em;
            color: #666;
            background-color: #f5f5f5;
            padding: 2px 6px;
            border-radius: 3px;
        }
        
        pre {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #ddd;
        }
        
        pre code {
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 1.15em;
            color: #666;
            background-color: transparent;
            padding: 0;
        }
    </style>

    <h1>Работа с файлами в PHP</h1>

    <p>PHP предоставляет широкий набор функций для работы с файлами — их можно открывать, читать, записывать, создавать и удалять. Работа с файлами часто используется для хранения данных, логирования, загрузки изображений и т.д.</p>

    <hr>

    <h2>1. Проверка существования файла или папки</h2>

    <pre><code>
// Проверить, существует ли файл
if (file_exists("data.txt")) {
    echo "Файл существует!";
} else {
    echo "Файл не найден!";
}

// Проверить, является ли путь файлом или директорией
echo is_file("data.txt"); // true/false
echo is_dir("uploads");   // true/false
</code></pre>
    <p><strong>Результат:</strong> <strong>Файл не найден!</strong> (если файл data.txt не существует) или <strong>Файл существует!</strong> (если существует)</p>

    <hr>

    <h2>2. Открытие файла</h2>

    <p>Для открытия используется функция <code>fopen()</code>. Она возвращает указатель на файл, с которым можно дальше работать.</p>

    <p><b>Режимы открытия:</b></p>
    <ul>
        <li><code>"r"</code> — чтение (файл должен существовать)</li>
        <li><code>"r+"</code> — чтение и запись</li>
        <li><code>"w"</code> — запись (перезаписывает файл или создаёт новый)</li>
        <li><code>"w+"</code> — чтение и запись (перезаписывает файл)</li>
        <li><code>"a"</code> — добавление (запись в конец файла)</li>
        <li><code>"a+"</code> — чтение и добавление</li>
    </ul>

    <pre><code>
$file = fopen("data.txt", "r");

if ($file) {
    echo "Файл открыт успешно!";
    fclose($file);
} else {
    echo "Ошибка при открытии файла!";
}
</code></pre>
    <p><strong>Результат:</strong> <strong>Файл открыт успешно!</strong> (если файл существует) или <strong>Ошибка при открытии файла!</strong> (если нет)</p>

    <hr>

    <h2>3. Чтение из файла</h2>

    <h3>Способ 1: fgets()</h3>
    <p>Считывает файл построчно:</p>

    <pre><code>
$file = fopen("data.txt", "r");

while (!feof($file)) {
    $line = fgets($file);
    echo $line . "&lt;br&gt;";
}

fclose($file);
</code></pre>

    <h3>Способ 2: fread()</h3>
    <p>Читает файл полностью или указанное количество байт:</p>

    <pre><code>
$file = fopen("data.txt", "r");
$content = fread($file, filesize("data.txt"));
fclose($file);

echo $content;
</code></pre>

    <h3>Способ 3: file_get_contents()</h3>
    <p>Простая функция для чтения всего файла в строку:</p>

    <pre><code>
$content = file_get_contents("data.txt");
echo $content;
</code></pre>
    <p><strong>Результат:</strong> <strong>Выводит всё содержимое файла data.txt</strong></p>

    <hr>

    <h2>4. Запись в файл</h2>

    <h3>Способ 1: fwrite()</h3>
    <p>Записывает данные в открытый файл:</p>

    <pre><code>
$file = fopen("data.txt", "w"); // перезапишет файл
fwrite($file, "Привет, файл!\n");
fwrite($file, "Ещё одна строка\n");
fclose($file);
</code></pre>

    <h3>Способ 2: file_put_contents()</h3>
    <p>Простой способ записать строку в файл:</p>

    <pre><code>
file_put_contents("data.txt", "Привет, мир!");
</code></pre>
    <p><strong>Результат:</strong> <strong>Создаёт/перезаписывает файл data.txt с содержимым "Привет, мир!"</strong></p>

    <p>Чтобы добавить данные, используйте флаг <code>FILE_APPEND</code>:</p>

    <pre><code>
file_put_contents("data.txt", "Добавлено позже\n", FILE_APPEND);
</code></pre>
    <p><strong>Результат:</strong> <strong>Добавляет строку "Добавлено позже" в конец файла data.txt</strong></p>

    <hr>

    <h2>5. Чтение файла в массив</h2>

    <p>Функция <code>file()</code> считывает файл построчно в массив:</p>

    <pre><code>
$lines = file("data.txt");

foreach ($lines as $line) {
    echo $line . "&lt;br&gt;";
}
</code></pre>
    <p><strong>Результат:</strong> <strong>Выводит каждую строку файла с переносом</strong></p>

    <hr>

    <h2>6. Удаление, копирование и переименование файлов</h2>

    <pre><code>
// Копировать файл
copy("data.txt", "backup.txt");

// Переименовать файл
rename("backup.txt", "copy.txt");

// Удалить файл
unlink("copy.txt");
</code></pre>
    <p><strong>Результат:</strong> <strong>Создаёт копию файла, переименовывает её и затем удаляет</strong></p>

    <hr>

    <h2>7. Работа с директориями</h2>

    <pre><code>
// Создать папку
mkdir("uploads");

// Проверить, существует ли
if (is_dir("uploads")) echo "Папка есть";

// Удалить папку (если пуста)
rmdir("uploads");
</code></pre>
    <p><strong>Результат:</strong> <strong>Создаёт папку uploads, проверяет существование (выводит "Папка есть"), затем удаляет её</strong></p>

    <h3>Перебор содержимого папки:</h3>

    <pre><code>
$dir = opendir(".");

while (($file = readdir($dir)) !== false) {
    echo "Файл: $file &lt;br&gt;";
}

closedir($dir);
</code></pre>
    <p><strong>Результат:</strong> <strong>Файл: .<br>Файл: ..<br>Файл: index.php<br>...</strong> (выводит список всех файлов в текущей директории)</p>

    <hr>

    <h2>8. Работа с CSV-файлами</h2>

    <p>Часто требуется читать или записывать таблицы (например, экспорт из Excel). PHP поддерживает CSV через <code>fgetcsv()</code> и <code>fputcsv()</code>.</p>

    <pre><code>
// Чтение CSV
$file = fopen("data.csv", "r");

while (($row = fgetcsv($file, 1000, ",")) !== false) {
    print_r($row);
}

fclose($file);
</code></pre>

    <pre><code>
// Запись CSV
$file = fopen("data.csv", "w");

$data = [
    ["Имя", "Возраст"],
    ["Иван", 25],
    ["Мария", 22]
];

foreach ($data as $row) {
    fputcsv($file, $row);
}

fclose($file);
</code></pre>

    <hr>

    <h2>9. Обработка ошибок</h2>

    <p>При работе с файлами важно проверять ошибки — например, если файл не найден или нет прав доступа.</p>

    <pre><code>
$file = @fopen("nofile.txt", "r");

if (!$file) {
    echo "Не удалось открыть файл!";
}
</code></pre>

    <p>Символ <code>@</code> подавляет предупреждения, но лучше обрабатывать ошибки корректно:</p>

    <pre><code>
if (!file_exists("data.txt")) {
    die("Файл отсутствует!");
}
</code></pre>

    <hr>

    <h2>10. Практические советы</h2>

    <ul>
        <li>Всегда закрывайте файлы функцией <code>fclose()</code>.</li>
        <li>Проверяйте существование файла перед открытием.</li>
        <li>Для простых задач используйте <code>file_get_contents()</code> и <code>file_put_contents()</code>.</li>
        <li>Не храните важные данные (пароли, токены) в открытых текстовых файлах.</li>
        <li>Для загрузки файлов через форму используйте суперглобальный массив <code>$_FILES</code> и функцию <code>move_uploaded_file()</code>.</li>
    </ul>

    <hr>

    <h2>11. Пример: добавление записи в лог</h2>

    <pre><code>
$log = date("Y-m-d H:i:s") . " - Пользователь вошёл в систему\n";
file_put_contents("log.txt", $log, FILE_APPEND);
</code></pre>
    <p><strong>Результат:</strong> <strong>Добавляет в файл log.txt строку вида "2025-11-03 14:30:45 - Пользователь вошёл в систему"</strong></p>

    <p>Теперь в файле <code>log.txt</code> будет сохраняться история действий.</p>

@endsection
