<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\AuthRestApi;

use ArrayObject;
use Codeception\Actor;
use Generated\Shared\DataBuilder\OauthRequestBuilder;
use Generated\Shared\Transfer\CustomerTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Generated\Shared\Transfer\IdentityProviderTransfer;
use Generated\Shared\Transfer\OauthRequestTransfer;
use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use Generated\Shared\Transfer\ResourceOwnerResponseTransfer;
use Generated\Shared\Transfer\ResourceOwnerTransfer;
use Orm\Zed\Oauth\Persistence\SpyOauthClientQuery;
use Spryker\Zed\AuthRestApi\AuthRestApiDependencyProvider;
use Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\CustomerIdentityProviderPluginInterface;
use Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface;
use Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface;
use Spryker\Zed\Oauth\OauthConfig;

/**
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause()
 * @method \Spryker\Zed\AuthRestApi\Business\AuthRestApiFacade getFacade()
 *
 * @SuppressWarnings(PHPMD)
 */
class AuthRestApiBusinessTester extends Actor
{
    use _generated\AuthRestApiBusinessTesterActions;

    /**
     * @var string
     */
    protected const TEST_CUSTOMER_REFERENCE = 'DE--666';

    /**
     * @var string
     */
    protected const TEST_ANONYMOUS_CUSTOMER_REFERENCE = 'anonymous:DE--666';

    /**
     * @var string
     */
    protected const TEST_GRANT_TYPE = 'password';

    /**
     * @var string
     */
    protected const TEST_USERNAME = 'test username';

    /**
     * @var string
     */
    protected const TEST_PASSWORD = 'test password';

    public const string TEST_REDIRECT_URI = 'https://shop.example.com/auth/callback';

    public const string TEST_AUTHORIZATION_URL = 'https://idp.example.com/auth';

    public const string TEST_STATE = 'test_0123456789abcdef';

    public function prepareOauthRequestTransfer(): OauthRequestTransfer
    {
        $customerTransfer = $this->haveCustomer([
            CustomerTransfer::USERNAME => static::TEST_USERNAME,
            CustomerTransfer::PASSWORD => static::TEST_PASSWORD,
            CustomerTransfer::NEW_PASSWORD => static::TEST_PASSWORD,
        ]);

        return (new OauthRequestBuilder(
            [
                'customerReference' => static::TEST_ANONYMOUS_CUSTOMER_REFERENCE,
                'grantType' => static::TEST_GRANT_TYPE,
                'username' => $customerTransfer->getEmail(),
                'password' => $customerTransfer->getNewPassword(),
            ],
        ))->build();
    }

    public function prepareOauthRequestTransferWithoutCustomerData(): OauthRequestTransfer
    {
        return (new OauthRequestBuilder(
            [
                'customerReference' => static::TEST_ANONYMOUS_CUSTOMER_REFERENCE,
                'grantType' => static::TEST_GRANT_TYPE,
            ],
        ))->build();
    }

    /**
     * @param list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\CustomerIdentityProviderPluginInterface> $customerIdentityProviderPlugins
     */
    public function haveCustomerIdentityProviderPlugins(array $customerIdentityProviderPlugins): void
    {
        $this->setDependency(AuthRestApiDependencyProvider::PLUGINS_CUSTOMER_IDENTITY_PROVIDER, $customerIdentityProviderPlugins);
    }

    /**
     * @param list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface> $identityProviderAuthorizationStrategyPlugins
     */
    public function haveIdentityProviderAuthorizationStrategyPlugins(array $identityProviderAuthorizationStrategyPlugins): void
    {
        $this->setDependency(AuthRestApiDependencyProvider::PLUGINS_IDENTITY_PROVIDER_AUTHORIZATION_STRATEGY, $identityProviderAuthorizationStrategyPlugins);
    }

    /**
     * @param list<\Spryker\Zed\AuthRestApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface> $identityProviderClientStrategyPlugins
     */
    public function haveIdentityProviderClientStrategyPlugins(array $identityProviderClientStrategyPlugins): void
    {
        $this->setDependency(AuthRestApiDependencyProvider::PLUGINS_IDENTITY_PROVIDER_CLIENT_STRATEGY, $identityProviderClientStrategyPlugins);
    }

    /**
     * @param array<\Generated\Shared\Transfer\IdentityProviderTransfer> $identityProviderTransfers
     */
    public function createCustomerIdentityProviderPlugin(array $identityProviderTransfers): CustomerIdentityProviderPluginInterface
    {
        return new class ($identityProviderTransfers) implements CustomerIdentityProviderPluginInterface {
            /**
             * @param array<\Generated\Shared\Transfer\IdentityProviderTransfer> $identityProviderTransfers
             */
            public function __construct(protected array $identityProviderTransfers)
            {
            }

            /**
             * @return array<\Generated\Shared\Transfer\IdentityProviderTransfer>
             */
            public function getIdentityProviders(): array
            {
                return $this->identityProviderTransfers;
            }
        };
    }

