<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Glue\AuthRestApi\Api\Storefront\Reader;

use Spryker\Glue\AuthRestApi\AuthRestApiConfig;
use Symfony\Component\HttpFoundation\Request;

class AnonymousCustomerReferenceReader implements AnonymousCustomerReferenceReaderInterface
{
    /**
     * @uses \Spryker\Shared\PersistentCart\PersistentCartConfig::PERSISTENT_CART_ANONYMOUS_PREFIX
     */
    protected const string ANONYMOUS_CUSTOMER_REFERENCE_PREFIX = 'anonymous:';

    public function findAnonymousCustomerReference(Request $request): ?string
    {
        $anonymousCustomerUniqueId = $request->headers->get(AuthRestApiConfig::HEADER_ANONYMOUS_CUSTOMER_UNIQUE_ID);

        if ($anonymousCustomerUniqueId === null) {
            return null;
        }

        return static::ANONYMOUS_CUSTOMER_REFERENCE_PREFIX . $anonymousCustomerUniqueId;
    }
}
