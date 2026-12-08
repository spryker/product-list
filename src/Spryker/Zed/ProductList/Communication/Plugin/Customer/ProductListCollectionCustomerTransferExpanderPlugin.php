<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductList\Communication\Plugin\Customer;

use Generated\Shared\Transfer\CustomerTransfer;
use Spryker\Zed\Customer\Dependency\Plugin\CustomerTransferExpanderPluginInterface;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;

/**
 * Register it after the plugins that set `CustomerTransfer.companyUserTransfer`, because the
 * {@link \Spryker\Zed\ProductListExtension\Dependency\Plugin\CustomerProductListCollectionExpanderPluginInterface} plugins read it.
 *
 * @method \Spryker\Zed\ProductList\Business\ProductListFacadeInterface getFacade()
 * @method \Spryker\Zed\ProductList\Business\ProductListBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\ProductList\ProductListConfig getConfig()
 */
class ProductListCollectionCustomerTransferExpanderPlugin extends AbstractPlugin implements CustomerTransferExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Rebuilds `CustomerTransfer.customerProductListCollection` from the stack of {@link \Spryker\Zed\ProductListExtension\Dependency\Plugin\CustomerProductListCollectionExpanderPluginInterface} plugins.
     * - Starts from an empty collection and replaces the collection already on the customer, including one set by an earlier customer transfer expander plugin.
     * - Sets the collection on every call, also when no plugin adds an ID.
     * - Removes duplicate product list IDs.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\CustomerTransfer $customerTransfer
     *
     * @return \Generated\Shared\Transfer\CustomerTransfer
     */
    public function expandTransfer(CustomerTransfer $customerTransfer): CustomerTransfer
    {
        return $this->getBusinessFactory()
            ->createCustomerProductListCollectionExpander()
            ->expandCustomerWithProductListCollection($customerTransfer);
    }
}
