<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductList\Business;

use Codeception\Test\Unit;
use Spryker\Zed\Kernel\Container;
use Spryker\Zed\ProductList\ProductListDependencyProvider;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductList
 * @group Business
 * @group ProductListDependencyProviderTest
 * Add your own group annotations below this line
 */
class ProductListDependencyProviderTest extends Unit
{
    public function testProvideBusinessLayerDependenciesRegistersAnEmptyCustomerProductListCollectionExpanderPluginStack(): void
    {
        // Act
        $container = (new ProductListDependencyProvider())->provideBusinessLayerDependencies(new Container());

        // Assert
        $this->assertTrue($container->has(ProductListDependencyProvider::PLUGINS_CUSTOMER_PRODUCT_LIST_COLLECTION_EXPANDER));
        $this->assertSame([], $container->get(ProductListDependencyProvider::PLUGINS_CUSTOMER_PRODUCT_LIST_COLLECTION_EXPANDER));
    }
}
