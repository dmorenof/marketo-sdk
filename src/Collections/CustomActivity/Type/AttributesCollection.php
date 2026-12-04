<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\CustomActivity\Type;

/** @extends \SDKGenerator\Runtime\TypedArray<\MarketoSDK\DTOs\CustomActivity\TypeAttribute> */
final class AttributesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\CustomActivity\TypeAttribute::class;
}
