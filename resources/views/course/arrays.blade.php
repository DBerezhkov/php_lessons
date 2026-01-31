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

    <h1>Массивы в PHP — Полное руководство</h1>

    <p>Массив — это структура данных, которая позволяет хранить несколько значений в одной переменной. В PHP массивы — один из самых мощных и гибких инструментов. Они могут быть числовыми, ассоциативными, многомерными и поддерживают множество встроенных функций.</p>

    <hr>

    <h2>1. Объявление массивов</h2>

    <p>Массив можно создать двумя способами:</p>

    <pre><code>&lt;?php
// Старый способ (PHP &lt; 5.4)
$numbers = array(1, 2, 3, 4, 5);

// Современный способ
$numbers = [1, 2, 3, 4, 5];

// Ассоциативный массив
$user = [
  "name" =&gt; "Иван",
  "age" =&gt; 25,
  "city" =&gt; "Москва"
];
?&gt;
</code></pre>

    <hr>

    <h2>2. Типы массивов</h2>

    <h3>2.1. Индексный массив</h3>
    <p>Индексы создаются автоматически, начиная с 0:</p>

    <pre><code>&lt;?php
$fruits = ["яблоко", "банан", "апельсин"];
echo $fruits[0]; // яблоко
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>яблоко</strong></p>

    <h3>2.2. Ассоциативный массив</h3>
    <p>Каждому элементу присваивается ключ (строка):</p>

    <pre><code>&lt;?php
$user = ["name" =&gt; "Анна", "age" =&gt; 22];
echo $user["name"]; // Анна
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Анна</strong></p>

    <h3>2.3. Многомерный массив</h3>
    <p>Массив, содержащий другие массивы:</p>

    <pre><code>&lt;?php
$users = [
  ["name" =&gt; "Иван", "age" =&gt; 25],
  ["name" =&gt; "Анна", "age" =&gt; 30]
];

echo $users[1]["name"]; // Анна
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Анна</strong></p>

    <hr>

    <h2>3. Добавление элементов</h2>

    <pre><code>&lt;?php
$arr = [1, 2, 3];
$arr[] = 4;          // Добавление в конец
$arr[10] = 99;       // Добавление с указанием индекса
$arr["key"] = "val"; // Добавление по ключу
?&gt;
</code></pre>

    <hr>

    <h2>4. Перебор массивов</h2>

    <h3>4.1. Цикл for</h3>
    <p>Подходит для индексных массивов:</p>

    <pre><code>&lt;?php
$nums = [10, 20, 30];
for ($i = 0; $i &lt; count($nums); $i++) {
  echo $nums[$i] . " ";
}
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>10 20 30 </strong></p>

    <h3>4.2. Цикл foreach</h3>
    <p>Основной способ обхода массива:</p>

    <pre><code>&lt;?php
$colors = ["red" =&gt; "красный", "blue" =&gt; "синий"];

foreach ($colors as $key =&gt; $value) {
  echo "$key = $value&lt;br&gt;";
}
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>red = красный<br>blue = синий</strong></p>

    <p>Можно обходить только значения:</p>

    <pre><code>&lt;?php
foreach ($colors as $color) {
  echo $color;
}
?&gt;
</code></pre>

    <hr>

    <h2>5. Удаление и изменение элементов</h2>

    <pre><code>&lt;?php
