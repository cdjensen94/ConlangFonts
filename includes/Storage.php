<?php
namespace MediaWiki\Extension\ConlangFonts;

use MediaWiki\MediaWikiServices;

class Storage {
    public static function getAllFonts() {
        $dbr = MediaWikiServices::getInstance()->getDBLoadBalancer()->getConnection( DB_REPLICA );
        return $dbr->select( 'conlangfonts', '*' );
    }

    public static function getFontByLang( $lang ) {
        $dbr = MediaWikiServices::getInstance()->getDBLoadBalancer()->getConnection( DB_REPLICA );
        return $dbr->selectRow( 'conlangfonts', '*', [ 'cf_langname' => $lang ] );
    }

    public static function addFont( $langname, $htmlclass, $fontfile, $mimetype, $userid ) {
        $dbw = MediaWikiServices::getInstance()->getDBLoadBalancer()->getConnection( DB_PRIMARY );
        $dbw->insert( 'conlangfonts', [
            'cf_langname'    => $langname,
            'cf_htmlclass'   => $htmlclass,
            'cf_fontfile'    => $fontfile,
            'cf_mimetype'    => $mimetype,
            'cf_uploaded_by' => $userid,
            'cf_uploaded_at' => wfTimestampNow(),
        ] );
    }
    public static function getFontById( $id ) {
        $dbr = \MediaWiki\MediaWikiServices::getInstance()->getDBLoadBalancer()->getConnection( DB_REPLICA );
        return $dbr->selectRow(
            'conlangfonts',
            '*',
            [ 'cf_id' => $id ],
            __METHOD__
        );
    }

    public static function deleteFont( $id ) {
        $dbw = \MediaWiki\MediaWikiServices::getInstance()->getDBLoadBalancer()->getConnection( DB_PRIMARY );
        $dbw->delete(
            'conlangfonts',
            [ 'cf_id' => $id ],
            __METHOD__
        );
    }

}
