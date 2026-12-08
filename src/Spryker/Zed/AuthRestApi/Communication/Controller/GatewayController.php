<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\AuthRestApi\Communication\Controller;

use Generated\Shared\Transfer\IdentityProviderAccessTokenRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderCollectionTransfer;
use Generated\Shared\Transfer\IdentityProviderCriteriaTransfer;
use Generated\Shared\Transfer\OauthRequestTransfer;
use Generated\Shared\Transfer\OauthResponseTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractGatewayController;

/**
 * @method \Spryker\Zed\AuthRestApi\Business\AuthRestApiFacadeInterface getFacade()
 */
class GatewayController extends AbstractGatewayController
{
    public function createAccessTokenAction(OauthRequestTransfer $oauthRequestTransfer): OauthResponseTransfer
    {
        return $this->getFacade()->createAccessToken($oauthRequestTransfer);
    }

    public function getIdentityProviderCollectionAction(
        IdentityProviderCriteriaTransfer $identityProviderCriteriaTransfer
    ): IdentityProviderCollectionTransfer {
        return $this->getFacade()->getIdentityProviderCollection($identityProviderCriteriaTransfer);
    }

    public function createIdentityProviderAuthorizationRequestAction(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer {
        return $this->getFacade()->createIdentityProviderAuthorizationRequest($identityProviderAuthorizationRequestTransfer);
    }

    public function createIdentityProviderAccessTokenAction(
        IdentityProviderAccessTokenRequestTransfer $identityProviderAccessTokenRequestTransfer
    ): IdentityProviderAccessTokenResponseTransfer {
        return $this->getFacade()->createIdentityProviderAccessToken($identityProviderAccessTokenRequestTransfer);
    }
}
