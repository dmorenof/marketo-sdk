<?php

declare(strict_types=1);

namespace MarketoSDK\GetParams\Rest\Asset\V1\Snippet\ById;

final class DynamicContentJson extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'status' => 'status',
        ],
        'header' => [],
    ];

    public ?\MarketoSDK\Enums\Rest\Asset\V1\Snippet\ById\DynamicContentJson\Get\Query\QueryStatusEnum $status;
}
