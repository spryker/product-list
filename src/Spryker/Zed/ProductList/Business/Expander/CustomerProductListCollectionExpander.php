<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductList\Business\Expander;

use Generated\Shared\Transfer\CustomerProductListCollectionTransfer;
use Generated\Shared\Transfer\CustomerTransfer;

class CustomerProductListCollectionExpander implements CustomerProductListCollectionExpanderInterface
{
    /**
     * @param list<\Spryker\Zed\ProductListExtension\Dependency\Plugin\CustomerProductListCollectionExpanderPluginInterface> $customerProductListCollectionExpanderPlugins
     */
    public function __construct(protected array $customerProductListCollectionExpanderPlugins)
    {
    }

    public function expandCustomerWithProductListCollection(CustomerTransfer $customerTransfer): CustomerTransfer
    {
        $customerProductListCollectionTransfer = new CustomerProductListCollectionTransfer();

        foreach ($this->customerProductListCollectionExpanderPlugins as $customerProductListCollectionExpanderPlugin) {
            $customerProductListCollectionTransfer = $customerProductListCollectionExpanderPlugin->expand(
                $customerTransfer,
                $customerProductListCollectionTransfer,
            );
        }

        return $customerTransfer->setCustomerProductListCollection(
            $this->removeDuplicateProductListIds($customerProductListCollectionTransfer),
        );
    }

    protected function removeDuplicateProductListIds(
        CustomerProductListCollectionTransfer $customerProductListCollectionTransfer
    ): CustomerProductListCollectionTransfer {
        return $customerProductListCollectionTransfer
            ->setWhitelistIds(array_values(array_unique($customerProductListCollectionTransfer->getWhitelistIds())))
            ->setBlacklistIds(array_values(array_unique($customerProductListCollectionTransfer->getBlacklistIds())));
    }
}
