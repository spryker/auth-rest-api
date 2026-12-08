<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\AuthRestApi\Communication\Plugin\Oauth;

use Generated\Shared\Transfer\OauthIdentityProviderAuthenticationRequestTransfer;
use Generated\Shared\Transfer\OauthIdentityProviderAuthenticationResponseTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\OauthExtension\Dependency\Plugin\OauthIdentityProviderAuthenticatorPluginInterface;

/**
 * @method \Spryker\Zed\AuthRestApi\Business\AuthRestApiBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\AuthRestApi\AuthRestApiConfig getConfig()
 * @method \Spryker\Zed\AuthRestApi\Business\AuthRestApiFacadeInterface getFacade()
 */
class CustomerOauthIdentityProviderAuthenticatorPlugin extends AbstractPlugin implements OauthIdentityProviderAuthenticatorPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns true when the token request comes from the Storefront API application.
     *
     * @api
     */
    public function isApplicable(
        OauthIdentityProviderAuthenticationRequestTransfer $oauthIdentityProviderAuthenticationRequestTransfer
    ): bool {
        return $this->getBusinessFactory()
            ->createIdentityProviderCustomerAuthenticator()
            ->isApplicable($oauthIdentityProviderAuthenticationRequestTransfer);
    }

    /**
     * {@inheritDoc}
     * - Executes {@link \Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\CustomerIdentityProviderPluginInterface} plugin stack and checks that a plugin lists the identity provider and that the redirect URI is approved for it.
     * - Executes {@link \Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface} plugin stack: the first applicable plugin exchanges the code.
     * - Returns the `resourceOwner` of that plugin on success.
     *
     * @api
     */
    public function authenticate(
        OauthIdentityProviderAuthenticationRequestTransfer $oauthIdentityProviderAuthenticationRequestTransfer
    ): OauthIdentityProviderAuthenticationResponseTransfer {
        return $this->getBusinessFactory()
            ->createIdentityProviderCustomerAuthenticator()
            ->authenticate($oauthIdentityProviderAuthenticationRequestTransfer);
    }
}
