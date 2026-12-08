<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Glue\AuthRestApi\Api\Storefront\Processor;

use Generated\Api\Storefront\IdentityProviderAuthorizationRequestsStorefrontResource;
use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;
use Spryker\ApiPlatform\Exception\GlueApiException;
use Spryker\ApiPlatform\State\Processor\AbstractStorefrontProcessor;
use Spryker\Client\AuthRestApi\AuthRestApiClientInterface;
use Spryker\Glue\AuthRestApi\Api\Storefront\Exception\AuthRestApiExceptionFactory;
use Spryker\Glue\AuthRestApi\AuthRestApiConfig;
use Spryker\Shared\AuthRestApi\AuthRestApiConfig as SharedAuthRestApiConfig;

class IdentityProviderAuthorizationRequestsStorefrontProcessor extends AbstractStorefrontProcessor
{
    protected const string URI_VARIABLE_IDENTITY_PROVIDER = 'identityProvider';

    public function __construct(
        protected AuthRestApiClientInterface $authRestApiClient,
        protected AuthRestApiExceptionFactory $exceptionFactory,
    ) {
    }

    protected function processPost(mixed $data): mixed
    {
        return $this->createAuthorizationRequest($data);
    }

    protected function createAuthorizationRequest(
        IdentityProviderAuthorizationRequestsStorefrontResource $resource
    ): IdentityProviderAuthorizationRequestsStorefrontResource {
        $identityProviderAuthorizationResponseTransfer = $this->authRestApiClient->createIdentityProviderAuthorizationRequest(
            (new IdentityProviderAuthorizationRequestTransfer())
                ->setIdentityProvider((string)$this->getUriVariable(static::URI_VARIABLE_IDENTITY_PROVIDER))
                ->setRedirectUri($resource->redirectUri)
                ->setCodeChallenge($resource->codeChallenge),
        );

        if (!$identityProviderAuthorizationResponseTransfer->getIsSuccessful()) {
            throw $this->createAuthorizationRequestException($identityProviderAuthorizationResponseTransfer);
        }

        $resource->authorizationRequestId = AuthRestApiConfig::RESOURCE_IDENTITY_PROVIDER_AUTHORIZATION_REQUESTS;
        $resource->authorizationUrl = $identityProviderAuthorizationResponseTransfer->getAuthorizationUrl();
        $resource->state = $identityProviderAuthorizationResponseTransfer->getState();

        return $resource;
    }

    protected function createAuthorizationRequestException(
        IdentityProviderAuthorizationResponseTransfer $identityProviderAuthorizationResponseTransfer
    ): GlueApiException {
        if ($identityProviderAuthorizationResponseTransfer->getErrorCode() === SharedAuthRestApiConfig::ERROR_CODE_REDIRECT_URI_NOT_APPROVED) {
            return $this->exceptionFactory->createRedirectUriNotApprovedException();
        }

        return $this->exceptionFactory->createIdentityProviderNotFoundException();
    }
}
