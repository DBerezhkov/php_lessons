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

    <h1>Основы объектно-ориентированного программирования (ООП) в PHP</h1>

    <p>ООП (Объектно-ориентированное программирование) — это подход к написанию кода, основанный на использовании <b>классов</b> и <b>объектов</b>. Он помогает структурировать код, делать его более читаемым, гибким и масштабируемым.</p>

    <hr>

    <h2>1. Что такое класс и объект</h2>

    <p><b>Класс</b> — это шаблон, описывающий свойства и методы.
        <b>Объект</b> — это конкретный экземпляр класса.</p>
    <p><strong>Простое объяснение классов и объектов:</strong> Представьте класс как чертёж или форму для печенья, а объект — как само печенье, вырезанное по этой форме. Класс определяет структуру: какие данные (свойства) и какие действия (методы) будут у объектов этого типа. Объект — это конкретная реализация класса, имеющая свои уникальные значения свойств. Например, класс "Car" описывает, что у машины есть марка и цвет, а объект <code>$myCar</code> — это конкретная машина марки "Toyota" серого цвета.</p>
    <p><strong>Зачем нужны классы и объекты:</strong> ООП помогает организовать код логически, группируя связанные данные и функции вместе. Это делает код более понятным, переиспользуемым и легким в поддержке. Вместо того чтобы работать с отдельными переменными и функциями, вы работаете с объектами, которые представляют реальные сущности (пользователь, товар, заказ и т.д.).</p>

    <pre><code>
class Car {
    public $brand;
    public $color;

    public function start() {
        echo "Машина завелась!";
    }
}

