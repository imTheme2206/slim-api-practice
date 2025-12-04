<?php

declare(strict_types=1);

namespace App\Test\Traits;

/**
 * Array Test Trait.
 */
trait ArrayTestTrait
{
    /**
     * Read array value with dot notation.
     */
    protected function getArrayValue(array $data, string $path, mixed $default = null): mixed
    {
        $currentValue = $data;
        $keyPaths = (array)explode('.', $path);

        foreach ($keyPaths as $currentKey) {
            if (isset($currentValue->$currentKey)) {
                $currentValue = $currentValue->$currentKey;
                continue;
            }

            if (isset($currentValue[$currentKey])) {
                $currentValue = $currentValue[$currentKey];
                continue;
            }

            return $default;
        }

        return $currentValue === null ? $default : $currentValue;
    }
}
