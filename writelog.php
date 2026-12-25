<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>
<?php
$APPLICATION->SetTitle("Добавление в лог");
?>
    <ul class="list-group">
        <li class="list-group-item">
            <a href="/local/logs/log_custom.log">Файл лога</a>,
            в лог добавленно 'Открыта страница writelog.php'
        </li>
    </ul>
<?
// ТУТ ДОБАВИТЬ СВОЮ ФУНКЦИЮ ДОБАВЛЕНИЯ В ЛОГ

$logFilePath = $_SERVER["DOCUMENT_ROOT"] . "/local/logs/log_custom.log";

// Проверяем папку (на всякий случай)
$logDir = dirname($logFilePath);
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

// Формируем запись: дата + текст из задания
$record = date('Y-m-d H:i:s') . " - Открыта страница writelog.php" . PHP_EOL;

// Пишем в файл
file_put_contents($logFilePath, $record, FILE_APPEND | LOCK_EX);

?>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>