$arr = ["a", "b", "c"];
unset($arr[1]); // удалить элемент с индексом 1
$arr[0] = "x";  // изменить элемент
?&gt;
</code></pre>

    <p><code>unset()</code> полностью удаляет элемент, при этом индекс может "пропасть". Чтобы переиндексировать массив:</p>

    <pre><code>$arr = array_values($arr);</code></pre>

    <hr>

    <h2>6. Основные функции для работы с массивами</h2>

    <table border="1" cellpadding="4">
        <tr><th>Функция</th><th>Описание</th><th>Пример</th></tr>
        <tr><td>count()</td><td>Количество элементов</td><td><code>count($arr)</code></td></tr>
        <tr><td>in_array()</td><td>Проверяет наличие значения</td><td><code>in_array("яблоко", $arr)</code></td></tr>
        <tr><td>array_key_exists()</td><td>Проверяет наличие ключа</td><td><code>array_key_exists("name", $user)</code></td></tr>
        <tr><td>array_keys()</td><td>Возвращает все ключи</td><td><code>array_keys($arr)</code></td></tr>
        <tr><td>array_values()</td><td>Возвращает все значения</td><td><code>array_values($arr)</code></td></tr>
        <tr><td>array_merge()</td><td>Объединяет массивы</td><td><code>array_merge($a, $b)</code></td></tr>
        <tr><td>array_diff()</td><td>Разность массивов</td><td><code>array_diff($a, $b)</code></td></tr>
        <tr><td>array_intersect()</td><td>Общие элементы</td><td><code>array_intersect($a, $b)</code></td></tr>
        <tr><td>array_reverse()</td><td>Переворачивает массив</td><td><code>array_reverse($arr)</code></td></tr>
        <tr><td>sort()</td><td>Сортирует по значениям</td><td><code>sort($arr)</code></td></tr>
        <tr><td>asort()</td><td>Сохраняет ключи при сортировке</td><td><code>asort($arr)</code></td></tr>
        <tr><td>ksort()</td><td>Сортирует по ключам</td><td><code>ksort($arr)</code></td></tr>
        <tr><td>shuffle()</td><td>Перемешивает массив</td><td><code>shuffle($arr)</code></td></tr>
    </table>

    <hr>

    <h2>7. Функции для добавления и удаления элементов</h2>

    <table border="1" cellpadding="4">
        <tr><th>Функция</th><th>Действие</th></tr>
        <tr><td>array_push($arr, $val)</td><td>Добавить элемент(ы) в конец</td></tr>
        <tr><td>array_pop($arr)</td><td>Удалить последний элемент</td></tr>
        <tr><td>array_unshift($arr, $val)</td><td>Добавить элемент(ы) в начало</td></tr>
        <tr><td>array_shift($arr)</td><td>Удалить первый элемент</td></tr>
        <tr><td>unset($arr[$key])</td><td>Удалить элемент по ключу</td></tr>
    </table>

    <pre><code>&lt;?php
$stack = [1, 2, 3];
array_push($stack, 4); // [1,2,3,4]
array_pop($stack);     // [1,2,3]
array_unshift($stack, 0); // [0,1,2,3]
array_shift($stack);   // [1,2,3]
?&gt;
</code></pre>

    <hr>

    <h2>8. Объединение и разделение массивов</h2>

    <pre><code>&lt;?php
$names = ["Иван", "Анна", "Петр"];
$str = implode(", ", $names); // превращает массив в строку
echo $str; // Иван, Анна, Петр

$new = explode(", ", $str); // обратно в массив
print_r($new);
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Иван, Анна, ПетрArray ( [0] => Иван [1] => Анна [2] => Петр )</strong></p>

    <hr>

    <h2>9. Фильтрация и преобразование</h2>

    <pre><code>&lt;?php
$nums = [1, 2, 3, 4, 5];

$squared = array_map(fn($n) =&gt; $n ** 2, $nums);
$even = array_filter($nums, fn($n) =&gt; $n % 2 == 0);

print_r($squared); // [1, 4, 9, 16, 25]
print_r($even);    // [2, 4]
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Array ( [0] => 1 [1] => 4 [2] => 9 [3] => 16 [4] => 25 )Array ( [1] => 2 [3] => 4 )</strong></p>

    <hr>

    <h2>10. Ассоциативные операции</h2>

    <pre><code>&lt;?php
$person = [
  "name" =&gt; "Иван",
  "age" =&gt; 25,
  "city" =&gt; "Москва"
];

if (array_key_exists("age", $person)) {
  echo $person["age"];
}

$keys = array_keys($person);
$values = array_values($person);
print_r($keys);
print_r($values);
?&gt;
</code></pre>

    <hr>

    <h2>11. Многомерные массивы</h2>

    <pre><code>&lt;?php
$matrix = [
  [1, 2, 3],
  [4, 5, 6],
  [7, 8, 9]
];

echo $matrix[1][2]; // 6

foreach ($matrix as $row) {
  foreach ($row as $val) {
    echo $val . " ";
  }
  echo "&lt;br&gt;";
}
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>61 2 3 <br>4 5 6 <br>7 8 9 </strong></p>

    <hr>

    <h2>12. Сравнение массивов</h2>

    <table border="1" cellpadding="4">
        <tr><th>Оператор</th><th>Описание</th></tr>
        <tr><td>==</td><td>Равны по ключам и значениям (без учёта порядка)</td></tr>
        <tr><td>===</td><td>Идентичны по ключам, значениям и порядку</td></tr>
        <tr><td>!= / &lt;&gt;</td><td>Не равны</td></tr>
        <tr><td>!==</td><td>Не идентичны</td></tr>
        <tr><td>+</td><td>Объединяет массивы (ключи из левого сохраняются)</td></tr>
    </table>

    <pre><code>&lt;?php
