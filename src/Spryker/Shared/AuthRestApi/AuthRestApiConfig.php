<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\AuthRestApi;

use Spryker\Shared\Kernel\AbstractSharedConfig;

class AuthRestApiConfig extends AbstractSharedConfig
{
    /**
     * Specification:
     * - Error code of a Storefront API sign-in request for an identity provider that is not enabled for the Storefront API in the current store.
     *
     * @api
     */
    public const string ERROR_CODE_IDENTITY_PROVIDER_NOT_FOUND = 'identity_provider_not_found';

    /**
     * Specification:
     * - Error code of a Storefront API sign-in request whose redirect URI is not an approved redirect URI of the identity provider.
     *
     * @api
     */
    public const string ERROR_CODE_REDIRECT_URI_NOT_APPROVED = 'redirect_uri_not_approved';

    /**
     * Specification:
     * - Error code of a Storefront API sign-in request whose authorization code did not produce a customer token.
     *
     * @api
     */
    public const string ERROR_CODE_AUTHENTICATION_FAILED = 'authentication_failed';

    /**
     * @api
     *
     * @deprecated Will be removed in the next major.
     *
     * The client secret used to authenticate Oauth client requests, to create use "password_hash('your password', PASSWORD_BCRYPT)".
     *
     * @return string
     */
    public function getClientSecret(): string
    {
        return $this->get(AuthRestApiConstants::OAUTH_CLIENT_SECRET);
    }

    /**
     * @api
     *
     * @deprecated Will be removed in the next major.
     *
     * The client id as is store in spy_oauth_client database table
     *
     * @return string
     */
    public function getClientId(): string
    {
        return $this->get(AuthRestApiConstants::OAUTH_CLIENT_IDENTIFIER);
    }
}
