<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Delete\CustomObjectTypeFields;

final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'input',
    ];

    /**
     * List of fields to delete from the custom object type
     */
    public \MarketoSDK\Collections\Delete\CustomObjectTypeFields\Request\InputCollection $input;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'input' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->input = new \MarketoSDK\Collections\Delete\CustomObjectTypeFields\Request\InputCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\Delete\CustomObjectTypeField::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
