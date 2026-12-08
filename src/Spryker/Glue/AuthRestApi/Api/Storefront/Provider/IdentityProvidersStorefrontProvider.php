<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Glue\AuthRestApi\Api\Storefront\Provider;

use Generated\Api\Storefront\IdentityProvidersStorefrontResource;
use Generated\Shared\Transfer\IdentityProviderConditionsTransfer;
use Generated\Shared\Transfer\IdentityProviderCriteriaTransfer;
use Generated\Shared\Transfer\IdentityProviderTransfer;
use Spryker\ApiPlatform\State\Provider\AbstractStorefrontProvider;
use Spryker\Client\AuthRestApi\AuthRestApiClientInterface;
use Spryker\Glue\AuthRestApi\Api\Storefront\Exception\AuthRestApiExceptionFactory;
use Spryker\Service\Serializer\SerializerServiceInterface;

class IdentityProvidersStorefrontProvider extends AbstractStorefrontProvider
{
    protected const string URI_VARIABLE_IDENTITY_PROVIDER = 'identityProvider';

    public function __construct(
        protected AuthRestApiClientInterface $authRestApiClient,
        protected SerializerServiceInterface $serializer,
        protected AuthRestApiExceptionFactory $exceptionFactory,
    ) {
    }

    protected function provideItem(): object|null
    {
        $identityProvider = (string)$this->getUriVariable(static::URI_VARIABLE_IDENTITY_PROVIDER);
        $identityProviderCriteriaTransfer = (new IdentityProviderCriteriaTransfer())->setIdentityProviderConditions(
            (new IdentityProviderConditionsTransfer())->addName($identityProvider),
        );

        foreach ($this->authRestApiClient->getIdentityProviderCollection($identityProviderCriteriaTransfer)->getIdentityProviders() as $identityProviderTransfer) {
            if ($identityProviderTransfer->getName() === $identityProvider) {
                return $this->createIdentityProvidersStorefrontResource($identityProviderTransfer);
            }
        }

        throw $this->exceptionFactory->createIdentityProviderNotFoundException();
    }

    /**
     * @return array<\Generated\Api\Storefront\IdentityProvidersStorefrontResource>
     */
    protected function provideCollection(): array
    {
        $identityProvidersStorefrontResources = [];
        $identityProviderCollectionTransfer = $this->authRestApiClient->getIdentityProviderCollection(new IdentityProviderCriteriaTransfer());

        foreach ($identityProviderCollectionTransfer->getIdentityProviders() as $identityProviderTransfer) {
            $identityProvidersStorefrontResources[] = $this->createIdentityProvidersStorefrontResource($identityProviderTransfer);
        }

        return $identityProvidersStorefrontResources;
    }

    protected function createIdentityProvidersStorefrontResource(
        IdentityProviderTransfer $identityProviderTransfer
    ): IdentityProvidersStorefrontResource {
        return $this->serializer->denormalize(
            [
                IdentityProviderTransfer::NAME => $identityProviderTransfer->getName(),
                IdentityProviderTransfer::LINK_TEXT => $identityProviderTransfer->getLinkText(),
            ],
            IdentityProvidersStorefrontResource::class,
        );
    }
}
