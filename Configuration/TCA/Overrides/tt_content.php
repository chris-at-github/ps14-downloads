<?php

declare(strict_types=1);

use Ps14\Foundation\Service\TcaService;

defined('TYPO3') or die();

(static function (): void {
    // -----------------------------------------------------------------------------------------------------------------
    // Dateilinks (uploads): Formular wie die foundation-Elemente, Einleitungstext mit RTE, Dateien im eigenen Tab
    $GLOBALS['TCA']['tt_content']['types']['uploads']['showitem'] = TcaService::getShowitem(
        ['general', 'media', 'appearance', 'language', 'access', 'categories', 'notes', 'extended'],
        [
            'media' => [
                'label' => 'core.form.tabs:media',
                'fields' => '--palette--;;uploads, --palette--;;uploadslayout,',
            ],
        ]
    );

    $GLOBALS['TCA']['tt_content']['types']['uploads']['columnsOverrides']['bodytext']['config']['enableRichtext'] = true;
    $GLOBALS['TCA']['tt_content']['types']['uploads']['columnsOverrides']['bodytext']['config']['richtextConfiguration'] = 'ps14Default';
})();
