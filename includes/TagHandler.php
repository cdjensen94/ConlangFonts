<?php
namespace MediaWiki\Extension\ConlangFonts;

class TagHandler {
    public static function onParserFirstCallInit( $parser ) {
        $parser->setHook( 'conlang', [ self::class, 'renderConlangTag' ] );
    }

    public static function renderConlangTag( $input, $args, $parser, $frame ) {
        $lang = $args['lang'] ?? '';
        if ( !$lang ) {
            return '<span style="color:red;">Missing lang param!</span>';
        }
        $font = Storage::getFontByLang( $lang );
        if ( !$font ) {
            return "<span style='color:gray;'>Unknown conlang font: $lang</span>";
        }
        $class = $font->cf_htmlclass;
        return "<span class=\"conlang-{$class}\">$input</span>";
    }
}
