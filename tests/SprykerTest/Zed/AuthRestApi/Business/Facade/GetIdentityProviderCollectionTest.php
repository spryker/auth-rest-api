<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\AuthRestApi\Business\Facade;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\IdentityProviderConditionsTransfer;
use Generated\Shared\Transfer\IdentityProviderCriteriaTransfer;
use Generated\Shared\Transfer\IdentityProviderTransfer;
use SprykerTest\Zed\AuthRestApi\AuthRestApiBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group AuthRestApi
 * @group Business
 * @group Facade
 * @group GetIdentityProviderCollectionTest
 * Add your own group annotations below this line
 */
class GetIdentityProviderCollectionTest extends Unit
{
    protected AuthRestApiBusinessTester $tester;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->haveCustomerIdentityProviderPlugins([
            $this->tester->createCustomerIdentityProviderPlugin([$this->tester->createIdentityProviderTransfer('keycloak')]),
            $this->tester->createCustomerIdentityProviderPlugin([
                $this->tester->createIdentityProviderTransfer('entra'),
                $this->tester->createIdentityProviderTransfer('google'),
            ]),
        ]);
    }

    public function testGivenNoPluginWhenGettingTheCollectionThenItIsEmpty(): void
    {
        // Arrange
        $this->tester->haveCustomerIdentityProviderPlugins([]);

        // Act
        $identityProviderCollectionTransfer = $this->tester->getFacade()->getIdentityProviderCollection(new IdentityProviderCriteriaTransfer());

        // Assert
        $this->assertCount(0, $identityProviderCollectionTransfer->getIdentityProviders());
    }

    public function testGivenTwoPluginsWhenGettingTheCollectionThenTheProvidersOfBothAreReturnedInPluginOrder(): void
    {
        // Act
        $identityProviderCollectionTransfer = $this->tester->getFacade()->getIdentityProviderCollection(new IdentityProviderCriteriaTransfer());

        // Assert
        $this->assertSame(['keycloak', 'entra', 'google'], $this->getNames($identityProviderCollectionTransfer->getIdentityProviders()));
    }

    public function testGivenAPluginListWithStringKeysWhenGettingTheCollectionThenItsProvidersAreReturned(): void
    {
        // Arrange
        $this->tester->haveCustomerIdentityProviderPlugins([
            $this->tester->createCustomerIdentityProviderPlugin(['keycloak' => $this->tester->createIdentityProviderTransfer('keycloak')]),
        ]);

        // Act
        $identityProviderCollectionTransfer = $this->tester->getFacade()->getIdentityProviderCollection(new IdentityProviderCriteriaTransfer());

        // Assert
        $this->assertSame(['keycloak'], $this->getNames($identityProviderCollectionTransfer->getIdentityProviders()));
    }

    public function testGivenANameWhenGettingTheCollectionThenOnlyThatProviderIsReturned(): void
    {
        // Arrange
        $identityProviderCriteriaTransfer = (new IdentityProviderCriteriaTransfer())
            ->setIdentityProviderConditions((new IdentityProviderConditionsTransfer())->addName('entra'));

        // Act
        $identityProviderCollectionTransfer = $this->tester->getFacade()->getIdentityProviderCollection($identityProviderCriteriaTransfer);

        // Assert
        $this->assertSame(['entra'], $this->getNames($identityProviderCollectionTransfer->getIdentityProviders()));
    }

    /**
     * @param \ArrayObject<int, \Generated\Shared\Transfer\IdentityProviderTransfer> $identityProviderTransfers
     *
     * @return list<string|null>
     */
    protected function getNames(ArrayObject $identityProviderTransfers): array
    {
        return array_values(array_map(
            static fn (IdentityProviderTransfer $identityProviderTransfer): ?string => $identityProviderTransfer->getName(),
            $identityProviderTransfers->getArrayCopy(),
        ));
    }
}
