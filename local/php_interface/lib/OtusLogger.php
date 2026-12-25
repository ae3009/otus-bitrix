<?php

namespace Otus;

use Bitrix\Main\Diag\ExceptionHandlerFormatter;
use Bitrix\Main\Diag\FileExceptionHandlerLog;

/**
 * Системный логгер исключений с префиксом OTUS.
 */
final class OtusLogger extends FileExceptionHandlerLog
{
    private const PREFIX = '[OTUS] ';

    /**
     * Форматирует исключение и записывает каждую строку лога с префиксом OTUS.
     *
     * @param \Throwable $exception Исключение или ошибка.
     * @param int $logType Тип записи журнала исключений.
     * @return void
     */
    public function write($exception, $logType): void
    {
        $exceptionText = ExceptionHandlerFormatter::format($exception);

        $message = '{date} - Host: {host} - {type} - ' . $exceptionText . "\n";
        $message = rtrim($message, "\r\n");
        $message = self::PREFIX
            . str_replace("\n", "\n" . self::PREFIX, $message)
            . "\n";

        $this->logger->log(
            static::logTypeToLevel($logType),
            $message,
            ['type' => static::logTypeToString($logType)]
        );
    }
}