<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\AuthRestApi\Business\Facade;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\CustomerTransfer;
use Generated\Shared\Transfer\GlueAuthenticationRequestContextTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer;
use Generated\Shared\Transfer\OauthRequestTransfer;
use Generated\Shared\Transfer\OauthResponseTransfer;
use Generated\Shared\Transfer\ResourceOwnerTransfer;
use Spryker\Shared\AuthRestApi\AuthRestApiConfig;
use Spryker\Shared\Kernel\Container\GlobalContainer;
use Spryker\Zed\AuthRestApi\AuthRestApiConfig as ZedAuthRestApiConfig;
use Spryker\Zed\AuthRestApi\Communication\Plugin\Oauth\CustomerOauthIdentityProviderAuthenticatorPlugin;
use Spryker\Zed\Customer\Communication\Plugin\Customer\AcceptOnlyOauthCustomerAuthenticationStrategyPlugin;
use Spryker\Zed\Customer\CustomerDependencyProvider;
use Spryker\Zed\Oauth\Communication\Plugin\Oauth\CustomerIdentityProviderOauthRequestGrantTypeConfigurationProviderPlugin;
use Spryker\Zed\Oauth\OauthDependencyProvider;
use Spryker\Zed\OauthCustomerConnector\Communication\Plugin\Oauth\CustomerIdentityProviderOauthScopeProviderPlugin;
use Spryker\Zed\OauthCustomerConnector\Communication\Plugin\Oauth\CustomerIdentityProviderOauthUserProviderPlugin;
use Spryker\Zed\OauthCustomerConnector\Communication\Plugin\Oauth\CustomerOauthScopeProviderPlugin;
use Spryker\Zed\OauthCustomerConnector\Communication\Plugin\Oauth\CustomerOauthUserProviderPlugin;
use SprykerTest\Zed\AuthRestApi\AuthRestApiBusinessTester;

/**
 * Issues real tokens through the Oauth module with the `identity_provider` grant, the AuthRestApi authenticator and the connector's
 * user and scope providers wired, as Pyz wires them; only the adapter plugins are stubbed.
 *
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group AuthRestApi
 * @group Business
 * @group Facade
 * @group CreateIdentityProviderAccessTokenTest
 * Add your own group annotations below this line
 */
class CreateIdentityProviderAccessTokenTest extends Unit
{
    protected const string IDENTITY_PROVIDER = 'sso_api_keycloak';

    protected const string CODE = 'identity-provider-code';

    protected const string CODE_VERIFIER = 'dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk';

    protected const string ANONYMOUS_CUSTOMER_REFERENCE = 'anonymous:guest-123';

    protected const string SCOPE_CUSTOMER = 'customer';

    protected const string GRANT_TYPE_PASSWORD = 'password';

    protected const string CUSTOMER_PASSWORD = 'Sso-Customer!7x9Q';

    protected AuthRestApiBusinessTester $tester;

    /**
     * @var \ArrayObject<int, \Generated\Shared\Transfer\ResourceOwnerRequestTransfer>
     */
    protected ArrayObject $clientStrategyRequests;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->getContainer()->set('locale', 'de_DE');
        GlobalContainer::setContainer($this->tester->getContainer());
        $this->clientStrategyRequests = new ArrayObject();
        $this->tester->haveDefaultOauthClient();

