<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\ResponseOf\Lists;

/** @extends \SDKGenerator\Runtime\TypedArray<\MarketoSDK\DTOs\ListDTO> */
final class ResultCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ListDTO::class;
}
