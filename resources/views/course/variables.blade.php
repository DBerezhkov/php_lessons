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

    <h1>Переменные в PHP — подробно</h1>

    <p>В этом разделе — всё, что нужно знать о переменных в PHP: как они создаются, правила именования, области видимости, ссылки, приведение типов, типовые подсказки, суперглобальные переменные и полезные приёмы. Большое количество примеров — копируй и вставляй.</p>

    <h2>1. Что такое переменная</h2>
    <p>Переменная — это именованная ячейка памяти, в которой хранится значение (строка, число, объект, ресурс и т.д.). В PHP переменная создаётся автоматически при присваивании значения.</p>

    <pre><code>&lt;?php
$greeting = "Привет";
$age = 30;
$pi = 3.14;
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Переменные созданы и содержат значения: "Привет", 30 и 3.14</strong></p>

    <h2>2. Синтаксис имени переменной</h2>
    <ul>
        <li>Имя переменной всегда начинается с <code>$</code>, затем буква или знак подчёркивания.</li>
        <li>Допускаются латинские буквы (A–Z, a–z), цифры и знак подчёркивания; цифра не может быть первым символом после <code>$</code>.</li>
        <li>Регистр важен: <code>$var</code> и <code>$Var</code> — разные переменные.</li>
    </ul>

    <pre><code>&lt;?php
$_name = "Alex";
$age1 = 25;
// $1age = 25; // ошибка - имя не может начинаться с цифры
?&gt;
</code></pre>

    <h2>3. Инициализация и тип значения</h2>
    <p>Переменную не нужно объявлять явно — достаточно присвоить значение. Если обратиться к неинициализированной переменной, PHP выдаст <em>Notice</em>.</p>

    <pre><code>&lt;?php
// Инициализация
$count = 0;
$name = null; // явно пустая переменная

// Обращение к неинициализированной:
echo $unknown; // Notice: Undefined variable
?&gt;
</code></pre>

    <h2>4. Типы и динамическая типизация</h2>
    <p>PHP — динамически типизированный язык: тип переменной определяется по присваиваемому значению и может изменяться во время выполнения.</p>

    <pre><code>&lt;?php
$var = 1;       // int
$var = 1.5;     // float
$var = "text";  // string
$var = true;    // bool
?&gt;
</code></pre>

    <p>По умолчанию PHP автоматически приводит типы (type juggling) в выражениях — это удобно, но бывает неожиданно. Чтобы явно поменять тип, используют приведение (casting).</p>

    <pre><code>&lt;?php
$val = "123";
$intVal = (int)$val;   // 123 (integer)
$strVal = (string)$intVal;
$floatVal = (float)$val;
?&gt;
</code></pre>

    <h2>5. Проверка состояния переменных</h2>
    <ul>
        <li><code>isset($var)</code> — проверяет, установлена ли переменная и не равна ли <code>null</code>. Возвращает <code>true</code> или <code>false</code>.</li>
        <li><code>empty($var)</code> — проверяет «пустоту»: <code>""</code>, <code>0</code>, <code>"0"</code>, <code>null</code>, <code>array()</code> и <code>false</code> считаются пустыми.</li>
        <li><code>is_null($var)</code> — проверяет, равно ли значение <code>null</code>.</li>
        <li><code>var_dump($var)</code> и <code>print_r($var)</code> — полезны для отладки.</li>
    </ul>

    <pre><code>&lt;?php
$a = "";
var_dump(isset($a));   // true
var_dump(empty($a));   // true

$b = null;
var_dump(isset($b));   // false
var_dump(is_null($b)); // true
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>bool(true) bool(true) bool(false) bool(true)</strong></p>

    <h2>6. Область видимости переменных (scope)</h2>
    <p>Переменные в PHP имеют области видимости: глобальная, локальная (функции), статическая и суперглобальная.</p>

    <h3>Локальные (внутри функции)</h3>
    <pre><code>&lt;?php
$global = "outside";

function test() {
    $local = "inside";
    echo $local;      // OK
    // echo $global;  // Notice: Undefined variable: global
}

test();
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>inside</strong></p>

    <h3>Глобальные переменные</h3>
    <p>Чтобы получить доступ к глобальной переменной внутри функции, можно использовать ключевое слово <code>global</code> или суперглобальный массив <code>$GLOBALS</code>.</p>

    <pre><code>&lt;?php
$counter = 5;

function inc() {
    global $counter;
    $counter++;
}

inc();
echo $counter; // 6

