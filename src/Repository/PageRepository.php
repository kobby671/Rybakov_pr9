<?php
declare(strict_types=1);

namespace App\Repository;

use App\Model\StorePage;

final class PageRepository
{
    public function __construct(private readonly string $file) {}

    public function getHomePage(): StorePage
    {
        if (!is_file($this->file)) {
            throw new \RuntimeException('Файл pages.json не найден.');
        }
        $json = file_get_contents($this->file);
        $data = $json === false ? null : json_decode($json, true);
        if (!is_array($data) || !isset($data['store_name'], $data['tagline']) || !is_array($data['benefits'] ?? null)) {
            throw new \UnexpectedValueException('Файл pages.json содержит некорректные данные.');
        }
        return new StorePage(
            (string)$data['store_name'],
            (string)$data['tagline'],
            array_values(array_map('strval', $data['benefits']))
        );
    }
}