    /**
     * The stub serves `$identityProvider` only, answers with `$authorizationUrl` and records every request it receives.
     *
     * @param \ArrayObject<int, \Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer> $receivedRequestTransfers
     */
    public function createIdentityProviderAuthorizationStrategyPlugin(
        string $identityProvider,
        ArrayObject $receivedRequestTransfers,
        string $authorizationUrl = self::TEST_AUTHORIZATION_URL,
        bool $isSuccessful = true
    ): IdentityProviderAuthorizationStrategyPluginInterface {
        return new class ($identityProvider, $receivedRequestTransfers, $authorizationUrl, $isSuccessful) implements IdentityProviderAuthorizationStrategyPluginInterface {
            /**
             * @param \ArrayObject<int, \Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer> $receivedRequestTransfers
             */
            public function __construct(
                protected string $identityProvider,
                protected ArrayObject $receivedRequestTransfers,
                protected string $authorizationUrl,
                protected bool $isSuccessful,
            ) {
            }

            public function isApplicable(
                IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
            ): bool {
                return $identityProviderAuthorizationRequestTransfer->getIdentityProvider() === $this->identityProvider;
            }

            public function createAuthorizationRequest(
                IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
            ): IdentityProviderAuthorizationResponseTransfer {
                $this->receivedRequestTransfers->append($identityProviderAuthorizationRequestTransfer);

                if (!$this->isSuccessful) {
                    return (new IdentityProviderAuthorizationResponseTransfer())->setIsSuccessful(false);
                }

                return (new IdentityProviderAuthorizationResponseTransfer())
                    ->setIsSuccessful(true)
                    ->setAuthorizationUrl(sprintf('%s?provider=%s', $this->authorizationUrl, $this->identityProvider))
                    ->setState(AuthRestApiBusinessTester::TEST_STATE);
            }
        };
    }

    /**
     * The stub serves `$identityProvider` only, returns `$resourceOwnerTransfer` (no resource owner when it is null)
     * and records every request it receives.
     *
     * @param \ArrayObject<int, \Generated\Shared\Transfer\ResourceOwnerRequestTransfer> $receivedRequestTransfers
     */
    public function createIdentityProviderClientStrategyPlugin(
        string $identityProvider,
        ?ResourceOwnerTransfer $resourceOwnerTransfer,
        ArrayObject $receivedRequestTransfers
    ): IdentityProviderClientStrategyPluginInterface {
        return new class ($identityProvider, $resourceOwnerTransfer, $receivedRequestTransfers) implements IdentityProviderClientStrategyPluginInterface {
            /**
             * @param \ArrayObject<int, \Generated\Shared\Transfer\ResourceOwnerRequestTransfer> $receivedRequestTransfers
             */
            public function __construct(
                protected string $identityProvider,
                protected ?ResourceOwnerTransfer $resourceOwnerTransfer,
                protected ArrayObject $receivedRequestTransfers,
            ) {
            }

            public function isApplicable(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): bool
            {
                return $resourceOwnerRequestTransfer->getProvider() === $this->identityProvider;
            }

            public function getResourceOwner(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): ResourceOwnerResponseTransfer
            {
                $this->receivedRequestTransfers->append($resourceOwnerRequestTransfer);

                return (new ResourceOwnerResponseTransfer())
                    ->setIsSuccessful($this->resourceOwnerTransfer !== null)
                    ->setResourceOwner($this->resourceOwnerTransfer);
            }
        };
    }

    /**
     * @param list<string> $redirectUris
     */
    public function createIdentityProviderTransfer(string $name, array $redirectUris = [self::TEST_REDIRECT_URI]): IdentityProviderTransfer
    {
        return (new IdentityProviderTransfer())
            ->setName($name)
            ->setLinkText(sprintf('Sign in with %s', $name))
            ->setRedirectUris($redirectUris);
    }

    /**
     * Stores the OAuth client that `RequestExecutor::expandOauthRequestTransfer()` picks when the request carries no client.
     */
    public function haveDefaultOauthClient(): void
    {
        $oauthConfig = new OauthConfig();
        $defaultClientConfigurations = array_values(array_filter(
            $oauthConfig->getClientConfiguration(),
            static fn (array $clientConfiguration): bool => $clientConfiguration['isDefault'] !== false,
        ));
        $clientIdentifier = $defaultClientConfigurations[0]['identifier'] ?? $oauthConfig->getClientId();
        $clientSecret = $defaultClientConfigurations[0]['secret'] ?? $oauthConfig->getClientSecret();

        SpyOauthClientQuery::create()
            ->filterByIdentifier($clientIdentifier)
            ->findOneOrCreate()
            ->setName('Storefront API test client')
            ->setSecret(password_hash($clientSecret, PASSWORD_BCRYPT))
            ->setIsConfidential(true)
            ->save();
    }
}