$a = ["x" =&gt; 1, "y" =&gt; 2];
$b = ["y" =&gt; 3, "z" =&gt; 4];
$c = $a + $b;
print_r($c); // ["x" =&gt; 1, "y" =&gt; 2, "z" =&gt; 4]
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Array ( [x] => 1 [y] => 2 [z] => 4 )</strong></p>

    <hr>

    <h2>13. Сортировка массивов</h2>

    <table border="1" cellpadding="4">
        <tr><th>Функция</th><th>Описание</th></tr>
        <tr><td>sort()</td><td>По значениям, сбрасывает ключи</td></tr>
        <tr><td>rsort()</td><td>Обратная сортировка</td></tr>
        <tr><td>asort()</td><td>Сохраняет ключи</td></tr>
        <tr><td>ksort()</td><td>По ключам (по возрастанию)</td></tr>
        <tr><td>krsort()</td><td>По ключам (по убыванию)</td></tr>
        <tr><td>usort()</td><td>Пользовательская функция сортировки</td></tr>
    </table>

    <pre><code>&lt;?php
$numbers = [5, 2, 9, 1];
sort($numbers);
print_r($numbers); // [1,2,5,9]

$users = [
  ["name" =&gt; "Иван", "age" =&gt; 25],
  ["name" =&gt; "Анна", "age" =&gt; 20]
];
usort($users, fn($a, $b) =&gt; $a["age"] &lt;=&gt; $b["age"]);
print_r($users);
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Array ( [0] => 1 [1] => 2 [2] => 5 [3] => 9 )Array ( [0] => Array ( [name] => Анна [age] => 20 ) [1] => Array ( [name] => Иван [age] => 25 ) )</strong></p>

    <hr>

    <h2>14. Полезные современные функции (PHP 7+ и 8+)</h2>

    <ul>
        <li><strong>array_column()</strong> — извлекает столбец из многомерного массива</li>
        <li><strong>array_key_first()</strong>, <strong>array_key_last()</strong> — первый и последний ключ</li>
        <li><strong>array_replace()</strong> — заменяет значения из одного массива другим</li>
        <li><strong>array_chunk()</strong> — делит массив на части</li>
        <li><strong>array_combine()</strong> — объединяет ключи и значения из двух массивов</li>
    </ul>

    <pre><code>&lt;?php
$users = [
  ["id" =&gt; 1, "name" =&gt; "Иван"],
  ["id" =&gt; 2, "name" =&gt; "Анна"]
];

$names = array_column($users, "name");
print_r($names); // ["Иван", "Анна"]

$keys = ["name", "age"];
$values = ["Олег", 30];
print_r(array_combine($keys, $values));
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>Array ( [0] => Иван [1] => Анна )Array ( [name] => Олег [age] => 30 )</strong></p>

    <hr>

    <h2>15. Копирование массивов</h2>

    <pre><code>&lt;?php
$a = [1, 2, 3];
$b = $a;       // копия (поверхностная)
$b[0] = 99;

print_r($a); // [1,2,3]
print_r($b); // [99,2,3]
?&gt;
</code></pre>

    <hr>

    <h2>16. Преобразование массивов в JSON</h2>

    <pre><code>&lt;?php
$data = ["name" =&gt; "Иван", "age" =&gt; 25];
$json = json_encode($data);
echo $json; // {"name":"Иван","age":25}

$decoded = json_decode($json, true);
print_r($decoded);
?&gt;
</code></pre>
    <p><strong>Результат:</strong> <strong>{"name":"Иван","age":25}Array ( [name] => Иван [age] => 25 )</strong></p>

    <hr>

    <h2>17. Полезные практические приёмы</h2>

    <pre><code>&lt;?php
// Проверка на пустой массив
if (empty($arr)) echo "Массив пуст";

// Быстрое создание диапазона чисел
$nums = range(1, 10);

// Уникальные значения
$unique = array_unique([1,1,2,3]);

// Разделить массив пополам
$chunks = array_chunk(range(1,6), 3);

// Объединение ключей и значений
$map = array_combine(['a','b'], [10,20]);

// Преобразование массива в переменные
extract($map);
echo $a; // 10
?&gt;
</code></pre>

    <hr>

    <h2>18. Заключение</h2>

    <p>Массивы — это один из самых фундаментальных инструментов PHP. Они используются повсюду — от простых списков до сложных структур данных. Понимание способов создания, фильтрации, объединения и сортировки массивов позволит писать гибкий, читаемый и эффективный код.</p>

    <p>Следующая логическая тема после массивов — <strong>условные конструкции и циклы</strong>, чтобы научиться управлять логикой программы с использованием массивов и операторов.</p>

@endsection
