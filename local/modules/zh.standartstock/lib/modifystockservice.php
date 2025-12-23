<?php

namespace Zh\StandartStock;

use Sotbit\Multibasket\Entity\MBasketTable;
use Bitrix\Iblock\Elements\ElementCatalogTable;
use Bitrix\Iblock\Elements\ElementOffersTable;
use Bitrix\Catalog\StoreTable;
use Bitrix\Catalog\StoreProductTable;

class ModifyStockService
{

    private int $productId;
    private int $userId;

    private float $quantity;

    public function __construct(int $productId, int $userId, float $quantity)
    {
        $this->productId = $productId;
        $this->quantity = $quantity;
        $this->userId = $userId;
    }

    private function getCurrentMultiBasket(): int|bool
    {
        $res = MBasketTable::getList([
            "select" => ["STORE_ID"],
            "filter" => ["FUSER_ID" => $this->getUserId(), "CURRENT_BASKET" => true],
        ])->fetchObject();

        if (!$res || !$res->getStoreId()) {
            return false;
        }

        return (int)$res->getStoreId();
    }

    private function getStandartStock(): int|bool
    {
        $offer = ElementOffersTable::getList([
            "select" => ["STANDART_STOCK"],
            "filter" => ["ID" => $this->getProductId()],
        ])->fetchObject();


        if (!$offer || !$offer->getStandartStock()) {
            return false;
        }

        $standartStock = (int)$offer->getStandartStock();

        $store = StoreTable::getList([
            'filter' => ['=ID' => $standartStock],
            'select' => ['ID'],
            'limit' => 1
        ])->fetch();

        return $store ? $standartStock : false;
    }

    private function getProductId(): int
    {
        return $this->productId;
    }

    private function getUserId(): int
    {
        return $this->userId;
    }

    private function getQuantity(): float
    {
        return $this->quantity;
    }

    function getQuantityOnStore($storeId)
    {
        $storeProduct = StoreProductTable::getList([
            'filter' => [
                '=PRODUCT_ID' => $this->getProductId(),
                '=STORE_ID' => $storeId,
                '<=AMOUNT' => $this->getQuantity()
            ],
            'select' => ['ID', 'AMOUNT']
        ])->fetch();

        return $storeProduct ? $storeProduct['AMOUNT'] : 0;
    }


    public function check(): bool
    {
        $currentStock = $this->getCurrentMultiBasket();
        $standartStock = $this->getStandartStock();

        $stockId = 0;

        if ($currentStock && $this->getQuantityOnStore($currentStock) >= $this->getQuantity()) {
            $stockId = $currentStock;
        }
        else if ($standartStock && $this->getQuantityOnStore($standartStock) >= $this->getQuantity()) {
            $stockId = $standartStock;
        }

        if ($stockId > 0) {
            return true;
        }
        else {
            return false;
        }
    }

}