// Альтернатива:
function inc2() {
    $GLOBALS['counter']++;
}
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>6</strong></p>

    <h3>Статические переменные</h3>
    <p>Переменные, объявленные как <code>static</code> внутри функции, сохраняют своё значение между вызовами функции.</p>

    <pre><code>&lt;?php
function counter() {
    static $c = 0;
    $c++;
    echo $c;
}

counter(); // 1
counter(); // 2
counter(); // 3
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>123</strong> (выведет 1, затем 2, затем 3)</p>

    <h3>Суперглобальные переменные</h3>
    <p>Существуют предопределённые суперглобальные переменные, доступные в любом месте скрипта (и внутри функций) без <code>global</code>:</p>
    <ul>
        <li><code>$_GET</code>, <code>$_POST</code>, <code>$_REQUEST</code> — данные из запроса</li>
        <li><code>$_SERVER</code> — информация сервера и окружения</li>
        <li><code>$_SESSION</code> — сессии</li>
        <li><code>$_COOKIE</code> — куки</li>
        <li><code>$GLOBALS</code> — содержит все глобальные переменные по имени</li>
    </ul>

    <pre><code>&lt;?php
// Пример доступа
echo $_SERVER['REQUEST_METHOD'];
?&gt;
</code></pre>

    <h2>7. Передача по ссылке и присваивание по ссылке</h2>
    <p>Оператор <code>&amp;</code> используется для создания ссылки на переменную. В результате две переменные ссылаться на одно и то же значение.</p>

    <pre><code>&lt;?php
$a = 10;
$b = &$a; // $b — ссылка на $a
$b = 20;
echo $a; // 20

// Передача по ссылке в функцию
function addOne(&amp;$x) {
    $x++;
}

$n = 1;
addOne($n);
echo $n; // 2
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>202</strong> (выведет 20, затем 2)</p>

    <p>Будьте осторожны: ссылки могут усложнить код и привести к неожиданным побочным эффектам.</p>

    <h2>8. Переменные-переменные (variable variables)</h2>
    <p>В PHP можно динамически формировать имена переменных — это «переменные-переменные» (не рекомендуется к активному использованию в продакшене, но бывает полезно).</p>

    <pre><code>&lt;?php
$name = "foo";
$$name = "bar"; // создаёт переменную $foo со значением "bar"

echo $foo; // "bar"

// То же через ассоциативный доступ:
$varName = "test";
${$varName} = 123;
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>bar</strong></p>

    <h2>9. Интерполяция переменных в строках</h2>
    <p>В двойных кавычках <code>"..."</code> переменные интерполируются (вставляются в строку). В одинарных кавычках <code>'...'</code> — нет.</p>

    <pre><code>&lt;?php
$name = "Анна";
echo "Привет, $name!";     // Привет, Анна!
echo 'Привет, $name!';     // Привет, $name!

// Для сложных выражений используйте фигурные скобки:
echo "Привет, {$name}!";
echo "Сумма: {$a + $b}"; // интерполяция не выполнит выражение, поэтому часто нужно конкатенировать
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет, Анна!Привет, $name!Привет, Анна!</strong></p>

    <p>Для многострочных строк удобно использовать <code>heredoc</code> и <code>nowdoc</code>:</p>

    <pre><code>&lt;?php
$val = "мир";

$heredoc = &lt;&lt;&lt;EOD
Привет, $val!
Это heredoc — переменные интерполируются.
EOD;

$nowdoc = &lt;&lt;&lt;'EOD'
Привет, $val!
Это nowdoc — переменные НЕ интерполируются.
EOD;
?&gt;
</code></pre>

    <h2>10. Приведение типов и строгие типы</h2>
    <p>По умолчанию PHP использует нестрогую типизацию. Начиная с PHP 7, есть возможность включить строгую типизацию для файлов:</p>

    <pre><code>&lt;?php
declare(strict_types=1);

function sum(int $a, int $b): int {
    return $a + $b;
}

echo sum(2, 3);   // 5
// echo sum("2", 3); // TypeError в strict mode; без strict mode PHP попытается привести "2" к 2
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>5</strong></p>

    <p>Поддерживаются:</p>
    <ul>
        <li>Типы аргументов функций и возвращаемые типы.</li>
        <li>Nullable-типы: <code>?int $x</code> — аргумент может быть <code>int</code> или <code>null</code>.</li>
        <li>Union-типы (PHP 8.0): <code>int|float</code>.</li>
        <li>Тип <code>mixed</code> (PHP 8.0+).</li>
        <li>Типы свойств класса (typed properties, PHP 7.4+): <code>public int $id;</code></li>
    </ul>

    <h2>11. Удаление переменной</h2>
    <p>Функция <code>unset()</code> удаляет переменную (освобождает имя). После <code>unset</code> переменная перестанет быть определённой.</p>

    <pre><code>&lt;?php
