<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs;

final class RelatedObject extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field',
        'name',
    ];

    /**
     * Name of link field (within link object)
     */
    public string $field;
    /**
     * Name of the link object
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
