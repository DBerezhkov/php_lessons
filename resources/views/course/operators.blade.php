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

    <h1>Операторы в PHP — полный обзор</h1>

    <p>Операторы — это специальные символы или слова, которые выполняют операции над значениями и переменными. Они являются основой для всех вычислений и логики в PHP. Ниже — подробное руководство по всем видам операторов с примерами и пояснениями.</p>

    <h2>1. Виды операторов</h2>
    <p>PHP поддерживает несколько основных групп операторов:</p>
    <ul>
        <li>Арифметические</li>
        <li>Операторы присваивания</li>
        <li>Операторы сравнения</li>
        <li>Инкремент и декремент</li>
        <li>Логические</li>
        <li>Строковые</li>
        <li>Операторы массивов</li>
        <li>Тернарный и null-объединяющий</li>
        <li>Операторы типа (instanceof, type casting)</li>
        <li>Комбинированные и приоритеты</li>
    </ul>

    <hr>

    <h2>2. Арифметические операторы</h2>
    <p>Используются для выполнения математических операций над числами.</p>

    <table border="1" cellpadding="4">
        <tr><th>Оператор</th><th>Описание</th><th>Пример</th></tr>
        <tr><td>+</td><td>Сложение</td><td><code>$a + $b</code></td></tr>
        <tr><td>-</td><td>Вычитание</td><td><code>$a - $b</code></td></tr>
        <tr><td>*</td><td>Умножение</td><td><code>$a * $b</code></td></tr>
        <tr><td>/</td><td>Деление</td><td><code>$a / $b</code></td></tr>
        <tr><td>%</td><td>Остаток от деления</td><td><code>$a % $b</code></td></tr>
        <tr><td>**</td><td>Возведение в степень</td><td><code>$a ** $b</code></td></tr>
    </table>

    <pre><code>&lt;?php
$a = 10;
$b = 3;

echo $a + $b; // 13
echo $a - $b; // 7
echo $a * $b; // 30
echo $a / $b; // 3.3333
echo $a % $b; // 1
echo $a ** $b; // 1000
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>13 7 30 3.3333333333333 1 1000</strong></p>

    <hr>

    <h2>3. Операторы присваивания</h2>
    <p>Присваивают значение переменной. Основной оператор — <code>=</code>, а также существуют комбинированные формы.</p>

    <table border="1" cellpadding="4">
        <tr><th>Оператор</th><th>Описание</th><th>Эквивалент</th></tr>
        <tr><td>=</td><td>Присваивание</td><td><code>$x = 10;</code></td></tr>
        <tr><td>+=</td><td>Сложение с присваиванием</td><td><code>$x = $x + 5;</code></td></tr>
        <tr><td>-=</td><td>Вычитание с присваиванием</td><td><code>$x = $x - 3;</code></td></tr>
        <tr><td>*=</td><td>Умножение с присваиванием</td><td><code>$x = $x * 2;</code></td></tr>
        <tr><td>/=</td><td>Деление с присваиванием</td><td><code>$x = $x / 2;</code></td></tr>
        <tr><td>%=</td><td>Остаток с присваиванием</td><td><code>$x = $x % 2;</code></td></tr>
        <tr><td>.=</td><td>Конкатенация строк</td><td><code>$str .= "текст";</code></td></tr>
    </table>

    <pre><code>&lt;?php
$x = 5;
$x += 10; // 15
$x *= 2;  // 30
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Переменная $x теперь равна 30</strong></p>

    <hr>

    <h2>4. Операторы сравнения</h2>
    <p>Используются для сравнения значений. Возвращают логическое значение: <code>true</code> или <code>false</code>.</p>

    <table border="1" cellpadding="4">
        <tr><th>Оператор</th><th>Описание</th><th>Пример</th><th>Результат</th></tr>
        <tr><td>==</td><td>Равенство (по значению)</td><td><code>5 == "5"</code></td><td>true</td></tr>
        <tr><td>===</td><td>Идентичность (по значению и типу)</td><td><code>5 === "5"</code></td><td>false</td></tr>
        <tr><td>!=</td><td>Неравенство</td><td><code>5 != 6</code></td><td>true</td></tr>
        <tr><td>&lt;&gt;</td><td>Неравенство (альтернатива !=)</td><td><code>5 &lt;&gt; 6</code></td><td>true</td></tr>
        <tr><td>!==</td><td>Не идентичны</td><td><code>5 !== "5"</code></td><td>true</td></tr>
        <tr><td>&gt;</td><td>Больше</td><td><code>5 &gt; 3</code></td><td>true</td></tr>
        <tr><td>&lt;</td><td>Меньше</td><td><code>3 &lt; 5</code></td><td>true</td></tr>
        <tr><td>&gt;=</td><td>Больше или равно</td><td><code>5 &gt;= 5</code></td><td>true</td></tr>
        <tr><td>&lt;=</td><td>Меньше или равно</td><td><code>4 &lt;= 5</code></td><td>true</td></tr>
        <tr><td>&lt;=&gt;</td><td>«Космический корабль» — сравнение (PHP 7+)</td><td><code>$a &lt;=&gt; $b</code></td><td>-1 / 0 / 1</td></tr>
    </table>

    <pre><code>&lt;?php
