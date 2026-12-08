<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductList;

use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;
use Spryker\Zed\ProductList\Dependency\Facade\ProductListToMessengerFacadeBridge;
use Spryker\Zed\ProductList\Dependency\Facade\ProductListToProductFacadeBridge;
use Spryker\Zed\ProductList\Dependency\Service\ProductListToUtilTextServiceBridge;

/**
 * @method \Spryker\Zed\ProductList\ProductListConfig getConfig()
 */
class ProductListDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const SERVICE_UTIL_TEXT = 'SERVICE_UTIL_TEXT';

    /**
     * @var string
     */
    public const FACADE_MESSENGER = 'FACADE_MESSENGER';

    /**
     * @var string
     */
    public const FACADE_PRODUCT = 'FACADE_PRODUCT';

    /**
     * @var string
     */
    public const PLUGINS_PRODUCT_LIST_PRE_CREATE = 'PLUGINS_PRODUCT_LIST_PRE_CREATE';

    /**
     * @var string
     */
    public const PLUGINS_PRODUCT_LIST_PRE_UPDATE = 'PLUGINS_PRODUCT_LIST_PRE_UPDATE';

    /**
     * @var string
     */
    public const PLUGINS_PRODUCT_LIST_DELETE_PRE_CHECK = 'PLUGINS_PRODUCT_LIST_DELETE_PRE_CHECK';

    public const string PLUGINS_CUSTOMER_PRODUCT_LIST_COLLECTION_EXPANDER = 'PLUGINS_CUSTOMER_PRODUCT_LIST_COLLECTION_EXPANDER';

    public function providePersistenceLayerDependencies(Container $container): Container
    {
        $container = parent::providePersistenceLayerDependencies($container);

        return $container;
    }

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);
        $container = $this->addUtilTextService($container);
        $container = $this->addMessengerFacade($container);
        $container = $this->addProductListPreCreatePlugins($container);
        $container = $this->addProductListPreUpdatePlugins($container);
        $container = $this->addProductListDeletePreCheckPlugins($container);
        $container = $this->addProductFacade($container);
        $container = $this->addCustomerProductListCollectionExpanderPlugins($container);

        return $container;
    }

    protected function addUtilTextService(Container $container): Container
    {
        $container->set(static::SERVICE_UTIL_TEXT, function (Container $container) {
            return new ProductListToUtilTextServiceBridge($container->getLocator()->utilText()->service());
        });

        return $container;
    }

    protected function addMessengerFacade(Container $container): Container
    {
        $container->set(static::FACADE_MESSENGER, function (Container $container) {
            return new ProductListToMessengerFacadeBridge($container->getLocator()->messenger()->facade());
        });

        return $container;
    }

    protected function addProductFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRODUCT, function (Container $container) {
            return new ProductListToProductFacadeBridge($container->getLocator()->product()->facade());
        });

        return $container;
    }

    protected function addProductListPreCreatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRODUCT_LIST_PRE_CREATE, function (Container $container) {
            return $this->getProductListPreCreatePlugins();
        });

        return $container;
    }

    protected function addProductListPreUpdatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRODUCT_LIST_PRE_UPDATE, function (Container $container) {
            return $this->getProductListPreUpdatePlugins();
        });

        return $container;
    }

    protected function addProductListDeletePreCheckPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRODUCT_LIST_DELETE_PRE_CHECK, function (Container $container) {
            return $this->getProductListDeletePreCheckPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\ProductListExtension\Dependency\Plugin\ProductListPreCreatePluginInterface>
     */
    protected function getProductListPreCreatePlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\ProductListExtension\Dependency\Plugin\ProductListPreUpdatePluginInterface>
     */
    protected function getProductListPreUpdatePlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\ProductListExtension\Dependency\Plugin\ProductListDeletePreCheckPluginInterface>
     */
    protected function getProductListDeletePreCheckPlugins(): array
    {
        return [];
    }

    protected function addCustomerProductListCollectionExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_CUSTOMER_PRODUCT_LIST_COLLECTION_EXPANDER, function (): array {
            return $this->getCustomerProductListCollectionExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\ProductListExtension\Dependency\Plugin\CustomerProductListCollectionExpanderPluginInterface>
     */
    protected function getCustomerProductListCollectionExpanderPlugins(): array
    {
        return [];
    }
}
