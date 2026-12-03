<?php
declare(strict_types=1);

namespace App\Repository;

use RuntimeException;

final class JsonFileReader
{
    public function read(string $file): array
    {
        if (!is_file($file) || !is_readable($file)) {
            throw new RuntimeException('Файл данных не найден или недоступен: ' . $file);
        }
        $contents = file_get_contents($file);
        if ($contents === false) {
            throw new RuntimeException('Не удалось прочитать файл данных: ' . $file);
        }
        $rows = json_decode($contents, true);
        if (!is_array($rows) || json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Некорректный JSON в файле: ' . $file);
        }
        return $rows;
    }
}