echo 1 &lt;=&gt; 2; // -1
echo 2 &lt;=&gt; 2; // 0
echo 3 &lt;=&gt; 2; // 1
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>-1 0 1</strong></p>

    <hr>

    <h2>5. Инкремент и декремент</h2>
    <p>Позволяют увеличивать или уменьшать значение переменной на единицу.</p>

    <table border="1" cellpadding="4">
        <tr><th>Оператор</th><th>Описание</th><th>Пример</th></tr>
        <tr><td>++$x</td><td>Преинкремент — увеличивает, затем возвращает</td><td><code>$x = 5; echo ++$x; // 6</code></td></tr>
        <tr><td>$x++</td><td>Постинкремент — возвращает, затем увеличивает</td><td><code>$x = 5; echo $x++; // 5, потом 6</code></td></tr>
        <tr><td>--$x</td><td>Предекремент</td><td><code>--$x;</code></td></tr>
        <tr><td>$x--</td><td>Постдекремент</td><td><code>$x--;</code></td></tr>
    </table>

    <hr>

    <h2>6. Логические операторы</h2>
    <p>Используются для объединения условий (часто в <code>if</code> и <code>while</code>).</p>

    <table border="1" cellpadding="4">
        <tr><th>Оператор</th><th>Описание</th><th>Пример</th></tr>
        <tr><td>and / &amp;&amp;</td><td>И (оба условия истинны)</td><td><code>$a &gt; 0 &amp;&amp; $b &gt; 0</code></td></tr>
        <tr><td>or / ||</td><td>ИЛИ (хотя бы одно истинно)</td><td><code>$a &gt; 0 || $b &gt; 0</code></td></tr>
        <tr><td>xor</td><td>Исключающее ИЛИ (одно, но не оба)</td><td><code>$a xor $b</code></td></tr>
        <tr><td>!</td><td>НЕ (инверсия)</td><td><code>!$a</code></td></tr>
    </table>

    <pre><code>&lt;?php
$a = true;
$b = false;
if ($a && !$b) {
    echo "Истина!";
}
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Истина!</strong></p>

    <hr>

    <h2>7. Строковые операторы</h2>
    <p>В PHP строки можно соединять с помощью оператора <code>.</code> и <code>.=</code>.</p>

    <pre><code>&lt;?php
$a = "Привет";
$b = "мир";
echo $a . " " . $b; // Привет мир

$a .= "!";
echo $a; // Привет!
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет мирПривет!</strong></p>

    <hr>

    <h2>8. Операторы работы с массивами</h2>

    <table border="1" cellpadding="4">
        <tr><th>Оператор</th><th>Описание</th></tr>
        <tr><td>+</td><td>Объединяет массивы (ключи сохраняются, одинаковые — не перезаписываются)</td></tr>
        <tr><td>==</td><td>Сравнивает массивы по значениям и ключам (без учёта порядка)</td></tr>
        <tr><td>===</td><td>Сравнивает массивы по значениям, ключам и порядку</td></tr>
        <tr><td>!= / &lt;&gt;</td><td>Не равны</td></tr>
        <tr><td>!==</td><td>Не идентичны</td></tr>
    </table>

    <pre><code>&lt;?php
$a = ["x" =&gt; 1, "y" =&gt; 2];
$b = ["y" =&gt; 2, "x" =&gt; 1];
var_dump($a == $b);  // true
var_dump($a === $b); // false
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>bool(true) bool(false)</strong></p>

    <hr>

    <h2>9. Тернарный оператор</h2>
    <p>Короткая форма условного выражения <code>if-else</code>.</p>

    <pre><code>&lt;?php
