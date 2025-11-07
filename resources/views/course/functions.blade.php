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

    <h1>Функции в PHP</h1>

    <p>Функции — это блоки кода, которые можно вызывать многократно. Они помогают структурировать программу, избегать дублирования и делают код более читаемым и поддерживаемым.</p>

    <hr>

    <h2>1. Что такое функция</h2>

    <p>Функция — это именованный набор инструкций, который выполняет определённую задачу. Её можно вызвать в любом месте кода (после объявления или даже до, если не анонимная).</p>

    <pre><code>
function sayHello() {
    echo "Привет, мир!";
}

sayHello(); // Вызов функции
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет, мир!</strong></p>

    <hr>

    <h2>2. Аргументы функции</h2>

    <p>Функции могут принимать параметры (аргументы), которые передаются при вызове.</p>

    <pre><code>
function greet($name) {
    echo "Привет, $name!";
}

greet("Иван"); // Привет, Иван!
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет, Иван!</strong></p>

    <p>Можно указать несколько аргументов:</p>

    <pre><code>
function sum($a, $b) {
    echo $a + $b;
}

sum(3, 7); // 10
</code></pre>
    <p><strong>Результат:</strong> <strong>10</strong></p>

    <hr>

    <h3>Аргументы по умолчанию</h3>

    <p>Если параметр не передан, можно задать ему значение по умолчанию.</p>

    <pre><code>
function greet($name = "гость") {
    echo "Здравствуйте, $name!";
}

greet(); // Здравствуйте, гость!
greet("Мария"); // Здравствуйте, Мария!
</code></pre>
    <p><strong>Результат:</strong> <strong>Здравствуйте, гость!Здравствуйте, Мария!</strong></p>

    <hr>

    <h3>Передача по ссылке</h3>

    <p>По умолчанию PHP передаёт значения по копии. Но можно изменить переменную вне функции, если передать её по ссылке (через &).</p>

    <pre><code>
function addOne(&amp;$num) {
    $num++;
}

$x = 5;
addOne($x);
echo $x; // 6
</code></pre>
    <p><strong>Результат:</strong> <strong>6</strong></p>

    <hr>

    <h2>3. Возврат значений</h2>

    <p>Для возврата результата используется ключевое слово <code>return</code>.</p>

    <pre><code>
function multiply($a, $b) {
    return $a * $b;
}

$result = multiply(3, 4);
echo $result; // 12
</code></pre>
    <p><strong>Результат:</strong> <strong>12</strong></p>

    <p>После <code>return</code> выполнение функции прекращается.</p>

    <hr>

    <h3>Возврат нескольких значений</h3>

    <p>Можно вернуть массив, если нужно вернуть несколько значений:</p>

    <pre><code>
function getUser() {
    return ["name" =&gt; "Иван", "age" =&gt; 25];
}

$user = getUser();
echo $user["name"]; // Иван
</code></pre>
    <p><strong>Результат:</strong> <strong>Иван</strong></p>

    <hr>

    <h2>4. Типизация аргументов и возвращаемого значения</h2>

    <p>Начиная с PHP 7, можно указывать типы данных параметров и возвращаемого значения.</p>

    <pre><code>
function sum(int $a, int $b): int {
    return $a + $b;
}

echo sum(2, 3); // 5
</code></pre>
    <p><strong>Результат:</strong> <strong>5</strong></p>

    <p>Если передан аргумент другого типа, PHP может вызвать ошибку (в зависимости от режима strict).</p>

    <hr>

    <h2>5. Анонимные функции (замыкания)</h2>

    <p>Функции можно создавать без имени — это анонимные функции. Их часто используют как аргументы других функций.</p>

    <pre><code>
$say = function($name) {
    return "Привет, $name!";
};

echo $say("Мир");
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет, Мир!</strong></p>

    <p>Можно использовать внешние переменные внутри замыкания через <code>use</code>:</p>

    <pre><code>
$message = "Привет";

$greet = function($name) use ($message) {
    echo "$message, $name!";
};

$greet("Иван");
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет, Иван!</strong></p>

    <hr>

    <h2>6. Рекурсивные функции</h2>

    <p>Функция может вызывать саму себя — это называется рекурсией. Пример — вычисление факториала:</p>

    <pre><code>
function factorial($n) {
    if ($n &lt;= 1) return 1;
    return $n * factorial($n - 1);
}

echo factorial(5); // 120
</code></pre>
    <p><strong>Результат:</strong> <strong>120</strong></p>

    <hr>

    <h2>7. Встроенные функции PHP</h2>

    <p>PHP имеет тысячи встроенных функций. Некоторые из них:</p>

    <ul>
        <li><code>strlen($str)</code> — длина строки</li>
        <li><code>strtolower($str)</code> / <code>strtoupper($str)</code> — в нижний/верхний регистр</li>
        <li><code>count($arr)</code> — количество элементов массива</li>
        <li><code>isset($var)</code> — проверяет, установлена ли переменная</li>
        <li><code>empty($var)</code> — проверяет, пуста ли переменная</li>
        <li><code>include</code>, <code>require</code> — подключают внешние файлы</li>
    </ul>

    <hr>

    <h2>8. Глобальные и локальные переменные</h2>

    <p>Переменные внутри функции — локальные, они не видны снаружи. Для доступа к глобальной переменной нужно использовать <code>global</code> или суперглобальный массив <code>$GLOBALS</code>.</p>

    <pre><code>
$x = 10;

function test() {
    global $x;
    echo $x; // 10
}

test();
</code></pre>
    <p><strong>Результат:</strong> <strong>10</strong></p>

    <p>Или:</p>

    <pre><code>
$x = 10;

function test() {
    echo $GLOBALS['x']; // 10
}
</code></pre>

    <hr>

    <h2>9. Возвращаемые типы (строгая типизация)</h2>

    <p>Можно включить строгую типизацию в начале файла:</p>

    <pre><code>
&lt;?php
declare(strict_types=1);

function sum(int $a, int $b): int {
    return $a + $b;
}
</code></pre>

    <p>Теперь если передать строку, PHP выдаст ошибку.</p>

    <hr>

    <h2>10. Полезные советы</h2>

    <ul>
        <li>Давайте функциям понятные имена: <code>calculateTotal()</code>, <code>getUserData()</code> и т.д.</li>
        <li>Функция должна выполнять одну конкретную задачу.</li>
        <li>Не используйте слишком много глобальных переменных — они делают код трудным для понимания.</li>
        <li>Возвращайте значения через <code>return</code>, а не просто выводите через <code>echo</code> — это гибче.</li>
    </ul>

@endsection
