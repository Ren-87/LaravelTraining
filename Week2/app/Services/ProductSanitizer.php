<?php

namespace App\Services;

class ProductSanitizer
{
    /**
     * Validate and sanitize an external product record.
     *
     * @return array|null
     */
    public function sanitize(array $item): ?array
    {
        if (
            ! isset($item['id']) ||
            ! isset($item['title']) ||
            ! isset($item['description']) ||
            ! isset($item['price']) ||
            ! is_numeric($item['price'])
        ) {
            return null;
        }

        return [
            'id' => $item['id'],
            'name' => trim($item['title']),
            'description' => trim($item['description']),
            'price' => (float) $item['price'],
        ];
    }
}