$age = 20;
$status = ($age &gt;= 18) ? "взрослый" : "несовершеннолетний";
echo $status; // взрослый
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>взрослый</strong></p>

    <h3>Укороченная форма (PHP 5.3+)</h3>
    <pre><code>&lt;?php
$user = null;
$name = $user ?: "Гость"; // если $user пуст, вернёт "Гость"
echo $name;
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Гость</strong></p>

    <h2>10. Null-объединяющий оператор (??)</h2>
    <p>Позволяет удобно задавать значение по умолчанию, если переменная <code>null</code> или не определена.</p>

    <pre><code>&lt;?php
$username = $_GET['user'] ?? 'Guest';
echo $username;
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Guest</strong> (если параметр user не передан в URL)</p>

    <hr>

    <h2>11. Оператор @ (подавление ошибок)</h2>
    <p>Скрывает сообщения об ошибках, если они возникают при выполнении выражения.</p>

    <pre><code>&lt;?php
@$file = file("nonexistent.txt"); // Ошибка не будет показана
?&gt;
</code></pre>

    <p><strong>Не рекомендуется</strong> использовать, так как он может скрывать важные ошибки.</p>

    <hr>

    <h2>12. Оператор типа (instanceof)</h2>
    <p>Проверяет, является ли объект экземпляром указанного класса или его потомка.</p>

    <pre><code>&lt;?php
class Animal {}
class Dog extends Animal {}

$dog = new Dog();

var_dump($dog instanceof Dog);     // true
var_dump($dog instanceof Animal);  // true
var_dump($dog instanceof stdClass); // false
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>bool(true) bool(true) bool(false)</strong></p>

    <hr>

    <h2>13. Приоритет операторов</h2>
    <p>Когда несколько операторов встречаются в одном выражении, они выполняются в порядке приоритета. Скобки <code>()</code> изменяют этот порядок.</p>

    <pre><code>&lt;?php
$result = 2 + 3 * 4;  // 14, потому что * выполняется раньше +
$result = (2 + 3) * 4; // 20
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Переменная $result в первом случае равна 14, во втором — 20</strong></p>

    <p>Приоритет (от высокого к низкому):</p>
    <ol>
        <li>++ -- (инкремент/декремент)</li>
        <li>** (степень)</li>
        <li>* / %</li>
        <li>+ - .</li>
        <li>&lt; &gt; &lt;= &gt;= &lt;=&gt;</li>
        <li>== != === !==</li>
        <li>&amp;&amp;</li>
        <li>||</li>
        <li>??</li>
        <li>? : (тернарный)</li>
        <li>= += -= .= ...</li>
        <li>and / or / xor</li>
    </ol>

    <hr>

    <h2>14. Примеры смешанных выражений</h2>

    <pre><code>&lt;?php
$a = 5;
$b = 10;
$c = 0;

$result = ($a &lt; $b && $b &lt; 20) ? "OK" : "FAIL";
echo $result; // OK

$c = ($a + $b) / 3;
echo $c;

$name = $_POST['name'] ?? "Аноним";
echo "Привет, $name!";
?&gt;
</code></pre>

    <hr>

    <h2>15. Практические советы</h2>
    <ul>
        <li>Используй строгие сравнения <code>===</code> и <code>!==</code> вместо обычных, чтобы избежать неявного преобразования типов.</li>
        <li>Добавляй скобки, если сомневаешься в порядке выполнения.</li>
        <li>Не злоупотребляй логическими словами <code>and</code>, <code>or</code> — лучше использовать <code>&amp;&amp;</code> и <code>||</code>.</li>
        <li>Не скрывай ошибки с помощью <code>@</code> — лучше обрабатывай их корректно.</li>
        <li>Проверяй переменные на <code>null</code> с помощью оператора <code>??</code> — это безопасно и лаконично.</li>
    </ul>

    <hr>

    <h2>16. Заключение</h2>
    <p>Операторы — фундамент PHP-логики. Они определяют, как взаимодействуют значения, как выполняются условия, и как формируются вычисления. Понимание приоритетов, различий между <code>==</code> и <code>===</code>, а также умение комбинировать арифметику и логику — ключ к уверенной разработке на PHP.</p>

    <p>Следующий раздел можно посвятить <strong>условным конструкциям</strong> (<code>if</code>, <code>switch</code>, <code>match</code>) и <strong>циклами</strong> (<code>for</code>, <code>while</code>, <code>foreach</code>), чтобы закрепить применение операторов в реальном коде.</p>

@endsection