// Создаём объект (экземпляр класса)
$myCar = new Car();
$myCar-&gt;brand = "Toyota";
$myCar-&gt;color = "Серый";
$myCar-&gt;start();
</code></pre>
    <p><strong>Пошаговое объяснение:</strong></p>
    <ul>
        <li><code>class Car {</code> — объявление класса с именем "Car". Класс — это шаблон, который описывает структуру будущих объектов. Имя класса принято писать с большой буквы.</li>
        <li><code>public $brand;</code> — это свойство (property) класса. <code>public</code> означает, что это свойство доступно извне класса. <code>$brand</code> будет хранить марку машины. Пока свойство не имеет значения — оно пустое.</li>
        <li><code>public $color;</code> — ещё одно свойство для хранения цвета машины.</li>
        <li><code>public function start() {</code> — это метод (method) класса. Методы — это функции, которые принадлежат классу и могут работать с его свойствами. <code>public</code> означает, что метод можно вызвать извне класса.</li>
        <li><code>echo "Машина завелась!";</code> — код, который выполнится при вызове метода <code>start()</code>.</li>
        <li><code>$myCar = new Car();</code> — создание объекта (экземпляра класса). Ключевое слово <code>new</code> создаёт новый объект на основе класса <code>Car</code>. Теперь <code>$myCar</code> — это конкретная машина со своими свойствами.</li>
        <li><code>$myCar-&gt;brand = "Toyota";</code> — присваивание значения свойству объекта. Оператор <code>-&gt;</code> (стрелка) используется для доступа к свойствам и методам объекта. Здесь мы говорим: "свойству brand объекта $myCar присвой значение 'Toyota'".</li>
        <li><code>$myCar-&gt;start();</code> — вызов метода объекта. Мы говорим объекту <code>$myCar</code> выполнить метод <code>start()</code>.</li>
    </ul>
    <p><strong>Важное замечание:</strong> Один класс можно использовать для создания множества объектов. Например, можно создать <code>$car1 = new Car();</code>, <code>$car2 = new Car();</code> и т.д. Каждый объект будет независимым и иметь свои собственные значения свойств.</p>
    <p><strong>Результат:</strong> <strong>Машина завелась!</strong> — при вызове метода <code>start()</code> выполняется код внутри него, и на экран выводится это сообщение.</p>

    <hr>

    <h2>2. Модификаторы доступа</h2>

    <p>Они определяют, где можно обращаться к свойствам и методам класса:</p>

    <ul>
        <li><b>public</b> — доступен отовсюду (по умолчанию);</li>
        <li><b>protected</b> — доступен внутри класса и его потомков;</li>
        <li><b>private</b> — доступен только внутри самого класса.</li>
    </ul>

    <pre><code>
class User {
    public $name = "Гость";
    private $password = "1234";

    public function showName() {
        echo $this-&gt;name;
    }

    private function showPassword() {
        echo $this-&gt;password;
    }
}

$user = new User();
$user-&gt;showName(); // ОК
// $user-&gt;showPassword(); // Ошибка: private метод
</code></pre>

    <hr>

    <h2>3. Конструктор и деструктор</h2>

    <p>Конструктор вызывается автоматически при создании объекта, а деструктор — при его уничтожении (например, в конце скрипта).</p>

    <pre><code>
class Person {
    public $name;

    public function __construct($name) {
        $this-&gt;name = $name;
        echo "Создан объект с именем $name&lt;br&gt;";
    }

    public function __destruct() {
        echo "Объект {$this-&gt;name} уничтожен&lt;br&gt;";
    }
}

$p = new Person("Иван");
</code></pre>
    <p><strong>Результат:</strong> <strong>Создан объект с именем Иван<br>Объект Иван уничтожен</strong> (деструктор вызывается в конце скрипта)</p>

    <hr>

    <h2>4. Ключевое слово <code>$this</code></h2>

    <p>Внутри класса <code>$this</code> указывает на текущий объект.</p>

    <pre><code>
class Animal {
    public $name;

    public function setName($name) {
        $this-&gt;name = $name;
    }

    public function speak() {
        echo "{$this-&gt;name} говорит: Мяу!";
    }
}

$cat = new Animal();
$cat-&gt;setName("Барсик");
$cat-&gt;speak();
</code></pre>
    <p><strong>Результат:</strong> <strong>Барсик говорит: Мяу!</strong></p>

    <hr>

    <h2>5. Наследование</h2>

    <p>Один класс может наследовать свойства и методы другого с помощью ключевого слова <code>extends</code>.</p>

    <pre><code>
class Vehicle {
    public function move() {
        echo "Транспорт движется&lt;br&gt;";
    }
}

class Car extends Vehicle {
    public function honk() {
        echo "Сигнал: Бип!&lt;br&gt;";
    }
}

$car = new Car();
$car-&gt;move(); // из родительского класса
$car-&gt;honk(); // из дочернего
</code></pre>
    <p><strong>Результат:</strong> <strong>Транспорт движется<br>Сигнал: Бип!</strong></p>

    <hr>

    <h2>6. Переопределение методов (overriding)</h2>

    <p>Дочерний класс может переопределить метод родителя.</p>

    <pre><code>
class Animal {
    public function speak() {
        echo "Животное издаёт звук&lt;br&gt;";
    }
}

class Dog extends Animal {
    public function speak() {
        echo "Собака лает: Гав-гав!&lt;br&gt;";
    }
}

$dog = new Dog();
$dog-&gt;speak(); // Собака лает: Гав-гав!
</code></pre>
    <p><strong>Результат:</strong> <strong>Собака лает: Гав-гав!</strong></p>

    <hr>

    <h2>7. Вызов родительского метода</h2>

    <p>Для обращения к методу родителя используется <code>parent::</code>.</p>

    <pre><code>
class ParentClass {
    public function hello() {
        echo "Привет из родительского класса&lt;br&gt;";
    }
}

class ChildClass extends ParentClass {
    public function hello() {
        parent::hello();
        echo "А теперь привет из дочернего!&lt;br&gt;";
    }
}

$obj = new ChildClass();
$obj-&gt;hello();
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет из родительского класса<br>А теперь привет из дочернего!</strong></p>

    <hr>

    <h2>8. Статические свойства и методы</h2>

    <p>Статические элементы принадлежат классу, а не объекту, и вызываются через <code>ClassName::</code>.</p>

    <pre><code>
class MathHelper {
    public static $pi = 3.14159;

    public static function square($x) {
        return $x * $x;
    }
}

echo MathHelper::$pi; // 3.14159
echo MathHelper::square(5); // 25
</code></pre>
    <p><strong>Результат:</strong> <strong>3.1415925</strong></p>

    <hr>

    <h2>9. Абстрактные классы и методы</h2>

    <p>Абстрактные классы задают общий интерфейс, но не могут быть созданы напрямую.
        Методы, объявленные как <code>abstract</code>, обязаны быть реализованы в потомках.</p>

    <pre><code>
abstract class Shape {
    abstract public function area();
}

class Circle extends Shape {
    public $r;

    public function __construct($r) {
        $this-&gt;r = $r;
    }

    public function area() {
        return 3.14 * $this-&gt;r * $this-&gt;r;
    }
}

$circle = new Circle(5);
echo $circle-&gt;area(); // 78.5
</code></pre>
    <p><strong>Результат:</strong> <strong>78.5</strong></p>

    <hr>

    <h2>10. Интерфейсы</h2>

    <p><b>Интерфейс</b> — это контракт, который определяет набор методов, которые класс обязан реализовать.</p>

    <pre><code>
interface Logger {
    public function log($message);
}

class FileLogger implements Logger {
    public function log($message) {
        echo "Запись в лог: $message";
    }
}

$logger = new FileLogger();
$logger-&gt;log("Ошибка #404");
</code></pre>
    <p><strong>Результат:</strong> <strong>Запись в лог: Ошибка #404</strong></p>

    <hr>

    <h2>11. Трейты (traits)</h2>

    <p>Трейты позволяют "внедрять" набор методов в разные классы, не прибегая к множественному наследованию.</p>

    <pre><code>
trait HelloTrait {
    public function sayHello() {
        echo "Привет!&lt;br&gt;";
    }
}

trait ByeTrait {
    public function sayBye() {
        echo "Пока!&lt;br&gt;";
    }
}

class User {
    use HelloTrait, ByeTrait;
}

$user = new User();
$user-&gt;sayHello();
$user-&gt;sayBye();
</code></pre>
    <p><strong>Результат:</strong> <strong>Привет!<br>Пока!</strong></p>

    <hr>

    <h2>12. Инкапсуляция, наследование и полиморфизм</h2>

    <ul>
        <li><b>Инкапсуляция</b> — сокрытие деталей реализации (через <code>private</code> / <code>protected</code>).</li>
        <li><b>Наследование</b> — использование функционала родительского класса в дочернем.</li>
        <li><b>Полиморфизм</b> — возможность использовать разные классы с одинаковыми методами единообразно.</li>
    </ul>

    <pre><code>
interface Animal {
    public function speak();
}

class Cat implements Animal {
    public function speak() {
        echo "Мяу!&lt;br&gt;";
    }
}

class Dog implements Animal {
    public function speak() {
        echo "Гав!&lt;br&gt;";
    }
}

$animals = [new Cat(), new Dog()];

foreach ($animals as $a) {
    $a-&gt;speak(); // Мяу! Гав!
}
</code></pre>
    <p><strong>Результат:</strong> <strong>Мяу!<br>Гав!</strong></p>

    <hr>

    <h2>13. Магические методы</h2>

    <p>Это специальные методы, начинающиеся с <code>__</code>, которые вызываются автоматически в определённых ситуациях:</p>

    <ul>
        <li><code>__construct()</code> — конструктор</li>
        <li><code>__destruct()</code> — деструктор</li>
        <li><code>__get($name)</code> — при обращении к несуществующему свойству</li>
        <li><code>__set($name, $value)</code> — при установке несуществующего свойства</li>
        <li><code>__toString()</code> — при попытке вывести объект как строку</li>
    </ul>

    <pre><code>
class Magic {
    private $data = [];

    public function __set($name, $value) {
        $this-&gt;data[$name] = $value;
    }

    public function __get($name) {
        return $this-&gt;data[$name] ?? "Нет такого свойства";
    }

    public function __toString() {
        return "Это объект класса Magic";
    }
}

$obj = new Magic();
$obj-&gt;name = "PHP";
echo $obj-&gt;name; // PHP
echo $obj; // Это объект класса Magic
</code></pre>
    <p><strong>Результат:</strong> <strong>PHPЭто объект класса Magic</strong></p>

    <hr>

    <h2>14. Пример: мини-система пользователей</h2>

    <pre><code>
class User {
    private $name;
    private $email;

    public function __construct($name, $email) {
        $this-&gt;name = $name;
        $this-&gt;email = $email;
    }

    public function getInfo() {
        return "Имя: {$this-&gt;name}, Email: {$this-&gt;email}";
    }
}

class Admin extends User {
    public function deleteUser(User $user) {
        echo "Пользователь {$user-&gt;getInfo()} удалён&lt;br&gt;";
    }
}

$user1 = new User("Иван", "ivan@mail.com");
$admin = new Admin("Админ", "admin@mail.com");

echo $user1-&gt;getInfo() . "&lt;br&gt;";
$admin-&gt;deleteUser($user1);
</code></pre>
    <p><strong>Результат:</strong> <strong>Имя: Иван, Email: ivan@mail.com<br>Пользователь Имя: Иван, Email: ivan@mail.com удалён</strong></p>

    <hr>

    <h2>15. Советы по ООП</h2>
    <ul>
        <li>Каждый класс должен выполнять одну чёткую задачу.</li>
        <li>Используйте <code>private</code> и <code>protected</code> для сокрытия деталей реализации.</li>
        <li>Не дублируйте код — применяйте наследование и трейты.</li>
        <li>Используйте интерфейсы для определения общего поведения.</li>
        <li>Давайте классам и методам понятные имена.</li>
    </ul>

@endsection
