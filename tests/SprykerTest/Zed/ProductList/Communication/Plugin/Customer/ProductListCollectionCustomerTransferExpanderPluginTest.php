<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductList\Communication\Plugin\Customer;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CustomerProductListCollectionTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Spryker\Zed\ProductList\Communication\Plugin\Customer\ProductListCollectionCustomerTransferExpanderPlugin;
use Spryker\Zed\ProductList\ProductListDependencyProvider;
use Spryker\Zed\ProductListExtension\Dependency\Plugin\CustomerProductListCollectionExpanderPluginInterface;
use SprykerTest\Zed\ProductList\ProductListCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductList
 * @group Communication
 * @group Plugin
 * @group Customer
 * @group ProductListCollectionCustomerTransferExpanderPluginTest
 * Add your own group annotations below this line
 */
class ProductListCollectionCustomerTransferExpanderPluginTest extends Unit
{
    protected const int ID_WHITELIST_A = 101;

    protected const int ID_WHITELIST_B = 102;

    protected const int ID_WHITELIST_C = 103;

    protected const int ID_BLACKLIST_A = 201;

    protected const int ID_BLACKLIST_B = 202;

    protected const int ID_STALE = 999;

    protected ProductListCommunicationTester $tester;

    public function testExpandTransferDropsStaleIdsWhenNoPluginAddsThem(): void
    {
        // Arrange
        $this->tester->setDependency(ProductListDependencyProvider::PLUGINS_CUSTOMER_PRODUCT_LIST_COLLECTION_EXPANDER, []);
        $customerTransfer = $this->createCustomerWithStaleProductListIds();

        // Act
        $customerTransfer = (new ProductListCollectionCustomerTransferExpanderPlugin())->expandTransfer($customerTransfer);

        // Assert
        $this->assertSame([], $customerTransfer->getCustomerProductListCollectionOrFail()->getWhitelistIds());
        $this->assertSame([], $customerTransfer->getCustomerProductListCollectionOrFail()->getBlacklistIds());
    }

    public function testExpandTransferMergesIdsOfAllPluginsWithoutDuplicates(): void
    {
        // Arrange
        $this->tester->setDependency(ProductListDependencyProvider::PLUGINS_CUSTOMER_PRODUCT_LIST_COLLECTION_EXPANDER, [
            $this->createPlugin([static::ID_WHITELIST_A, static::ID_WHITELIST_B], [static::ID_BLACKLIST_A]),
            $this->createPlugin([static::ID_WHITELIST_A, static::ID_WHITELIST_C], [static::ID_BLACKLIST_A, static::ID_BLACKLIST_B]),
        ]);

        // Act
        $customerTransfer = (new ProductListCollectionCustomerTransferExpanderPlugin())->expandTransfer($this->createCustomerWithStaleProductListIds());

        // Assert
        $this->assertSame([static::ID_WHITELIST_A, static::ID_WHITELIST_B, static::ID_WHITELIST_C], $customerTransfer->getCustomerProductListCollectionOrFail()->getWhitelistIds());
        $this->assertSame([static::ID_BLACKLIST_A, static::ID_BLACKLIST_B], $customerTransfer->getCustomerProductListCollectionOrFail()->getBlacklistIds());
    }

    public function testExpandTransferSetsEmptyCollectionWhenCustomerHasNone(): void
    {
        // Arrange
        $this->tester->setDependency(ProductListDependencyProvider::PLUGINS_CUSTOMER_PRODUCT_LIST_COLLECTION_EXPANDER, []);

        // Act
        $customerTransfer = (new ProductListCollectionCustomerTransferExpanderPlugin())->expandTransfer(new CustomerTransfer());

        // Assert
        $this->assertNotNull($customerTransfer->getCustomerProductListCollection());
        $this->assertSame([], $customerTransfer->getCustomerProductListCollectionOrFail()->getWhitelistIds());
    }

    protected function createCustomerWithStaleProductListIds(): CustomerTransfer
    {
        return (new CustomerTransfer())->setCustomerProductListCollection(
            (new CustomerProductListCollectionTransfer())
                ->setWhitelistIds([static::ID_STALE])
                ->setBlacklistIds([static::ID_STALE]),
        );
    }

    /**
     * @param list<int> $whitelistIds
     * @param list<int> $blacklistIds
     */
    protected function createPlugin(array $whitelistIds, array $blacklistIds): CustomerProductListCollectionExpanderPluginInterface
    {
        return new class ($whitelistIds, $blacklistIds) implements CustomerProductListCollectionExpanderPluginInterface {
            /**
             * @param list<int> $whitelistIds
             * @param list<int> $blacklistIds
             */
            public function __construct(protected array $whitelistIds, protected array $blacklistIds)
            {
            }

            public function expand(
                CustomerTransfer $customerTransfer,
                CustomerProductListCollectionTransfer $customerProductListCollectionTransfer
            ): CustomerProductListCollectionTransfer {
                foreach ($this->whitelistIds as $idWhitelist) {
                    $customerProductListCollectionTransfer->addWhitelistId($idWhitelist);
                }

                foreach ($this->blacklistIds as $idBlacklist) {
                    $customerProductListCollectionTransfer->addBlacklistId($idBlacklist);
                }

                return $customerProductListCollectionTransfer;
            }
        };
    }
}
