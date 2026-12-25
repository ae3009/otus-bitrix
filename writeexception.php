<?php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->SetTitle('Ошибка для проверки системного логгера');
?>
<ul class="list-group">
    <li class="list-group-item">
        <a href="/local/logs/exceptions.log">
            Файл лога исключений
        </a>
    </li>
</ul>
<?php
throw new \RuntimeException('Учебное исключение для проверки системного логгера OTUS');

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
