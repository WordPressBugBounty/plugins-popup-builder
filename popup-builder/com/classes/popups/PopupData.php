<?php
namespace sgpb;

class PopupData
{
        private static $popupData = array();

        private function __construct()
        {
        }

        public static function getPopupDataById($popupId, $saveMode = '')
        {
                if (!is_array(self::$popupData)) {
                        self::$popupData = [];
                }

                if (!is_scalar($popupId) || empty($popupId)) {
                        return null;
                }

                $cacheKey = $popupId . $saveMode;

                if (!array_key_exists($cacheKey, self::$popupData)) {
                        self::$popupData[$cacheKey] = SGPopup::getSavedData($popupId, $saveMode);
                }

                return self::$popupData[$cacheKey];
        }
}