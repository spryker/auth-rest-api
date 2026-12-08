<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\AuthRestApi\Business\Validator;

use Spryker\Shared\AuthRestApi\AuthRestApiConfig;
use Spryker\Zed\AuthRestApi\Business\Reader\IdentityProviderReaderInterface;

class IdentityProviderValidator implements IdentityProviderValidatorInterface
{
    public function __construct(protected IdentityProviderReaderInterface $identityProviderReader)
    {
    }

    public function findErrorCode(string $identityProvider, string $redirectUri): ?string
    {
        $identityProviderTransfer = $this->identityProviderReader->findIdentityProvider($identityProvider);

        if ($identityProviderTransfer === null) {
            return AuthRestApiConfig::ERROR_CODE_IDENTITY_PROVIDER_NOT_FOUND;
        }

        if (!in_array($redirectUri, $identityProviderTransfer->getRedirectUris(), true)) {
            return AuthRestApiConfig::ERROR_CODE_REDIRECT_URI_NOT_APPROVED;
        }

        return null;
    }
}
