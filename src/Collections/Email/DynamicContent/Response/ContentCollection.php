<?php

declare(strict_types=1);

namespace MarketoSDK\Collections\Email\DynamicContent\Response;

/** @extends \SDKGenerator\Runtime\TypedArray<\MarketoSDK\DTOs\Email\DynamicContentItem> */
final class ContentCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\Email\DynamicContentItem::class;
}
