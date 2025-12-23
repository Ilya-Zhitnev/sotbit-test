<?php

use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class zh_standartstock extends CModule
{
    function __construct()
    {
        $arModuleVersion = array();
        include(__DIR__ . "/version.php");

        $this->MODULE_ID = 'zh.standartstock';
        $this->MODULE_VERSION = $arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        $this->MODULE_NAME = Loc::getMessage("ZH_STANDART_STOCK_MODULE_NAME");
        $this->MODULE_DESCRIPTION = Loc::getMessage("ZH_STANDART_STOCK_MODULE_DESC");

        $this->PARTNER_NAME = Loc::getMessage("ZH_STANDART_STOCK_PARTNER_NAME");
        $this->PARTNER_URI = Loc::getMessage("ZH_STANDART_STOCK_PARTNER_URI");
    }

    public function GetPath($notDocumentRoot = false)
    {
        if ($notDocumentRoot)
            return str_ireplace($_SERVER["DOCUMENT_ROOT"], '', dirname(__DIR__));
        else
            return dirname(__DIR__);
    }

    function InstallDB()
    {
        return true;
    }

    function UnInstallDB()
    {
        return true;
    }

    function InstallEvents()
    {
        $eventManager = \Bitrix\Main\EventManager::getInstance();

        $eventManager->registerEventHandler(
            'sale',
            'OnBeforeBasketAdd',
            $this->MODULE_ID,
            '\Zh\StandartStock\CheckingStockEvent',
            'checkOnStock'
        );

    }

    function UnInstallEvents()
    {
        $eventManager = \Bitrix\Main\EventManager::getInstance();

        $eventManager->unRegisterEventHandler(
            'sale',
            'OnBeforeBasketAdd',
            $this->MODULE_ID,
            '\Zh\StandartStock\CheckingStockEvent',
            'checkOnStock'
        );
    }

    function InstallFiles()
    {
        return true;
    }

    function UnInstallFiles()
    {
        return true;
    }

    function DoInstall()
    {
        $this->InstallDB();
        $this->InstallEvents();
        $this->InstallFiles();

        \Bitrix\Main\ModuleManager::registerModule($this->MODULE_ID);
    }

    function DoUninstall()
    {
        \Bitrix\Main\ModuleManager::unRegisterModule($this->MODULE_ID);

        $this->UnInstallEvents();
        $this->UnInstallFiles();
        $this->UnInstallDB();
    }
}

?>