<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Glue\AuthRestApi\Api\Storefront\Reader;

use Symfony\Component\HttpFoundation\Request;

interface AnonymousCustomerReferenceReaderInterface
{
    public function findAnonymousCustomerReference(Request $request): ?string;
}
