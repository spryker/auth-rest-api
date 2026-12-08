<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\AuthRestApi\Zed;

use Generated\Shared\Transfer\IdentityProviderAccessTokenRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderCollectionTransfer;
use Generated\Shared\Transfer\IdentityProviderCriteriaTransfer;
use Generated\Shared\Transfer\OauthRequestTransfer;
use Generated\Shared\Transfer\OauthResponseTransfer;

interface AuthRestApiZedStubInterface
{
    public function createAccessToken(OauthRequestTransfer $oauthRequestTransfer): OauthResponseTransfer;

    public function getIdentityProviderCollection(
        IdentityProviderCriteriaTransfer $identityProviderCriteriaTransfer
    ): IdentityProviderCollectionTransfer;

    public function createIdentityProviderAuthorizationRequest(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer;

    public function createIdentityProviderAccessToken(
        IdentityProviderAccessTokenRequestTransfer $identityProviderAccessTokenRequestTransfer
    ): IdentityProviderAccessTokenResponseTransfer;
}
