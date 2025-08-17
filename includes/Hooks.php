<?php

namespace MediaWiki\Extension\ConlangFonts;

class Hooks {
    public static function onLoadExtensionSchemaUpdates( $updater ) {
        $updater->addExtensionTable( 'conlangfonts', __DIR__ . '/sql/tables-generated.sql' );
        return true;
    }
}