        $this->tester->haveCustomerIdentityProviderPlugins([
            $this->tester->createCustomerIdentityProviderPlugin([$this->tester->createIdentityProviderTransfer(static::IDENTITY_PROVIDER)]),
        ]);
        $this->tester->setDependency(CustomerDependencyProvider::PLUGINS_OAUTH_CUSTOMER_AUTHENTICATION_STRATEGY, [
            new AcceptOnlyOauthCustomerAuthenticationStrategyPlugin(),
        ]);
        $this->tester->setDependency(CustomerDependencyProvider::PLUGINS_OAUTH_CUSTOMER_POST_RESOLVE, []);
        $this->tester->setDependency(CustomerDependencyProvider::PLUGINS_OAUTH_CUSTOMER_RESTRICTION, []);
        $this->tester->setDependency(OauthDependencyProvider::PLUGINS_OAUTH_REQUEST_GRANT_TYPE_CONFIGURATION_PROVIDER, [
            new CustomerIdentityProviderOauthRequestGrantTypeConfigurationProviderPlugin(),
        ]);
        $this->tester->setDependency(OauthDependencyProvider::PLUGINS_OAUTH_IDENTITY_PROVIDER_AUTHENTICATOR, [
            new CustomerOauthIdentityProviderAuthenticatorPlugin(),
        ]);
        $this->tester->setDependency(OauthDependencyProvider::PLUGIN_USER_PROVIDER, [
            new CustomerOauthUserProviderPlugin(),
            new CustomerIdentityProviderOauthUserProviderPlugin(),
        ]);
        $this->tester->setDependency(OauthDependencyProvider::PLUGIN_SCOPE_PROVIDER, [
            new CustomerOauthScopeProviderPlugin(),
            new CustomerIdentityProviderOauthScopeProviderPlugin(),
        ]);
    }

    public function testGivenAValidCodeWhenCreatingTheTokenThenACustomerTokenIsIssuedForTheResolvedCustomer(): void
    {
        // Arrange
        $customerTransfer = $this->tester->haveCustomer();
        $this->haveClientStrategyPlugin($this->createResourceOwnerTransfer($customerTransfer));

        // Act
        $identityProviderAccessTokenResponseTransfer = $this->tester->getFacade()->createIdentityProviderAccessToken(
            $this->createRequestTransfer(AuthRestApiBusinessTester::TEST_REDIRECT_URI),
        );

        // Assert
        $oauthResponseTransfer = $identityProviderAccessTokenResponseTransfer->getOauthResponse();
        $this->assertTrue($identityProviderAccessTokenResponseTransfer->getIsSuccessful());
        $this->assertNotNull($oauthResponseTransfer);
        $this->assertNotEmpty($oauthResponseTransfer->getAccessToken());
        $this->assertNull($oauthResponseTransfer->getRefreshToken());
        $this->assertSame($customerTransfer->getCustomerReference(), $oauthResponseTransfer->getCustomerReference());
        $this->assertSame(static::ANONYMOUS_CUSTOMER_REFERENCE, $oauthResponseTransfer->getAnonymousCustomerReference());
        $this->assertContains(static::SCOPE_CUSTOMER, $this->getAccessTokenScopes((string)$oauthResponseTransfer->getAccessToken()));
    }

    public function testGivenTheSameCustomerWhenSigningInWithAPasswordAndWithAnIdentityProviderThenBothTokensHaveTheSameSubject(): void
    {
        // Arrange
        $customerTransfer = $this->tester->haveConfirmedCustomer([
            CustomerTransfer::PASSWORD => static::CUSTOMER_PASSWORD,
            CustomerTransfer::NEW_PASSWORD => static::CUSTOMER_PASSWORD,
        ]);
        $this->haveClientStrategyPlugin($this->createResourceOwnerTransfer($customerTransfer));
        $passwordOauthResponseTransfer = $this->tester->getFacade()->createAccessToken(
            (new OauthRequestTransfer())
                ->setGrantType(static::GRANT_TYPE_PASSWORD)
                ->setUsername($customerTransfer->getEmail())
                ->setPassword(static::CUSTOMER_PASSWORD),
        );

        // Act
        $identityProviderAccessTokenResponseTransfer = $this->tester->getFacade()->createIdentityProviderAccessToken(
            $this->createRequestTransfer(AuthRestApiBusinessTester::TEST_REDIRECT_URI),
        );

        // Assert
        $this->assertTrue($passwordOauthResponseTransfer->getIsValid(), (string)$passwordOauthResponseTransfer->getError()?->getMessage());
        $this->assertSame(
            $this->getAccessTokenSubject((string)$passwordOauthResponseTransfer->getAccessToken()),
            $this->getAccessTokenSubject((string)$identityProviderAccessTokenResponseTransfer->getOauthResponseOrFail()->getAccessToken()),
        );
    }

    public function testGivenAValidCodeWhenCreatingTheTokenThenTheStrategyGetsTheProviderTheCodeTheVerifierAndTheRedirectUri(): void
    {
        // Arrange
        $this->haveClientStrategyPlugin($this->createResourceOwnerTransfer($this->tester->haveCustomer()));

        // Act
        $this->tester->getFacade()->createIdentityProviderAccessToken($this->createRequestTransfer(AuthRestApiBusinessTester::TEST_REDIRECT_URI));

        // Assert
        $resourceOwnerRequestTransfer = $this->clientStrategyRequests[0];
        $this->assertSame(static::IDENTITY_PROVIDER, $resourceOwnerRequestTransfer->getProvider());
        $this->assertSame(static::CODE, $resourceOwnerRequestTransfer->getCode());
        $this->assertSame(static::CODE_VERIFIER, $resourceOwnerRequestTransfer->getCodeVerifier());
        $this->assertSame(AuthRestApiBusinessTester::TEST_REDIRECT_URI, $resourceOwnerRequestTransfer->getRedirectUri());
    }

    public function testGivenAProviderThatIsNotListedWhenCreatingTheTokenThenItIsNotFoundAndNoCodeIsExchanged(): void
    {
        // Arrange
        $this->haveClientStrategyPlugin($this->createResourceOwnerTransfer($this->tester->haveCustomer()));

        // Act
        $identityProviderAccessTokenResponseTransfer = $this->tester->getFacade()->createIdentityProviderAccessToken(
            $this->createRequestTransfer(AuthRestApiBusinessTester::TEST_REDIRECT_URI)->setIdentityProvider('sso_zed'),
        );

        // Assert
        $this->assertErrorCode(AuthRestApiConfig::ERROR_CODE_IDENTITY_PROVIDER_NOT_FOUND, $identityProviderAccessTokenResponseTransfer);
        $this->assertCount(0, $this->clientStrategyRequests);
    }

    public function testGivenAnUnapprovedRedirectUriWhenCreatingTheTokenThenItIsRejectedAndNoCodeIsExchanged(): void
    {
        // Arrange
        $this->haveClientStrategyPlugin($this->createResourceOwnerTransfer($this->tester->haveCustomer()));

        // Act
        $identityProviderAccessTokenResponseTransfer = $this->tester->getFacade()->createIdentityProviderAccessToken(
            $this->createRequestTransfer(AuthRestApiBusinessTester::TEST_REDIRECT_URI . '/evil'),
        );

        // Assert
        $this->assertErrorCode(AuthRestApiConfig::ERROR_CODE_REDIRECT_URI_NOT_APPROVED, $identityProviderAccessTokenResponseTransfer);
        $this->assertCount(0, $this->clientStrategyRequests);
    }

    public function testGivenACodeTheStrategyRejectsWhenCreatingTheTokenThenTheAuthenticationFails(): void
    {
        // Arrange
        $this->haveClientStrategyPlugin(null);

        // Act
        $identityProviderAccessTokenResponseTransfer = $this->tester->getFacade()->createIdentityProviderAccessToken(
            $this->createRequestTransfer(AuthRestApiBusinessTester::TEST_REDIRECT_URI),
        );

        // Assert
        $this->assertErrorCode(AuthRestApiConfig::ERROR_CODE_AUTHENTICATION_FAILED, $identityProviderAccessTokenResponseTransfer);
        $this->assertCount(1, $this->clientStrategyRequests);
    }

    public function testGivenNoCodeVerifierWhenCreatingTheTokenThenTheAuthenticationFailsWithoutExchange(): void
    {
        // Arrange
        $this->haveClientStrategyPlugin($this->createResourceOwnerTransfer($this->tester->haveCustomer()));

        // Act
        $identityProviderAccessTokenResponseTransfer = $this->tester->getFacade()->createIdentityProviderAccessToken(
            $this->createRequestTransfer(AuthRestApiBusinessTester::TEST_REDIRECT_URI)->setCodeVerifier(null),
        );

        // Assert
        $this->assertErrorCode(AuthRestApiConfig::ERROR_CODE_AUTHENTICATION_FAILED, $identityProviderAccessTokenResponseTransfer);
        $this->assertCount(0, $this->clientStrategyRequests);
    }

    /**
     * Calls the Oauth module directly, without the checks of `createIdentityProviderAccessToken()`: the grant must not pass the
     * request body on to the user providers.
     */
    public function testGivenACodeTheStrategyRejectsAndAForgedCustomerReferenceWhenRequestingATokenThenNoTokenIsIssued(): void
    {
        // Arrange
        $forgedCustomerTransfer = $this->tester->haveCustomer();
        $this->haveClientStrategyPlugin(null);

        // Act
        $oauthResponseTransfer = $this->processOauthAccessTokenRequest($forgedCustomerTransfer->getCustomerReferenceOrFail());

        // Assert
        $this->assertFalse($oauthResponseTransfer->getIsValid());
        $this->assertEmpty($oauthResponseTransfer->getAccessToken());
    }

    /**
     * Calls the Oauth module directly, without the checks of `createIdentityProviderAccessToken()`.
     */
    public function testGivenAValidCodeAndAForgedCustomerReferenceWhenRequestingATokenThenTheTokenIsForTheProvenCustomer(): void
    {
        // Arrange
        $provenCustomerTransfer = $this->tester->haveCustomer();
        $forgedCustomerTransfer = $this->tester->haveCustomer();
        $this->haveClientStrategyPlugin($this->createResourceOwnerTransfer($provenCustomerTransfer));

        // Act
        $oauthResponseTransfer = $this->processOauthAccessTokenRequest($forgedCustomerTransfer->getCustomerReferenceOrFail());

        // Assert
        $this->assertTrue($oauthResponseTransfer->getIsValid());
        $this->assertSame($provenCustomerTransfer->getCustomerReference(), $oauthResponseTransfer->getCustomerReference());
    }

    protected function processOauthAccessTokenRequest(string $customerReference): OauthResponseTransfer
    {
        return $this->tester->getLocator()->oauth()->facade()->processAccessTokenRequest(
            (new OauthRequestTransfer())
                ->setGrantType(ZedAuthRestApiConfig::GRANT_TYPE_IDENTITY_PROVIDER)
                ->setIdentityProvider(static::IDENTITY_PROVIDER)
                ->setCode(static::CODE)
                ->setCodeVerifier(static::CODE_VERIFIER)
                ->setIdentityProviderRedirectUri(AuthRestApiBusinessTester::TEST_REDIRECT_URI)
                ->setCustomerReference($customerReference)
                ->setGlueAuthenticationRequestContext(
                    (new GlueAuthenticationRequestContextTransfer())->setRequestApplication(ZedAuthRestApiConfig::GLUE_STOREFRONT_API_APPLICATION),
                ),
        );
    }

    protected function haveClientStrategyPlugin(?ResourceOwnerTransfer $resourceOwnerTransfer): void
    {
        $this->tester->haveIdentityProviderClientStrategyPlugins([
            $this->tester->createIdentityProviderClientStrategyPlugin(static::IDENTITY_PROVIDER, $resourceOwnerTransfer, $this->clientStrategyRequests),
        ]);
    }

    protected function createResourceOwnerTransfer(CustomerTransfer $customerTransfer): ResourceOwnerTransfer
    {
        return (new ResourceOwnerTransfer())
            ->setProvider(static::IDENTITY_PROVIDER)
            ->setId(sprintf('external-%s', $customerTransfer->getCustomerReference()))
            ->setEmail($customerTransfer->getEmail());
    }

    protected function assertErrorCode(
        string $expectedErrorCode,
        IdentityProviderAccessTokenResponseTransfer $identityProviderAccessTokenResponseTransfer
    ): void {
        $this->assertFalse($identityProviderAccessTokenResponseTransfer->getIsSuccessful());
        $this->assertSame($expectedErrorCode, $identityProviderAccessTokenResponseTransfer->getErrorCode());
        $this->assertNull($identityProviderAccessTokenResponseTransfer->getOauthResponse());
    }

    protected function createRequestTransfer(string $redirectUri): IdentityProviderAccessTokenRequestTransfer
    {
        return (new IdentityProviderAccessTokenRequestTransfer())
            ->setIdentityProvider(static::IDENTITY_PROVIDER)
            ->setCode(static::CODE)
            ->setCodeVerifier(static::CODE_VERIFIER)
            ->setRedirectUri($redirectUri)
            ->setAnonymousCustomerReference(static::ANONYMOUS_CUSTOMER_REFERENCE);
    }

    /**
     * @return list<string>
     */
    protected function getAccessTokenScopes(string $accessToken): array
    {
        return $this->getAccessTokenPayload($accessToken)['scopes'] ?? [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getAccessTokenSubject(string $accessToken): array
    {
        return (array)json_decode((string)($this->getAccessTokenPayload($accessToken)['sub'] ?? ''), true);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getAccessTokenPayload(string $accessToken): array
    {
        return (array)json_decode((string)base64_decode(strtr(explode('.', $accessToken)[1], '-_', '+/')), true);
    }
}
