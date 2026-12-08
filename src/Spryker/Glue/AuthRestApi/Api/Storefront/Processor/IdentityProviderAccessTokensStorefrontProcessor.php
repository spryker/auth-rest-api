<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Glue\AuthRestApi\Api\Storefront\Processor;

use Generated\Api\Storefront\IdentityProviderAccessTokensStorefrontResource;
use Generated\Shared\Transfer\IdentityProviderAccessTokenRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer;
use Spryker\ApiPlatform\Exception\GlueApiException;
use Spryker\ApiPlatform\State\Processor\AbstractStorefrontProcessor;
use Spryker\Client\AuthRestApi\AuthRestApiClientInterface;
use Spryker\Glue\AuthRestApi\Api\Storefront\Exception\AuthRestApiExceptionFactory;
use Spryker\Glue\AuthRestApi\Api\Storefront\Logger\IdentityProviderAuditLoggerInterface;
use Spryker\Glue\AuthRestApi\Api\Storefront\Reader\AnonymousCustomerReferenceReaderInterface;
use Spryker\Shared\AuthRestApi\AuthRestApiConfig as SharedAuthRestApiConfig;

class IdentityProviderAccessTokensStorefrontProcessor extends AbstractStorefrontProcessor
{
    protected const string URI_VARIABLE_IDENTITY_PROVIDER = 'identityProvider';

    public function __construct(
        protected AuthRestApiClientInterface $authRestApiClient,
        protected AnonymousCustomerReferenceReaderInterface $anonymousCustomerReferenceReader,
        protected IdentityProviderAuditLoggerInterface $identityProviderAuditLogger,
        protected AuthRestApiExceptionFactory $exceptionFactory,
    ) {
    }

    protected function processPost(mixed $data): mixed
    {
        return $this->createAccessToken($data);
    }

    protected function createAccessToken(IdentityProviderAccessTokensStorefrontResource $resource): IdentityProviderAccessTokensStorefrontResource
    {
        $identityProvider = (string)$this->getUriVariable(static::URI_VARIABLE_IDENTITY_PROVIDER);
        $identityProviderAccessTokenResponseTransfer = $this->authRestApiClient->createIdentityProviderAccessToken(
            (new IdentityProviderAccessTokenRequestTransfer())
                ->setIdentityProvider($identityProvider)
                ->setCode($resource->code)
                ->setCodeVerifier($resource->codeVerifier)
                ->setRedirectUri($resource->redirectUri)
                ->setAnonymousCustomerReference($this->anonymousCustomerReferenceReader->findAnonymousCustomerReference($this->getRequest())),
        );
        $oauthResponseTransfer = $identityProviderAccessTokenResponseTransfer->getOauthResponse();

        if (!$identityProviderAccessTokenResponseTransfer->getIsSuccessful() || $oauthResponseTransfer === null) {
            $this->identityProviderAuditLogger->addFailedLoginAuditLog($identityProvider);

            throw $this->createAccessTokenException($identityProviderAccessTokenResponseTransfer);
        }

        $this->identityProviderAuditLogger->addSuccessfulLoginAuditLog($identityProvider);

        $resource->accessToken = $oauthResponseTransfer->getAccessToken();
        $resource->tokenType = $oauthResponseTransfer->getTokenType();
        $resource->expiresIn = $oauthResponseTransfer->getExpiresIn();
        $resource->idCompanyUser = $oauthResponseTransfer->getIdCompanyUser();

        return $resource;
    }

    protected function createAccessTokenException(
        IdentityProviderAccessTokenResponseTransfer $identityProviderAccessTokenResponseTransfer
    ): GlueApiException {
        $errorCode = $identityProviderAccessTokenResponseTransfer->getErrorCode();

        if ($errorCode === SharedAuthRestApiConfig::ERROR_CODE_IDENTITY_PROVIDER_NOT_FOUND) {
            return $this->exceptionFactory->createIdentityProviderNotFoundException();
        }

        if ($errorCode === SharedAuthRestApiConfig::ERROR_CODE_REDIRECT_URI_NOT_APPROVED) {
            return $this->exceptionFactory->createRedirectUriNotApprovedException();
        }

        return $this->exceptionFactory->createInvalidLoginException();
    }
}
