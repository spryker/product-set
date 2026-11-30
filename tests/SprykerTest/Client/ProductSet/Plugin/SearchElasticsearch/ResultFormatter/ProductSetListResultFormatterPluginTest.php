<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Client\ProductSet\Plugin\SearchElasticsearch\ResultFormatter;

use Codeception\Test\Unit;
use Elastica\Query;
use Elastica\Response;
use Elastica\Result;
use Elastica\ResultSet;
use Generated\Shared\Search\PageIndexMap;
use Generated\Shared\Transfer\ProductSetStorageTransfer;
use Spryker\Client\ProductSet\Plugin\SearchElasticsearch\ResultFormatter\ProductSetListResultFormatterPlugin;
use SprykerTest\Client\ProductSet\ProductSetClientTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group ProductSet
 * @group Plugin
 * @group SearchElasticsearch
 * @group ResultFormatter
 * @group ProductSetListResultFormatterPluginTest
 * Add your own group annotations below this line
 */
class ProductSetListResultFormatterPluginTest extends Unit
{
    protected const int ID_PRODUCT_SET = 1001;

    protected const string PRODUCT_SET_KEY = 'test-product-set-key';

    protected ProductSetClientTester $tester;

    public function testFormatResultMapsDocumentsToProductSetStorageTransfers(): void
    {
        // Arrange
        $resultSet = $this->createResultSet([[
            ProductSetStorageTransfer::ID_PRODUCT_SET => static::ID_PRODUCT_SET,
            ProductSetStorageTransfer::PRODUCT_SET_KEY => static::PRODUCT_SET_KEY,
        ]]);

        // Act
        $productSetStorageTransfers = (new ProductSetListResultFormatterPlugin())->formatResult($resultSet);

        // Assert
        $this->assertCount(1, $productSetStorageTransfers);
        $this->assertSame(static::ID_PRODUCT_SET, $productSetStorageTransfers[0]->getIdProductSet());
        $this->assertSame(static::PRODUCT_SET_KEY, $productSetStorageTransfers[0]->getProductSetKey());
    }

    /**
     * @param array<array<string, mixed>> $searchResultData
     */
    protected function createResultSet(array $searchResultData): ResultSet
    {
        $results = array_map(
            fn (array $data): Result => new Result(['_source' => [PageIndexMap::SEARCH_RESULT_DATA => $data]]),
            $searchResultData,
        );

        return new ResultSet(new Response([]), new Query(), $results);
    }
}
