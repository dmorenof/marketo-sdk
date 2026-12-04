<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Export\ActivityFilter;

/** @extends \SDKGenerator\Runtime\TypedArray<int> */
final class TypeIdsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'integer';
    protected const array ITEM_VALIDATION = [
        'format' => 'int32',
    ];
}
