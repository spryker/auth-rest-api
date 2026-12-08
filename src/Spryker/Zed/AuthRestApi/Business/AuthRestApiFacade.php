<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\AuthRestApi\Business;

use Generated\Shared\Transfer\IdentityProviderAccessTokenRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderCollectionTransfer;
use Generated\Shared\Transfer\IdentityProviderCriteriaTransfer;
use Generated\Shared\Transfer\OauthRequestTransfer;
use Generated\Shared\Transfer\OauthResponseTransfer;
use Spryker\Zed\Kernel\Business\AbstractFacade;

/**
 * @method \Spryker\Zed\AuthRestApi\Business\AuthRestApiBusinessFactory getFactory()
 */
class AuthRestApiFacade extends AbstractFacade implements AuthRestApiFacadeInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\OauthRequestTransfer $oauthRequestTransfer
     *
     * @return \Generated\Shared\Transfer\OauthResponseTransfer
     */
    public function createAccessToken(OauthRequestTransfer $oauthRequestTransfer): OauthResponseTransfer
    {
        return $this->getFactory()->createAccessTokenCreator()->createAccessToken($oauthRequestTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function getIdentityProviderCollection(
        IdentityProviderCriteriaTransfer $identityProviderCriteriaTransfer
    ): IdentityProviderCollectionTransfer {
        return $this->getFactory()
            ->createIdentityProviderReader()
            ->getIdentityProviderCollection($identityProviderCriteriaTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function createIdentityProviderAuthorizationRequest(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer {
        return $this->getFactory()
            ->createIdentityProviderAuthorizationRequestCreator()
            ->createAuthorizationRequest($identityProviderAuthorizationRequestTransfer);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function createIdentityProviderAccessToken(
        IdentityProviderAccessTokenRequestTransfer $identityProviderAccessTokenRequestTransfer
    ): IdentityProviderAccessTokenResponseTransfer {
        return $this->getFactory()
            ->createIdentityProviderAccessTokenCreator()
            ->createAccessToken($identityProviderAccessTokenRequestTransfer);
    }
}
