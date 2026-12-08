<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\AuthRestApi;

use Generated\Shared\Transfer\IdentityProviderAccessTokenRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderCollectionTransfer;
use Generated\Shared\Transfer\IdentityProviderCriteriaTransfer;
use Generated\Shared\Transfer\OauthRequestTransfer;
use Generated\Shared\Transfer\OauthResponseTransfer;
use Spryker\Client\Kernel\AbstractClient;

/**
 * @method \Spryker\Client\AuthRestApi\AuthRestApiFactory getFactory()
 */
class AuthRestApiClient extends AbstractClient implements AuthRestApiClientInterface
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
        return $this->getFactory()->createAuthRestApiZedStub()->createAccessToken($oauthRequestTransfer);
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
            ->createAuthRestApiZedStub()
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
            ->createAuthRestApiZedStub()
            ->createIdentityProviderAuthorizationRequest($identityProviderAuthorizationRequestTransfer);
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
            ->createAuthRestApiZedStub()
            ->createIdentityProviderAccessToken($identityProviderAccessTokenRequestTransfer);
    }
}
