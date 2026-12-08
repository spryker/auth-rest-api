<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\AuthRestApi;

use Spryker\Zed\Kernel\AbstractBundleConfig;

class AuthRestApiConfig extends AbstractBundleConfig
{
    /**
     * Specification:
     * - OAuth grant type that issues a customer token for an authorization code of an external identity provider.
     *
     * @api
     *
     * @uses \Spryker\Zed\Oauth\OauthConfig::GRANT_TYPE_IDENTITY_PROVIDER
     */
    public const string GRANT_TYPE_IDENTITY_PROVIDER = 'identity_provider';

    /**
     * Specification:
     * - Application name of the Storefront API in OAuth token requests.
     *
     * @api
     *
     * @uses \Spryker\Glue\GlueStorefrontApiApplication\Plugin\GlueApplication\ApplicationIdentifierRequestBuilderPlugin::GLUE_STOREFRONT_API_APPLICATION
     */
    public const string GLUE_STOREFRONT_API_APPLICATION = 'GLUE_STOREFRONT_API_APPLICATION';
}
