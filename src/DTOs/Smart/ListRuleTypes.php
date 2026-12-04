<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Smart;

final class ListRuleTypes extends \SDKGenerator\Runtime\DTO
{
    /**
     * Filter rule types
     */
    public \MarketoSDK\Collections\Smart\ListRuleTypes\FiltersCollection $filters;
    /**
     * Predictive filter rule types. Present when predictive attributes are available
     */
    public \MarketoSDK\DTOs\Smart\ListRuleTypes\PredictiveFiltersDTO $predictiveFilters;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'filters' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->filters = new \MarketoSDK\Collections\Smart\ListRuleTypes\FiltersCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\Smart\ListRuleType::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
