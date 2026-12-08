<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\AuthRestApi\Business;

use Spryker\Zed\AuthRestApi\AuthRestApiDependencyProvider;
use Spryker\Zed\AuthRestApi\Business\AccessToken\AccessTokenCreator;
use Spryker\Zed\AuthRestApi\Business\AccessToken\AccessTokenCreatorInterface;
use Spryker\Zed\AuthRestApi\Business\AccessToken\IdentityProviderAccessTokenCreator;
use Spryker\Zed\AuthRestApi\Business\AccessToken\IdentityProviderAccessTokenCreatorInterface;
use Spryker\Zed\AuthRestApi\Business\Authenticator\IdentityProviderCustomerAuthenticator;
use Spryker\Zed\AuthRestApi\Business\Authenticator\IdentityProviderCustomerAuthenticatorInterface;
use Spryker\Zed\AuthRestApi\Business\Creator\IdentityProviderAuthorizationRequestCreator;
use Spryker\Zed\AuthRestApi\Business\Creator\IdentityProviderAuthorizationRequestCreatorInterface;
use Spryker\Zed\AuthRestApi\Business\Reader\IdentityProviderReader;
use Spryker\Zed\AuthRestApi\Business\Reader\IdentityProviderReaderInterface;
use Spryker\Zed\AuthRestApi\Business\Reader\ResourceOwnerReader;
use Spryker\Zed\AuthRestApi\Business\Reader\ResourceOwnerReaderInterface;
use Spryker\Zed\AuthRestApi\Business\Validator\IdentityProviderValidator;
use Spryker\Zed\AuthRestApi\Business\Validator\IdentityProviderValidatorInterface;
use Spryker\Zed\AuthRestApi\Dependency\Facade\AuthRestApiToOauthFacadeInterface;
use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;

/**
 * @method \Spryker\Zed\AuthRestApi\AuthRestApiConfig getConfig()
 */
class AuthRestApiBusinessFactory extends AbstractBusinessFactory
{
    public function createAccessTokenCreator(): AccessTokenCreatorInterface
    {
        return new AccessTokenCreator(
            $this->getOauthFacade(),
            $this->getPostAuthPlugins(),
        );
    }

    public function createIdentityProviderReader(): IdentityProviderReaderInterface
    {
        return new IdentityProviderReader($this->getCustomerIdentityProviderPlugins());
    }

    public function createResourceOwnerReader(): ResourceOwnerReaderInterface
    {
        return new ResourceOwnerReader($this->getIdentityProviderClientStrategyPlugins());
    }

    public function createIdentityProviderValidator(): IdentityProviderValidatorInterface
    {
        return new IdentityProviderValidator($this->createIdentityProviderReader());
    }

    public function createIdentityProviderAuthorizationRequestCreator(): IdentityProviderAuthorizationRequestCreatorInterface
    {
        return new IdentityProviderAuthorizationRequestCreator(
            $this->createIdentityProviderValidator(),
            $this->getIdentityProviderAuthorizationStrategyPlugins(),
        );
    }

    public function createIdentityProviderAccessTokenCreator(): IdentityProviderAccessTokenCreatorInterface
    {
        return new IdentityProviderAccessTokenCreator(
            $this->createIdentityProviderValidator(),
            $this->createAccessTokenCreator(),
        );
    }

    public function createIdentityProviderCustomerAuthenticator(): IdentityProviderCustomerAuthenticatorInterface
    {
        return new IdentityProviderCustomerAuthenticator(
            $this->createIdentityProviderValidator(),
            $this->createResourceOwnerReader(),
        );
    }

    public function getOauthFacade(): AuthRestApiToOauthFacadeInterface
    {
        return $this->getProvidedDependency(AuthRestApiDependencyProvider::FACADE_OAUTH);
    }

    /**
     * @return array<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\PostAuthPluginInterface>
     */
    public function getPostAuthPlugins(): array
    {
        return $this->getProvidedDependency(AuthRestApiDependencyProvider::PLUGINS_POST_AUTH);
    }

    /**
     * @return list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\CustomerIdentityProviderPluginInterface>
     */
    public function getCustomerIdentityProviderPlugins(): array
    {
        return $this->getProvidedDependency(AuthRestApiDependencyProvider::PLUGINS_CUSTOMER_IDENTITY_PROVIDER);
    }

    /**
     * @return list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface>
     */
    public function getIdentityProviderAuthorizationStrategyPlugins(): array
    {
        return $this->getProvidedDependency(AuthRestApiDependencyProvider::PLUGINS_IDENTITY_PROVIDER_AUTHORIZATION_STRATEGY);
    }

    /**
     * @return list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface>
     */
    public function getIdentityProviderClientStrategyPlugins(): array
    {
        return $this->getProvidedDependency(AuthRestApiDependencyProvider::PLUGINS_IDENTITY_PROVIDER_CLIENT_STRATEGY);
    }
}
