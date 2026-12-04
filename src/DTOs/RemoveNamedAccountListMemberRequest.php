<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs;

final class RemoveNamedAccountListMemberRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'input',
    ];

    /**
     * List of input records
     */
    public \MarketoSDK\Collections\Add\NamedAccountListMember\Request\InputCollection $input;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'input' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->input = new \MarketoSDK\Collections\Add\NamedAccountListMember\Request\InputCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\NamedAccount::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
