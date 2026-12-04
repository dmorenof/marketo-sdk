<?php

declare(strict_types=1);

namespace MarketoSDK\GetParams\Rest\Asset\V1\Program\ByProgramId;

final class SmartListJson extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'includeRules' => 'includeRules',
        ],
        'header' => [],
    ];

    public ?bool $includeRules;
}
