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

interface AuthRestApiClientInterface
{
    /**
     * Specification:
     * - Creates token request.
     * - Executes post auth plugins.
     * - Returns OauthResponseTransfer with new access token if user provider returned valid user.
     * - Returns OauthResponseTransfer with error if user provider did not return valid user.
     * - Makes call to Zed.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\OauthRequestTransfer $oauthRequestTransfer
     *
     * @return \Generated\Shared\Transfer\OauthResponseTransfer
     */
    public function createAccessToken(OauthRequestTransfer $oauthRequestTransfer): OauthResponseTransfer;

    /**
     * Specification:
     * - Makes a Zed call.
     * - Returns the identity providers of all `CustomerIdentityProviderPluginInterface` plugins, in plugin order.
     * - Filters by `IdentityProviderCriteriaTransfer.identityProviderConditions.names` when names are set.
     * - The identity providers carry their approved redirect URIs, which must not reach an API response.
     *
     * @api
     */
    public function getIdentityProviderCollection(
        IdentityProviderCriteriaTransfer $identityProviderCriteriaTransfer
    ): IdentityProviderCollectionTransfer;

    /**
     * Specification:
     * - Makes a Zed call.
     * - Requires `IdentityProviderAuthorizationRequestTransfer.identityProvider`, `.redirectUri` and `.codeChallenge`.
     * - Returns the authorization URL and the state of the identity provider.
     * - Returns `isSuccessful=false` with an `errorCode` from {@link \Spryker\Shared\AuthRestApi\AuthRestApiConfig} when the identity provider
     *   is not enabled in the current store or the redirect URI is not approved.
     *
     * @api
     */
    public function createIdentityProviderAuthorizationRequest(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer;

    /**
     * Specification:
     * - Makes a Zed call.
     * - Requires `IdentityProviderAccessTokenRequestTransfer.identityProvider`, `.code`, `.codeVerifier` and `.redirectUri`.
     * - Exchanges the authorization code at the identity provider and returns a customer token in `oauthResponse`.
     * - Runs the post-auth plugins with `anonymousCustomerReference`, which merge the guest cart.
     * - Returns `isSuccessful=false` with an `errorCode` from {@link \Spryker\Shared\AuthRestApi\AuthRestApiConfig} when no token was issued.
     *
     * @api
     */
    public function createIdentityProviderAccessToken(
        IdentityProviderAccessTokenRequestTransfer $identityProviderAccessTokenRequestTransfer
    ): IdentityProviderAccessTokenResponseTransfer;
}
