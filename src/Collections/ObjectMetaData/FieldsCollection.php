<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\ObjectMetaData;

/** @extends \SDKGenerator\Runtime\TypedArray<\MarketoSDK\DTOs\ObjectField> */
final class FieldsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ObjectField::class;
}
