<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Glue\AuthRestApi\Api\Storefront\Exception;

use Spryker\ApiPlatform\Exception\GlueApiException;
use Spryker\Glue\AuthRestApi\AuthRestApiConfig;
use Symfony\Component\HttpFoundation\Response;

class AuthRestApiExceptionFactory
{
    protected const string ERROR_MESSAGE_INVALID_LOGIN = 'Failed to authenticate user.';

    protected const string ERROR_MESSAGE_REFRESH_FAILED = 'Failed to refresh token.';

    protected const string ERROR_MESSAGE_IDENTITY_PROVIDER_NOT_FOUND = 'Identity provider not found.';

    protected const string ERROR_MESSAGE_REDIRECT_URI_NOT_APPROVED = 'Redirect URI is not approved for this identity provider.';

    public function createInvalidLoginException(): GlueApiException
    {
        return new GlueApiException(
            Response::HTTP_UNAUTHORIZED,
            AuthRestApiConfig::RESPONSE_INVALID_LOGIN,
            static::ERROR_MESSAGE_INVALID_LOGIN,
        );
    }

    public function createInvalidRefreshTokenException(): GlueApiException
    {
        return new GlueApiException(
            Response::HTTP_UNAUTHORIZED,
            AuthRestApiConfig::RESPONSE_INVALID_REFRESH_TOKEN,
            static::ERROR_MESSAGE_REFRESH_FAILED,
        );
    }

    public function createMissingAccessTokenException(): GlueApiException
    {
        return new GlueApiException(
            Response::HTTP_FORBIDDEN,
            AuthRestApiConfig::RESPONSE_CODE_FORBIDDEN,
            AuthRestApiConfig::RESPONSE_DETAIL_MISSING_ACCESS_TOKEN,
        );
    }

    public function createIdentityProviderNotFoundException(): GlueApiException
    {
        return new GlueApiException(
            Response::HTTP_NOT_FOUND,
            AuthRestApiConfig::RESPONSE_CODE_IDENTITY_PROVIDER_NOT_FOUND,
            static::ERROR_MESSAGE_IDENTITY_PROVIDER_NOT_FOUND,
        );
    }

    public function createRedirectUriNotApprovedException(): GlueApiException
    {
        return new GlueApiException(
            Response::HTTP_UNPROCESSABLE_ENTITY,
            AuthRestApiConfig::RESPONSE_CODE_REDIRECT_URI_NOT_APPROVED,
            static::ERROR_MESSAGE_REDIRECT_URI_NOT_APPROVED,
        );
    }
}
