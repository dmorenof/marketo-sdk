<?php

declare(strict_types=1);

namespace MarketoSDK\GetParams\Rest\Asset\V1;

final class EmailsJson extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'earliestUpdatedAt' => 'earliestUpdatedAt',
            'folder' => 'folder',
            'latestUpdatedAt' => 'latestUpdatedAt',
            'maxReturn' => 'maxReturn',
            'offset' => 'offset',
            'status' => 'status',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'maxReturn' => [
            'format' => 'int32',
        ],
        'offset' => [
            'format' => 'int32',
        ],
    ];

    public ?string $earliestUpdatedAt;
    public ?string $folder;
    public ?string $latestUpdatedAt;
    public ?int $maxReturn {
        set {
            $this->assigning('maxReturn', $value);
            $this->maxReturn = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public ?\MarketoSDK\Enums\Rest\Asset\V1\EmailsJson\Get\Query\QueryStatusEnum $status;
}
