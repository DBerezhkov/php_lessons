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

    <h1>Подготовка к программированию</h1>

    <h2>Установка PHP</h2>

    <h3>Где скачать PHP</h3>
    <p>Скачать PHP можно с официального сайта:
        <a href="https://www.php.net/downloads" target="_blank">https://www.php.net/downloads</a>.
    </p>
    <p>Если вы используете Windows, рекомендуется скачать готовый сборочный пакет —
        <a href="https://windows.php.net/download/" target="_blank">Windows PHP</a>.
        Выбирайте версию "Thread Safe" (например, PHP 8.3 Thread Safe x64) — она подходит для локального запуска через Apache или встроенный сервер.
    </p>

    <h3>Как скачать и распаковать</h3>
    <p>1. Скачайте архив ZIP с сайта PHP.</p>
    <p>2. Распакуйте его в удобную директорию, например <code>C:\php</code>.</p>
    <p>3. Внутри этой папки должен находиться файл <code>php.exe</code> — это основной исполняемый файл интерпретатора.</p>

    <h3>Добавление PHP в системную переменную PATH</h3>
    <p>Чтобы запускать PHP из любой директории через командную строку:</p>
    <ol>
        <li>Найдите папку, куда вы распаковали PHP (например <code>C:\php</code>).</li>
        <li>Скопируйте этот путь.</li>
        <li>Откройте “Параметры системы” → “Дополнительные параметры системы” → “Переменные среды”.</li>
        <li>В разделе “Системные переменные” найдите переменную <code>Path</code> и нажмите “Изменить”.</li>
        <li>Добавьте новую строку с путем к папке PHP (например <code>C:\php</code>).</li>
        <li>Сохраните изменения и перезапустите терминал или командную строку.</li>
    </ol>
    <p>Проверить установку можно командой:</p>
    <pre><code>php -v</code></pre>
    <p>Если всё сделано правильно, вы увидите версию PHP и краткую информацию о сборке.</p>

    <h3>Запуск встроенного сервера PHP</h3>
    <p>PHP имеет встроенный веб-сервер, чтобы протестировать скрипты без установки Apache:</p>
    <pre><code>php -S localhost:8000</code></pre>
    <p>После запуска откройте в браузере <a href="http://localhost:8000">http://localhost:8000</a> и проверьте работу.</p>

    <hr>

    <h2>Установка Visual Studio Code</h2>

    <h3>Где скачать VS Code</h3>
    <p>Скачать VS Code можно с официального сайта:
        <a href="https://code.visualstudio.com/" target="_blank">https://code.visualstudio.com/</a>.
    </p>
    <p>Выберите версию для своей операционной системы (Windows, macOS или Linux) и установите как обычное приложение.</p>

    <h3>Полезные расширения для PHP</h3>
    <ul>
        <li><strong>PHP IntelliSense</strong> — автодополнение и подсказки по коду.</li>
        <li><strong>PHP Intelephense</strong> — более мощный анализатор и навигация по проекту.</li>
        <li><strong>PHP Debug</strong> — отладка через Xdebug.</li>
        <li><strong>Prettier</strong> — форматирование кода.</li>
        <li><strong>Path Intellisense</strong> — автодополнение путей к файлам.</li>
    </ul>

    <h3>Настройка терминала VS Code</h3>
    <p>После добавления PHP в PATH, вы сможете запускать команды прямо из терминала VS Code.
        Откройте “Терминал” → “Создать терминал” и выполните команду:</p>
    <pre><code>php -v</code></pre>
    <p>Если версия отобразилась — всё настроено корректно.</p>

    <hr>

    <h2>Полезные советы</h2>
    <ul>
        <li>Создайте папку для своих проектов, например <code>C:\Projects\php</code>.</li>
        <li>Чтобы проверить работу PHP, создайте файл <code>index.php</code> с содержимым:</li>
    </ul>
    <pre><code>&lt;?php
phpinfo();
?&gt;</code></pre>
    <p><strong>Результат:</strong> <strong>Выводит полную страницу с информацией о версии PHP, установленных модулях, настройках конфигурации, переменных окружения и т.д.</strong></p>
    <p>Запустите сервер командой <code>php -S localhost:8000</code> и откройте страницу в браузере.
        Вы увидите всю информацию о своей конфигурации PHP.</p>

@endsection
