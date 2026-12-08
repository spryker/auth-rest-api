<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Glue\AuthRestApi\Api\Storefront\Processor;

use ApiPlatform\Metadata\Post;
use Codeception\Test\Unit;
use Generated\Api\Storefront\IdentityProviderAccessTokensStorefrontResource;
use Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer;
use Generated\Shared\Transfer\OauthResponseTransfer;
use Spryker\ApiPlatform\Exception\GlueApiException;
use Spryker\Client\AuthRestApi\AuthRestApiClientInterface;
use Spryker\Glue\AuthRestApi\Api\Storefront\Exception\AuthRestApiExceptionFactory;
use Spryker\Glue\AuthRestApi\Api\Storefront\Logger\IdentityProviderAuditLoggerInterface;
use Spryker\Glue\AuthRestApi\Api\Storefront\Processor\IdentityProviderAccessTokensStorefrontProcessor;
use Spryker\Glue\AuthRestApi\Api\Storefront\Reader\AnonymousCustomerReferenceReader;
use Spryker\Shared\AuthRestApi\AuthRestApiConfig;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Covers the audit log of the sign-in. The audit logger has a single consumer, so the container inlines it and the
 * HTTP-level integration tests cannot replace it; the processor is built here directly.
 *
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Glue
 * @group AuthRestApi
 * @group Api
 * @group Storefront
 * @group Processor
 * @group IdentityProviderAccessTokensStorefrontProcessorTest
 * Add your own group annotations below this line
 */
class IdentityProviderAccessTokensStorefrontProcessorTest extends Unit
{
    protected const string IDENTITY_PROVIDER = 'sso_api_keycloak';

    protected const string URI_VARIABLE_IDENTITY_PROVIDER = 'identityProvider';

    protected const string REDIRECT_URI = 'com.example.shop:/oauth2redirect';

    protected const string AUDIT_LOG_SUCCESSFUL_LOGIN = 'successful';

    protected const string AUDIT_LOG_FAILED_LOGIN = 'failed';

    /**
     * @var list<array{string, string}>
     */
    protected array $auditLogs = [];

    protected function _before(): void
    {
        parent::_before();

        $this->auditLogs = [];
    }

    public function testGivenAnIssuedTokenWhenProcessingThenASuccessfulLoginIsLogged(): void
    {
        // Arrange
        $processor = $this->createProcessor(
            (new IdentityProviderAccessTokenResponseTransfer())->setIsSuccessful(true)->setOauthResponse((new OauthResponseTransfer())->setIsValid(true)),
        );

        // Act
        $processor->process($this->createResource(), new Post(), [static::URI_VARIABLE_IDENTITY_PROVIDER => static::IDENTITY_PROVIDER], $this->createContext());

        // Assert
        $this->assertSame([[static::AUDIT_LOG_SUCCESSFUL_LOGIN, static::IDENTITY_PROVIDER]], $this->auditLogs);
    }

    /**
     * @return array<string, array{string, int}>
     */
    public static function errorCodeDataProvider(): array
    {
        return [
            'rejected code' => [AuthRestApiConfig::ERROR_CODE_AUTHENTICATION_FAILED, Response::HTTP_UNAUTHORIZED],
            'unknown identity provider' => [AuthRestApiConfig::ERROR_CODE_IDENTITY_PROVIDER_NOT_FOUND, Response::HTTP_NOT_FOUND],
            'unapproved redirect URI' => [AuthRestApiConfig::ERROR_CODE_REDIRECT_URI_NOT_APPROVED, Response::HTTP_UNPROCESSABLE_ENTITY],
        ];
    }

    /**
     * @dataProvider errorCodeDataProvider
     */
    public function testGivenAFailedSignInWhenProcessingThenAFailedLoginIsLoggedAndTheMatchingStatusIsReturned(string $errorCode, int $expectedStatus): void
    {
        // Arrange
        $processor = $this->createProcessor((new IdentityProviderAccessTokenResponseTransfer())->setIsSuccessful(false)->setErrorCode($errorCode));

        // Act
        $glueApiException = $this->processExpectingException($processor);

        // Assert
        $this->assertSame($expectedStatus, $glueApiException->getStatusCode());
        $this->assertSame([[static::AUDIT_LOG_FAILED_LOGIN, static::IDENTITY_PROVIDER]], $this->auditLogs);
    }

    protected function processExpectingException(IdentityProviderAccessTokensStorefrontProcessor $processor): GlueApiException
    {
        try {
            $processor->process($this->createResource(), new Post(), [static::URI_VARIABLE_IDENTITY_PROVIDER => static::IDENTITY_PROVIDER], $this->createContext());
        } catch (GlueApiException $glueApiException) {
            return $glueApiException;
        }

        $this->fail('The processor did not reject the sign-in.');
    }

    protected function createProcessor(
        IdentityProviderAccessTokenResponseTransfer $identityProviderAccessTokenResponseTransfer
    ): IdentityProviderAccessTokensStorefrontProcessor {
        $authRestApiClientMock = $this->createMock(AuthRestApiClientInterface::class);
        $authRestApiClientMock->method('createIdentityProviderAccessToken')->willReturn($identityProviderAccessTokenResponseTransfer);

        return new IdentityProviderAccessTokensStorefrontProcessor(
            $authRestApiClientMock,
            new AnonymousCustomerReferenceReader(),
            $this->createRecordingAuditLogger(),
            new AuthRestApiExceptionFactory(),
        );
    }

    protected function createRecordingAuditLogger(): IdentityProviderAuditLoggerInterface
    {
        $auditLoggerMock = $this->createMock(IdentityProviderAuditLoggerInterface::class);
        $auditLoggerMock->method('addSuccessfulLoginAuditLog')->willReturnCallback(function (string $identityProvider): void {
            $this->auditLogs[] = [static::AUDIT_LOG_SUCCESSFUL_LOGIN, $identityProvider];
        });
        $auditLoggerMock->method('addFailedLoginAuditLog')->willReturnCallback(function (string $identityProvider): void {
            $this->auditLogs[] = [static::AUDIT_LOG_FAILED_LOGIN, $identityProvider];
        });

        return $auditLoggerMock;
    }

    protected function createResource(): IdentityProviderAccessTokensStorefrontResource
    {
        $resource = new IdentityProviderAccessTokensStorefrontResource();
        $resource->code = 'identity-provider-code';
        $resource->codeVerifier = 'dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk';
        $resource->redirectUri = static::REDIRECT_URI;

        return $resource;
    }

    /**
     * @return array<string, mixed>
     */
    protected function createContext(): array
    {
        return ['request' => Request::create('/identity-providers/sso_api_keycloak/access-tokens', 'POST')];
    }
}
