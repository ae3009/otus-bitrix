<?php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$logFilePath = $_SERVER['DOCUMENT_ROOT'] . '/local/logs/exceptions.log';

if (file_exists($logFilePath)) {
    file_put_contents($logFilePath, '');
}

LocalRedirect('/homeworks/homework2/');
