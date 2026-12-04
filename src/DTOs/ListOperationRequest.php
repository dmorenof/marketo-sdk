<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs;

final class ListOperationRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'input',
    ];

    /**
     * List of leads for input
     */
    public \MarketoSDK\Collections\Delete\Lead\Request\InputCollection $input;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'input' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->input = new \MarketoSDK\Collections\Delete\Lead\Request\InputCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\Lead\InputData::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
