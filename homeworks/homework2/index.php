<?

use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("ДЗ #2: Отладка и логирование");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');

?>
    <h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

<h4 class="mb-3">Пояснительная записка</h4>
<div class="mb-4">

    <p>
        <strong>Общее описание.</strong>
        В рамках домашнего задания по теме «Отладка и логирование» реализованы:
        запись текущих даты и времени в файл при HTTP-запросе, очистка этого файла,
        собственный системный логгер исключений и проверка его работы.
    </p>

    <p>
        <strong>Часть 1. Собственный системный логгер.</strong>
        Класс <code>OtusLogger</code> расположен в
        <code>/local/php_interface/lib/OtusLogger.php</code>. Он находится в
        пространстве имён <code>Otus</code> и наследуется от
        <code>Bitrix\Main\Diag\FileExceptionHandlerLog</code>. Наследование позволяет
        использовать штатный файловый логгер ядра и переопределить только способ
        формирования сообщения.
    </p>

    <p>
        В классе переопределён публичный метод <code>write($exception, $logType)</code>.
        Он принимает объект исключения и числовой тип записи. Метод
        <code>ExceptionHandlerFormatter::format()</code> преобразует исключение в текст:
        сообщение, файл, строку и стек вызовов. Затем в начало каждой строки добавляется
        префикс <code>[OTUS]</code>. После этого сообщение передаётся встроенному
        файловому логгеру через <code>$this-&gt;logger-&gt;log()</code>. Уровень важности
        определяется методом <code>logTypeToLevel()</code>, а название типа записи —
        методом <code>logTypeToString()</code>. Для метода <code>write()</code> составлен
        PHPDoc с описанием параметров.
    </p>

    <p>
        Пространство имён <code>Otus</code> задаёт полное имя класса
        <code>\Otus\OtusLogger</code>. Поскольку в <code>composer.json</code> отдельного
        правила автозагрузки для этого пространства имён нет, класс подключается
        явно через параметр <code>required_file</code> в настройках логгера.
    </p>

    <p>
        <strong>Часть 1. Запись даты и времени.</strong>
        Публичный скрипт <code>/writelog.php</code> расположен в корне сайта
        <code>/home/bitrix/www/</code>. При обращении к нему по HTTP скрипт получает
        текущие дату и время функцией <code>date('Y-m-d H:i:s')</code>, проверяет
        существование каталога <code>/local/logs/</code> и при необходимости создаёт его.
        Затем строка с датой, временем и сообщением «Открыта страница writelog.php»
        дописывается в <code>/local/logs/log_custom.log</code> функцией
        <code>file_put_contents()</code> с флагами <code>FILE_APPEND</code> и
        <code>LOCK_EX</code>. При повторном обращении старые записи сохраняются,
        новая добавляется в конец файла.
    </p>

    <p>
        <strong>Часть 1. Очистка лога.</strong>
        Скрипт <code>/clearlog.php</code> также расположен в корне сайта. Он проверяет
        существование файла <code>log_custom.log</code> и очищает его, записывая пустую
        строку. После очистки выполняется <code>LocalRedirect('/homeworks/homework2/')</code>,
        поэтому пользователь возвращается на страницу домашнего задания.
    </p>

    <p>
        <strong>Подключение логгера.</strong>
        Настройка добавлена в файл <code>/bitrix/.settings_extra.php</code> в секцию
        <code>exception_handling</code>. В секции <code>log</code> указаны:
        <code>class_name</code> — класс <code>\Otus\OtusLogger</code>;
        <code>required_file</code> — путь <code>php_interface/lib/OtusLogger.php</code>
        относительно каталога <code>/local/</code>; <code>settings.file</code> — файл
        <code>local/logs/exceptions.log</code>; <code>settings.log_size</code> —
        максимальный размер лога <code>1000000</code> байт. Основной файл
        <code>.settings.php</code> не редактировался. Параметр <code>debug</code> равен
        <code>true</code> только потому, что портал учебный; на рабочем сайте его
        необходимо выключать, чтобы посетители не видели внутренние сведения об ошибках.
    </p>

    <p>
        <strong>Часть 2 — Exception.</strong>
        Публичный скрипт <code>/writeexception.php</code> подключает стандартную шапку
        сайта и намеренно создаёт исключение
        <code>throw new \RuntimeException('Учебное исключение для проверки системного логгера OTUS')</code>.
        Исключение не перехватывается через <code>try/catch</code>: его получает
        глобальный обработчик ошибок Битрикса и передаёт в <code>OtusLogger::write()</code>.
        Логгер форматирует исключение, добавляет <code>[OTUS]</code> в начало каждой
        строки и записывает результат в <code>/local/logs/exceptions.log</code>.
    </p>

    <p>
        Скрипт <code>/clearexception.php</code> расположен в корне сайта. Он очищает файл
        <code>/local/logs/exceptions.log</code> и выполняет
        <code>LocalRedirect('/homeworks/homework2/')</code>, возвращая пользователя
        на страницу домашнего задания.
    </p>

    <p>
        <strong>Проверка работы.</strong>
        При открытии <code>/writelog.php</code> в лог <code>log_custom.log</code>
        добавляется дата и время, при повторном открытии предыдущие строки сохраняются.
        После открытия <code>/writeexception.php</code> в файле
        <code>/local/logs/exceptions.log</code> появляются строки с датой, временем,
        типом <code>UNCAUGHT_EXCEPTION</code>, классом <code>RuntimeException</code>,
        текстом исключения, путём к файлу и строкой, где оно было создано. Каждая строка
        начинается с <code>[OTUS]</code>. В журнале также могут присутствовать
        предупреждения ядра <code>E_WARNING</code>, связанные с совместимостью ядра
        с PHP 8; они не относятся к пользовательскому логгеру и не мешают записи
        исключения.
    </p>

