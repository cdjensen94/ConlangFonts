<?php
namespace MediaWiki\Extension\ConlangFonts;

use OutputPage;
use Skin;

class FontManager {
    public static function onBeforePageDisplay( OutputPage $out, Skin $skin ) {
        $fonts = Storage::getAllFonts();
        $css = '';
        foreach ( $fonts as $font ) {
            $css .= "@font-face {
                font-family: '{$font->cf_langname}';
                src: url('/extensions/ConlangFonts/fonts/{$font->cf_fontfile}') format('woff2');
            }
            .conlang-{$font->cf_htmlclass} {
                font-family: '{$font->cf_langname}', sans-serif;
            }\n";
        }
        if ( $css ) {
            $out->addInlineStyle( $css );
        }
        return true;
    }
}
