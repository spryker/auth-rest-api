<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\AuthRestApi;

use Spryker\Zed\AuthRestApi\Dependency\Facade\AuthRestApiToOauthFacadeBridge;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;

/**
 * @method \Spryker\Zed\AuthRestApi\AuthRestApiConfig getConfig()
 */
class AuthRestApiDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const FACADE_OAUTH = 'FACADE_OAUTH';

    /**
     * @var string
     */
    public const PLUGINS_POST_AUTH = 'PLUGINS_POST_AUTH';

    public const string PLUGINS_CUSTOMER_IDENTITY_PROVIDER = 'PLUGINS_CUSTOMER_IDENTITY_PROVIDER';

    public const string PLUGINS_IDENTITY_PROVIDER_AUTHORIZATION_STRATEGY = 'PLUGINS_IDENTITY_PROVIDER_AUTHORIZATION_STRATEGY';

    public const string PLUGINS_IDENTITY_PROVIDER_CLIENT_STRATEGY = 'PLUGINS_IDENTITY_PROVIDER_CLIENT_STRATEGY';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);
        $container = $this->addOauthFacade($container);
        $container = $this->addPostAuthPlugins($container);
        $container = $this->addCustomerIdentityProviderPlugins($container);
        $container = $this->addIdentityProviderAuthorizationStrategyPlugins($container);
        $container = $this->addIdentityProviderClientStrategyPlugins($container);

        return $container;
    }

    protected function addOauthFacade(Container $container): Container
    {
        $container->set(static::FACADE_OAUTH, function (Container $container) {
            return new AuthRestApiToOauthFacadeBridge($container->getLocator()->oauth()->facade());
        });

        return $container;
    }

    protected function addPostAuthPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_POST_AUTH, function () {
            return $this->getPostAuthPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\PostAuthPluginInterface>
     */
    protected function getPostAuthPlugins(): array
    {
        return [];
    }

    protected function addCustomerIdentityProviderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_IDENTITY_PROVIDER, function () {
            return $this->getCustomerIdentityProviderPlugins();
        });

        return $container;
    }

    protected function addIdentityProviderAuthorizationStrategyPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_IDENTITY_PROVIDER_AUTHORIZATION_STRATEGY, function () {
            return $this->getIdentityProviderAuthorizationStrategyPlugins();
        });

        return $container;
    }

    protected function addIdentityProviderClientStrategyPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_IDENTITY_PROVIDER_CLIENT_STRATEGY, function () {
            return $this->getIdentityProviderClientStrategyPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\CustomerIdentityProviderPluginInterface>
     */
    protected function getCustomerIdentityProviderPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface>
     */
    protected function getIdentityProviderAuthorizationStrategyPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface>
     */
    protected function getIdentityProviderClientStrategyPlugins(): array
    {
        return [];
    }
}
