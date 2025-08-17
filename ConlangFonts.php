<?php
if ( function_exists( 'wfLoadExtension' ) ) {
    wfLoadExtension( 'ConlangFonts' );
    // Keep i18n globals so mergeMessageFileList.php doesn't break
    $wgMessagesDirs['ConlangFonts'] = __DIR__ . '/i18n';
    return true;
} else {
    die( 'This version of the ConlangFonts extension requires MediaWiki 1.25+' );
}
