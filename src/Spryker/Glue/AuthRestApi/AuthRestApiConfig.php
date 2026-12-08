<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\AuthRestApi;

use Spryker\Glue\Kernel\AbstractBundleConfig;

/**
 * @method \Spryker\Shared\AuthRestApi\AuthRestApiConfig getSharedConfig()
 */
class AuthRestApiConfig extends AbstractBundleConfig
{
    /**
     * @api
     *
     * @var string
     */
    public const RESOURCE_TOKEN = 'token';

    /**
     * @api
     *
     * @var string
     */
    public const RESOURCE_ACCESS_TOKENS = 'access-tokens';

    /**
     * @api
     *
     * @var string
     */
    public const RESOURCE_REFRESH_TOKENS = 'refresh-tokens';

    /**
     * Specification:
     * - Resource type of the authorization request of an external identity provider; also its synthetic identifier.
     *
     * @api
     */
    public const string RESOURCE_IDENTITY_PROVIDER_AUTHORIZATION_REQUESTS = 'identity-provider-authorization-requests';

    /**
     * @api
     *
     * @var string
     */
    public const CLIENT_GRANT_PASSWORD = 'password';

    /**
     * @api
     *
     * @var string
     */
    public const CLIENT_GRANT_REFRESH_TOKEN = 'refresh_token';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_DETAIL_MISSING_ACCESS_TOKEN = 'Missing access token.';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_DETAIL_INVALID_ACCESS_TOKEN = 'Invalid access token.';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_DETAIL_MESSAGE_ANONYMOUS_USER_WITH_ACCESS_TOKEN = 'Headers request error. A user can\'t act as logged and not logged user at the same time.';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_CODE_ACCESS_CODE_INVALID = '001';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_CODE_FORBIDDEN = '002';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_INVALID_LOGIN = '003';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_INVALID_REFRESH_TOKEN = '004';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_CODE_ANONYMOUS_USER_WITH_ACCESS_TOKEN = '005';

    /**
     * Specification:
     * - Error code returned when the identity provider is not enabled for the Storefront API in the current store.
     *
     * @api
     */
    public const string RESPONSE_CODE_IDENTITY_PROVIDER_NOT_FOUND = '006';

    /**
     * Specification:
     * - Error code returned when the redirect URI is not an approved redirect URI of the identity provider.
     *
     * @api
     */
    public const string RESPONSE_CODE_REDIRECT_URI_NOT_APPROVED = '007';

    /**
     * @api
     *
     * @uses \Spryker\Glue\GlueApplication\GlueApplicationConfig::COLLECTION_IDENTIFIER_CURRENT_USER
     *
     * @var string
     */
    public const COLLECTION_IDENTIFIER_CURRENT_USER = 'mine';

    /**
     * @api
     *
     * @uses \Spryker\Glue\GlueApplication\Rest\RequestConstantsInterface::HEADER_AUTHORIZATION
     *
     * @var string
     */
    public const HEADER_AUTHORIZATION = 'authorization';

    /**
     * @api
     *
     * @uses \Spryker\Glue\CartsRestApi\CartsRestApiConfig::HEADER_ANONYMOUS_CUSTOMER_UNIQUE_ID
     *
     * @var string
     */
    public const HEADER_ANONYMOUS_CUSTOMER_UNIQUE_ID = 'X-Anonymous-Customer-Unique-Id';

    /**
     * @api
     *
     * @deprecated Will be removed in the next major.
     *
     * @return string
     */
    public function getClientSecret(): string
    {
        return $this->getSharedConfig()->getClientSecret();
    }

    /**
     * @api
     *
     * @deprecated Will be removed in the next major.
     *
     * @return string
     */
    public function getClientId(): string
    {
        return $this->getSharedConfig()->getClientId();
    }
}
