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
use Spryker\Client\AuthRestApi\Dependency\Client\AuthRestApiToZedRequestClientInterface;

class AuthRestApiZedStub implements AuthRestApiZedStubInterface
{
    /**
     * @var \Spryker\Client\AuthRestApi\Dependency\Client\AuthRestApiToZedRequestClientInterface
     */
    protected $zedRequestClient;

    public function __construct(AuthRestApiToZedRequestClientInterface $zedRequestClient)
    {
        $this->zedRequestClient = $zedRequestClient;
    }

    public function createAccessToken(OauthRequestTransfer $oauthRequestTransfer): OauthResponseTransfer
    {
        /** @var \Generated\Shared\Transfer\OauthResponseTransfer $oauthResponseTransfer */
        $oauthResponseTransfer = $this->zedRequestClient->call('/auth-rest-api/gateway/create-access-token', $oauthRequestTransfer);

        return $oauthResponseTransfer;
    }

    public function getIdentityProviderCollection(
        IdentityProviderCriteriaTransfer $identityProviderCriteriaTransfer
    ): IdentityProviderCollectionTransfer {
        /** @var \Generated\Shared\Transfer\IdentityProviderCollectionTransfer $identityProviderCollectionTransfer */
        $identityProviderCollectionTransfer = $this->zedRequestClient->call(
            '/auth-rest-api/gateway/get-identity-provider-collection',
            $identityProviderCriteriaTransfer,
        );

        return $identityProviderCollectionTransfer;
    }

    public function createIdentityProviderAuthorizationRequest(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer {
        /** @var \Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer $identityProviderAuthorizationResponseTransfer */
        $identityProviderAuthorizationResponseTransfer = $this->zedRequestClient->call(
            '/auth-rest-api/gateway/create-identity-provider-authorization-request',
            $identityProviderAuthorizationRequestTransfer,
        );

        return $identityProviderAuthorizationResponseTransfer;
    }

    public function createIdentityProviderAccessToken(
        IdentityProviderAccessTokenRequestTransfer $identityProviderAccessTokenRequestTransfer
    ): IdentityProviderAccessTokenResponseTransfer {
        /** @var \Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer $identityProviderAccessTokenResponseTransfer */
        $identityProviderAccessTokenResponseTransfer = $this->zedRequestClient->call(
            '/auth-rest-api/gateway/create-identity-provider-access-token',
            $identityProviderAccessTokenRequestTransfer,
        );

        return $identityProviderAccessTokenResponseTransfer;
    }
}
