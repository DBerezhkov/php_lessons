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

    <h1>Базовый синтаксис PHP</h1>

    <h2>Введение</h2>
    <p>PHP — это язык сценариев, который встраивается прямо в HTML.
        Он выполняется на сервере и генерирует HTML-код, который отправляется в браузер.</p>

    <h3>Пример простого PHP-кода:</h3>
    <pre><code>&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;

&lt;?php
echo "Привет, мир!";
?&gt;

&lt;/body&gt;
&lt;/html&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет, мир!</strong></p>

    <h2>PHP-теги</h2>
    <p>Код PHP всегда заключается между тегами <code>&lt;?php</code> и <code>?&gt;</code>.
        Всё, что находится внутри — выполняется интерпретатором PHP.
        Всё, что снаружи — просто HTML.</p>

    <h3>Основные типы PHP-тегов:</h3>
    <ul>
        <li><code>&lt;?php ... ?&gt;</code> — стандартный, рекомендуется всегда.</li>
        <li><code>&lt;?= ... ?&gt;</code> — сокращённая форма для вывода (эквивалент <code>echo</code>).</li>
    </ul>

    <h3>Пример:</h3>
    <pre><code>&lt;?php echo "Hello!"; ?&gt;
&lt;?= "Hello, мир!"; ?&gt;</code></pre>
    <p><strong>Результат:</strong> <strong>Hello!Hello, мир!</strong></p>

    <h2>Комментарии</h2>
    <p>Комментарии не выполняются и используются для пояснений в коде.</p>

    <pre><code>&lt;?php
// Однострочный комментарий

# Альтернативный однострочный комментарий (редко используется)

/*
Многострочный комментарий
Можно писать сколько угодно строк
*/
?&gt;
</code></pre>

    <h2>Чувствительность к регистру</h2>
    <p>В PHP имена переменных чувствительны к регистру, а имена функций и ключевые слова — нет.</p>

    <pre><code>&lt;?php
$test = "Привет!";
echo $test; // OK
// echo $Test; // Ошибка: переменная другая

ECHO "Можно писать и так"; // OK
Echo "и так"; // OK
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет!Можно писать и таки так</strong></p>

    <h2>Инструкции и точки с запятой</h2>
    <p>Каждая инструкция в PHP должна заканчиваться точкой с запятой (<code>;</code>).</p>

    <pre><code>&lt;?php
echo "Одна строка";
echo "Вторая строка";
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Одна строкаВторая строка</strong></p>

    <h2>Пробелы и отступы</h2>
    <p>Пробелы и переносы строк не влияют на выполнение кода, но помогают читабельности.
        Принято использовать 4 пробела (или таб) для отступа.</p>

    <pre><code>&lt;?php
if (true) {
    echo "Это читаемо!";
}
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Это читаемо!</strong></p>

    <h2>Вывод данных</h2>

    <h3>Команда echo</h3>
    <p>Самый часто используемый способ вывести текст, число или переменную — это <code>echo</code>.</p>

    <pre><code>&lt;?php
echo "Привет, мир!";
echo "&lt;br&gt;";
echo "Сегодня отличный день!";
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет, мир!<br>Сегодня отличный день!</strong></p>

    <h3>Команда print</h3>
    <p><code>print</code> похожа на <code>echo</code>, но возвращает значение (1), поэтому может использоваться в выражениях.</p>

    <pre><code>&lt;?php
print "Привет из print!";
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет из print!</strong></p>

    <h2>PHP и HTML вместе</h2>
    <p>PHP можно вставлять прямо внутрь HTML. Это удобно для динамических страниц.</p>

    <pre><code>&lt;h1&gt;Мой сайт&lt;/h1&gt;
&lt;p&gt;Сегодня: &lt;?php echo date("d.m.Y"); ?&gt;&lt;/p&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Мой сайт<br>Сегодня: 03.11.2025</strong> (дата будет текущей)</p>

    <h2>Закрывающий тег PHP</h2>
    <p>В чистых PHP-файлах (например, конфигурациях или классах) закрывающий тег <code>?&gt;</code> часто опускают,
        чтобы избежать случайного вывода лишних символов.</p>

    <pre><code>&lt;?php
echo "Hello";
// Закрывающий тег можно не писать
</code></pre>
    <p><strong>Результат:</strong> <strong>Hello</strong></p>

    <h2>Константы</h2>
    <p>Константы используются для хранения неизменяемых значений. Объявляются через <code>define()</code>.</p>

    <pre><code>&lt;?php
define("PI", 3.14);
echo PI;
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>3.14</strong></p>

    <h2>Типы ошибок и предупреждений</h2>
    <p>PHP сообщает о проблемах через ошибки и предупреждения. Примеры:</p>
    <ul>
        <li><strong>Parse error</strong> — синтаксическая ошибка (пропущена точка с запятой, скобка и т.п.).</li>
        <li><strong>Warning</strong> — предупреждение, не останавливает выполнение.</li>
        <li><strong>Notice</strong> — уведомление, например при обращении к неинициализированной переменной.</li>
    </ul>

    <h2>Встроенные функции</h2>
    <p>PHP содержит тысячи встроенных функций.
        Например, <code>date()</code> для даты, <code>strlen()</code> для длины строки, <code>var_dump()</code> для вывода структуры переменной.</p>

    <pre><code>&lt;?php
echo strlen("Hello"); // 5
echo "&lt;br&gt;";
var_dump("Тест");
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>5<br>string(8) "Тест"</strong></p>

    <h2>Пример: простая программа</h2>
    <pre><code>&lt;?php
// Мой первый PHP-скрипт
echo "Привет, мир!&lt;br&gt;";
echo "Сегодня: " . date("d.m.Y") . "&lt;br&gt;";
echo "Время: " . date("H:i:s");
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет, мир!<br>Сегодня: 03.11.2025<br>Время: 14:30:45</strong> (дата и время будут текущими)</p>

    <h2>Заключение</h2>
    <p>Вы узнали основы синтаксиса PHP: как писать теги, выводить текст, использовать комментарии и структурировать код.
        Дальше стоит перейти к переменным, типам данных, операторам и массивам.</p>

@endsection