$a = 5;
unset($a);
var_dump(isset($a)); // false
?&gt;
</code></pre>

    <h2>12. Константы vs переменные</h2>
    <p>Константы создаются функцией <code>define()</code> или ключевым словом <code>const</code> и не меняются во время выполнения. Константы не используют <code>$</code> в имени.</p>

    <pre><code>&lt;?php
define('APP_NAME', 'MyApp');
const VERSION = '1.0';

echo APP_NAME; // MyApp
echo VERSION;  // 1.0
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>MyApp1.0</strong></p>

    <h2>13. Переменные в контексте ООП</h2>
    <p>В классах переменные называются свойствами (properties) и имеют модификаторы доступа: <code>public</code>, <code>protected</code>, <code>private</code>. С PHP 7.4 поддерживаются типизированные свойства.</p>

    <pre><code>&lt;?php
class User {
    public string $name;
    private int $id;

    public function __construct(string $name, int $id) {
        $this->name = $name;
        $this->id = $id;
    }
}
?&gt;
</code></pre>

    <h2>14. Полезные приёмы и рекомендации</h2>
    <ul>
        <li>Всегда инициализируйте переменные явно — это уменьшит количество <code>Notice</code>-ов и улучшит читаемость.</li>
        <li>Используйте осмысленные имена переменных (и предпочитайте <code>camelCase</code> или <code>snake_case</code>, в зависимости от стиля проекта).</li>
        <li>Избегайте глобальных переменных — они усложняют тестирование и поддержку. Предпочитайте передачу зависимостей через аргументы или DI-контейнеры.</li>
        <li>Старайтесь включать <code>declare(strict_types=1);</code> в новых проектах и использовать типы в сигнатурах функций/методах.</li>
        <li>Не злоупотребляйте «переменными-переменными» и ссылками — они делают код менее предсказуемым.</li>
        <li>Для отладки активно используйте <code>var_dump</code>, <code>print_r</code>, инструменты Xdebug и логирование.</li>
    </ul>

    <h2>15. Частые ошибки начинающих</h2>
    <ol>
        <li>Забыть знак <code>$</code> при обращении к имени переменной (например, <code>echo name;</code> вместо <code>echo $name;</code>).</li>
        <li>Использовать переменную до инициализации — приводит к <code>Notice</code>.</li>
        <li>Ожидать строгой типизации там, где она не включена — лучше явно приводить типы.</li>
        <li>Манипулировать глобальными переменными вместо передачи значений в функции.</li>
    </ol>

    <h2>16. Большая сводка примеров</h2>
    <pre><code>&lt;?php
// Инициализация и проверка
$name = "Иван";
$age = 28;

if (isset($name)) {
    echo "Имя: $name";
}

// Интерполяция
echo "Возраст: {$age} лет";

// Приведение типов
$val = "15";
$sum = (int)$val + 5; // 20

// Ссылка
$a = 1;
$b = &$a;
$b = 2;
echo $a; // 2

// Глобальная vs локальная
$g = "global";
function f() {
    global $g;
    echo $g;
}

// static
function counter() {
    static $c = 0;
    $c++;
    return $c;
}

// Типы (PHP 7+)
declare(strict_types=1);
function add(int $x, int $y): int {
    return $x + $y;
}
?&gt;
</code></pre>

    <h2>17. Краткий чек-лист при работе с переменными</h2>
    <ul>
        <li>Инициализируй перед использованием.</li>
        <li>Дай осмысленное имя.</li>
        <li>Проверяй через <code>isset</code>/<code>empty</code> там, где необходимо.</li>
        <li>Предпочитай типизированные сигнатуры функций/методов.</li>
        <li>Не используй глобалы без крайней необходимости.</li>
    </ul>

    <h2>Заключение</h2>
    <p>Переменные — базовый, но критически важный инструмент в PHP. Поняв области видимости, типы, ссылки и правила именования, вы сможете писать более чистый и предсказуемый код. В следующем разделе можно подробно разобрать массивы, операторы и условные конструкции — они естественным образом дополнят знания о переменных.</p>

@endsection
