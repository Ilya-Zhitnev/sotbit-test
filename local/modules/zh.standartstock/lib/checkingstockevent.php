<?php

namespace Zh\StandartStock;

use CUser;

class CheckingStockEvent {

    public static function checkOnStock(&$arFields) : bool {
        $idUser = (new CUser())->GetID();
        if ($idUser != 0) {
            $service = new ModifyStockService((int)$arFields["PRODUCT_ID"], (int)$idUser, (float)$arFields["QUANTITY"]);
            return $service->check();
        }

        return false;
    }

}