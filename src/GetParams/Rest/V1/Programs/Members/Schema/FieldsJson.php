<?php

declare(strict_types=1);

namespace MarketoSDK\GetParams\Rest\V1\Programs\Members\Schema;

final class FieldsJson extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'batchSize' => 'batchSize',
            'nextPageToken' => 'nextPageToken',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'batchSize' => [
            'format' => 'int32',
        ],
    ];

    public ?int $batchSize {
        set {
            $this->assigning('batchSize', $value);
            $this->batchSize = $value;
        }
    }
    public ?string $nextPageToken;
}
