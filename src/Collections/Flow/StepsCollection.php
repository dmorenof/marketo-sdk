<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Flow;

/** @extends \SDKGenerator\Runtime\TypedArray<\MarketoSDK\DTOs\FlowStep> */
final class StepsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\FlowStep::class;
}