</div>
    <br>
    <br>
    <hr>

         <div class="card shadow-sm mt-4">
        <div class="card-header bg-success text-white">
            Файлы проекта: Часть 1 - Logger
        </div>
        <ul class="list-group list-group-flush">

            <!-- 1. Файл лога из части 1 -->
            <li class="list-group-item">
                <a href="/local/logs/log_custom.log"
                   class="d-flex justify-content-between align-items-center">
                    <span>local/logs/log_custom.log</span>
                    <span class="badge bg-success">
                        Файл лога из п1 ДЗ
                    </span>
                </a>
            </li>

            <!-- 2. Запуск скрипта writelog.php -->
            <li class="list-group-item">
                <a href="/writelog.php"
                   class="d-flex justify-content-between align-items-center">
                    <span>writelog.php</span>
                    <span class="badge bg-secondary">
                        Добавление в лог из п1 ДЗ
                    </span>
                </a>
            </li>

            <!-- 3. Запуск скрипта clearlog.php -->
            <li class="list-group-item">
                <a href="/clearlog.php"
                   class="d-flex justify-content-between align-items-center">
                    <span>clearlog.php</span>
                    <span class="badge bg-warning">
                        Очистить лог из п1 ДЗ
                    </span>
                </a>
            </li>

            <!-- 4. Просмотр класса логгера -->
            <li class="list-group-item">
                <a href="/bitrix/admin/fileman_file_view.php?path=/local/php_interface/lib/OtusLogger.php"
                   class="d-flex justify-content-between align-items-center">
                    <span>OtusLogger.php</span>
                    <span class="badge bg-primary">
                        класс логгера в админке
                    </span>
                </a>
            </li>

        </ul>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-success text-white">
            Файлы проекта: Часть 2 - Exception
        </div>
        <ul class="list-group list-group-flush">

            <!-- 1. Файл лога исключений -->
            <li class="list-group-item">
                <a href="/local/logs/exceptions.log"
                   class="d-flex justify-content-between align-items-center">
                    <span>local/logs/exceptions.log</span>
                    <span class="badge bg-primary">
                        Файл лога из п2 ДЗ
                    </span>
                </a>
            </li>

            <!-- 2. Запуск скрипта writeexception.php -->
            <li class="list-group-item">
                <a href="/writeexception.php"
                   class="d-flex justify-content-between align-items-center">
                    <span>writeexception.php</span>
                    <span class="badge bg-success">
                        Создать исключение и записать в лог
                    </span>
                </a>
            </li>

            <!-- 3. Запуск скрипта clearexception.php -->
            <li class="list-group-item">
                <a href="/clearexception.php"
                   class="d-flex justify-content-between align-items-center">
                    <span>clearexception.php</span>
                    <span class="badge bg-secondary">
                        Очистить лог из п2 ДЗ
                    </span>
                </a>
            </li>

            <!-- 4. Просмотр класса системного логгера -->
            <li class="list-group-item">
                <a href="/bitrix/admin/fileman_file_view.php?path=/local/php_interface/lib/OtusLogger.php"
                   class="d-flex justify-content-between align-items-center">
                    <span>OtusLogger.php</span>
                    <span class="badge bg-warning">
                        класс системного логгера в админке
                    </span>
                </a>
            </li>

        </ul>
    </div>


<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>