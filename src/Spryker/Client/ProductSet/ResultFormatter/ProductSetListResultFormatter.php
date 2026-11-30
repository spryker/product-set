<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductSet\ResultFormatter;

use Generated\Shared\Search\PageIndexMap;
use Spryker\Client\ProductSet\Mapper\ProductSetStorageMapperInterface;

class ProductSetListResultFormatter implements ProductSetListResultFormatterInterface
{
    public function __construct(protected ProductSetStorageMapperInterface $productSetStorageMapper)
    {
    }

    /**
     * @param array<array<string, mixed>> $documentSources
     *
     * @return array<\Generated\Shared\Transfer\ProductSetStorageTransfer>
     */
    public function formatProductSetList(array $documentSources): array
    {
        $productSetStorageTransfers = [];

        foreach ($documentSources as $documentSource) {
            $productSetStorageTransfers[] = $this->productSetStorageMapper->mapDataToTransfer(
                $documentSource[PageIndexMap::SEARCH_RESULT_DATA],
            );
        }

        return $productSetStorageTransfers;
    }
}
