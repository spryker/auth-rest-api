<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\AuthRestApi\Business\AccessToken;

use Generated\Shared\Transfer\GlueAuthenticationRequestContextTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAccessTokenResponseTransfer;
use Generated\Shared\Transfer\OauthRequestTransfer;
use Spryker\Shared\AuthRestApi\AuthRestApiConfig as SharedAuthRestApiConfig;
use Spryker\Zed\AuthRestApi\AuthRestApiConfig;
use Spryker\Zed\AuthRestApi\Business\Validator\IdentityProviderValidatorInterface;

class IdentityProviderAccessTokenCreator implements IdentityProviderAccessTokenCreatorInterface
{
    public function __construct(
        protected IdentityProviderValidatorInterface $identityProviderValidator,
        protected AccessTokenCreatorInterface $accessTokenCreator,
    ) {
    }

    public function createAccessToken(
        IdentityProviderAccessTokenRequestTransfer $identityProviderAccessTokenRequestTransfer
    ): IdentityProviderAccessTokenResponseTransfer {
        $errorCode = $this->identityProviderValidator->findErrorCode(
            $identityProviderAccessTokenRequestTransfer->getIdentityProviderOrFail(),
            $identityProviderAccessTokenRequestTransfer->getRedirectUriOrFail(),
        );

        if ($errorCode !== null) {
            return $this->createErrorResponse($errorCode);
        }

        $oauthResponseTransfer = $this->accessTokenCreator->createAccessToken(
            $this->createOauthRequestTransfer($identityProviderAccessTokenRequestTransfer),
        );

        if (!$oauthResponseTransfer->getIsValid()) {
            return $this->createErrorResponse(SharedAuthRestApiConfig::ERROR_CODE_AUTHENTICATION_FAILED);
        }

        return (new IdentityProviderAccessTokenResponseTransfer())
            ->setIsSuccessful(true)
            ->setOauthResponse($oauthResponseTransfer);
    }

    protected function createOauthRequestTransfer(
        IdentityProviderAccessTokenRequestTransfer $identityProviderAccessTokenRequestTransfer
    ): OauthRequestTransfer {
        return (new OauthRequestTransfer())
            ->setGrantType(AuthRestApiConfig::GRANT_TYPE_IDENTITY_PROVIDER)
            ->setIdentityProvider($identityProviderAccessTokenRequestTransfer->getIdentityProviderOrFail())
            ->setCode($identityProviderAccessTokenRequestTransfer->getCode())
            ->setCodeVerifier($identityProviderAccessTokenRequestTransfer->getCodeVerifier())
            ->setIdentityProviderRedirectUri($identityProviderAccessTokenRequestTransfer->getRedirectUriOrFail())
            ->setCustomerReference($identityProviderAccessTokenRequestTransfer->getAnonymousCustomerReference())
            ->setGlueAuthenticationRequestContext(
                (new GlueAuthenticationRequestContextTransfer())->setRequestApplication(AuthRestApiConfig::GLUE_STOREFRONT_API_APPLICATION),
            );
    }

    protected function createErrorResponse(string $errorCode): IdentityProviderAccessTokenResponseTransfer
    {
        return (new IdentityProviderAccessTokenResponseTransfer())
            ->setIsSuccessful(false)
            ->setErrorCode($errorCode);
    }
}
