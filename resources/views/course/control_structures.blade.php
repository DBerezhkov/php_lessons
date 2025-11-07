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

    <h1>Управляющие структуры</h1>

    <p>Управляющие структуры в PHP — это конструкции, которые позволяют управлять потоком выполнения программы. Они позволяют выполнять определенные участки кода в зависимости от условий или повторять действия несколько раз.</p>

    <hr>

    <h2>1. Условные операторы</h2>

    <h3>if / else / elseif</h3>
    <p>Самая базовая конструкция, которая выполняет блок кода, если условие истинно.</p>

    <pre><code>
$x = 10;

if ($x > 0) {
    echo "Число положительное";
} elseif ($x == 0) {
    echo "Число равно нулю";
} else {
    echo "Число отрицательное";
}
</code></pre>

    <p>Условия можно объединять при помощи логических операторов (<code>&amp;&amp;</code>, <code>||</code>, <code>!</code>):</p>

    <pre><code>
if ($x > 0 && $x &lt; 100) {
    echo "Число между 1 и 99";
}
</code></pre>

    <hr>

    <h3>Тернарный оператор</h3>
    <p>Короткая запись условия, аналог <code>if...else</code>:</p>

    <pre><code>
$age = 20;
$message = ($age &gt;= 18) ? "Доступ разрешён" : "Доступ запрещён";
echo $message;
</code></pre>
    <p><strong>Результат:</strong> <strong>Доступ разрешён</strong></p>

    <hr>

    <h3>Оператор switch</h3>
    <p>Используется, когда нужно сравнить одно значение с несколькими вариантами.</p>

    <pre><code>
$day = "понедельник";

switch ($day) {
    case "понедельник":
        echo "Начало недели";
        break;
    case "пятница":
        echo "Почти выходные!";
        break;
    default:
        echo "Обычный день";
}
</code></pre>

    <p><b>Важно:</b> Не забывайте оператор <code>break</code> — без него выполнение продолжится к следующему <code>case</code>.</p>

    <hr>

    <h2>2. Циклы</h2>

    <h3>Цикл while</h3>
    <p>Выполняет блок кода, пока условие истинно.</p>

    <pre><code>
$i = 1;
while ($i &lt;= 5) {
    echo $i . "&lt;br&gt;";
    $i++;
}
</code></pre>
    <p><strong>Результат:</strong> <strong>1<br>2<br>3<br>4<br>5</strong></p>

    <hr>

    <h3>Цикл do...while</h3>
    <p>Отличается тем, что сначала выполняет тело цикла, а потом проверяет условие (выполнится хотя бы один раз).</p>

    <pre><code>
$i = 1;
do {
    echo $i . "&lt;br&gt;";
    $i++;
} while ($i &lt;= 5);
</code></pre>

    <hr>

    <h3>Цикл for</h3>
    <p>Используется, когда заранее известно количество итераций.</p>

    <pre><code>
for ($i = 0; $i &lt; 5; $i++) {
    echo "Итерация №$i &lt;br&gt;";
}
</code></pre>
    <p><strong>Результат:</strong> <strong>Итерация №0 <br>Итерация №1 <br>Итерация №2 <br>Итерация №3 <br>Итерация №4 </strong></p>

    <hr>

    <h3>Цикл foreach</h3>
    <p>Предназначен для перебора элементов массива.</p>

    <pre><code>
$fruits = ["яблоко", "банан", "апельсин"];

foreach ($fruits as $fruit) {
    echo $fruit . "&lt;br&gt;";
}
</code></pre>
    <p><strong>Результат:</strong> <strong>яблоко<br>банан<br>апельсин</strong></p>

    <p>Можно получить ключи массива:</p>

    <pre><code>
$ages = ["Иван" =&gt; 25, "Мария" =&gt; 22, "Олег" =&gt; 30];

foreach ($ages as $name =&gt; $age) {
    echo "$name: $age лет &lt;br&gt;";
}
</code></pre>
    <p><strong>Результат:</strong> <strong>Иван: 25 лет <br>Мария: 22 лет <br>Олег: 30 лет </strong></p>

    <hr>

    <h2>3. Управление выполнением цикла</h2>

    <h3>break</h3>
    <p>Прерывает выполнение цикла.</p>

    <pre><code>
for ($i = 0; $i &lt; 10; $i++) {
    if ($i == 5) break;
    echo $i . " ";
}
</code></pre>
    <p><strong>Результат:</strong> <strong>0 1 2 3 4 </strong></p>

    <hr>

    <h3>continue</h3>
    <p>Пропускает текущую итерацию и переходит к следующей.</p>

    <pre><code>
for ($i = 0; $i &lt; 10; $i++) {
    if ($i % 2 == 0) continue;
    echo $i . " ";
}
</code></pre>
    <p><strong>Результат:</strong> <strong>1 3 5 7 9 </strong> (выводятся только нечётные числа)</p>

    <hr>

    <h3>exit / die</h3>
    <p>Прекращает выполнение всего скрипта.</p>

    <pre><code>
if (!file_exists("data.txt")) {
    die("Файл не найден!");
}
</code></pre>

    <hr>

    <h2>4. Альтернативный синтаксис для HTML</h2>
    <p>При вставке PHP в HTML можно использовать альтернативный синтаксис:</p>

    <pre><code>
&lt;?php if ($loggedIn): ?&gt;
    &lt;p&gt;Добро пожаловать, пользователь!&lt;/p&gt;
&lt;?php else: ?&gt;
    &lt;p&gt;Пожалуйста, войдите в систему.&lt;/p&gt;
&lt;?php endif; ?&gt;
</code></pre>

    <hr>

    <h2>5. Вложенные управляющие структуры</h2>
    <p>Внутри циклов можно использовать условия и наоборот:</p>

    <pre><code>
for ($i = 1; $i &lt;= 3; $i++) {
    if ($i % 2 == 0) {
        echo "$i - чётное число&lt;br&gt;";
    } else {
        echo "$i - нечётное число&lt;br&gt;";
    }
}
</code></pre>
    <p><strong>Результат:</strong> <strong>1 - нечётное число<br>2 - чётное число<br>3 - нечётное число</strong></p>

    <hr>

    <h2>6. Полезные советы</h2>
    <ul>
        <li>Старайтесь не создавать слишком вложенные конструкции — это ухудшает читаемость.</li>
        <li>Для проверки сложных условий используйте скобки, чтобы избежать ошибок приоритетов операторов.</li>
        <li>В циклах следите, чтобы условие завершения обязательно выполнялось — иначе получится бесконечный цикл.</li>
    </ul>

@endsection
