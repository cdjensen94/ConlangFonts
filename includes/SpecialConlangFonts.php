<?php
namespace MediaWiki\Extension\ConlangFonts;

use SpecialPage;
use HTMLForm;
use MediaWiki\MediaWikiServices;

class SpecialConlangFonts extends SpecialPage {
    public function __construct() {
        parent::__construct( 'ConlangFonts', 'manageconlangfonts' );
    }
    public function getDescription() {
        return $this->msg( 'conlangfonts' );
    }

    public function getGroupName() {
        return 'conlangfonts';
    }
    public function execute( $par ) {
        $this->checkPermissions();
        $this->setHeaders();

        $request = $this->getRequest();
        $output = $this->getOutput();

        $formDescriptor = [
            'fontfile' => [
                'label-message' => 'conlangfonts-fontfile',
                'type' => 'file',
                'required' => true,
            ],
            'langname' => [
                'label-message' => 'conlangfonts-langname',
                'type' => 'text',
                'required' => true,
            ],
            'htmlclass' => [
                'label-message' => 'conlangfonts-htmlclass',
                'type' => 'text',
                'required' => false,
            ],
        ];


        $htmlForm = HTMLForm::factory( 'ooui', $formDescriptor, $this->getContext() );
        $htmlForm->setSubmitText( 'Upload Font' );
        $htmlForm->setSubmitCallback( [ $this, 'onSubmit' ] );
        $htmlForm->show();



        // Show current fonts table
        $fonts = Storage::getAllFonts();
        if ( $fonts->numRows() ) {
            $output->addHTML('<h2>Uploaded Fonts</h2>
            <table class="wikitable">
                <tr>
                    <th>Lang Name</th>
                    <th>Class</th>
                    <th>Font file</th>
                    <th>Preview</th>
                    <th>Actions</th>
                </tr>');
            foreach ( $fonts as $font ) {
                $output->addHTML(
                    "<tr>
                        <td>{$font->cf_langname}</td>
                        <td>{$font->cf_htmlclass}</td>
                        <td>{$font->cf_fontfile}</td>
                        <td>
                            <span class=\"conlang-{$font->cf_htmlclass}\">The quick brown fox!</span>
                        </td>
                        <td>
                            <a href=\"" . $this->getPageTitle()->getLocalURL( [ 'delete' => $font->cf_id ] ) . "\" onclick=\"return confirm('Delete this font?');\">Delete</a>
                        </td>
                    </tr>"
                );
            }
            $output->addHTML('</table>');
        }

        $deleteId = $request->getInt( 'delete', 0 );
        if ( $deleteId && $this->getUser()->isAllowed( 'manageconlangfonts' ) ) {
            $this->deleteFontById( $deleteId );
            $output->addHTML('<div class="successbox">Font deleted.</div>');
        }
    }

    public function onSubmit( $formData ) {
        $user = $this->getUser();
        $fileInfo = $formData['fontfile'];

        // Fallback: if empty, check $_FILES
        if ( !is_array($fileInfo) || empty($fileInfo['tmp_name']) ) {
            $fileInfo = $_FILES['wpfontfile'] ?? null;
            if ( !$fileInfo || empty($fileInfo['tmp_name']) ) {
                return 'No font file uploaded or upload failed (fallback to $_FILES).';
            }
        }

        if ( !is_uploaded_file($fileInfo['tmp_name']) ) {
            return 'Upload failed: not an uploaded file.';
        }

        if ( $fileInfo['error'] !== UPLOAD_ERR_OK ) {
            return 'Font upload failed with error code: ' . $fileInfo['error'];
        }

        $langname = trim( $formData['langname'] );
        $htmlclass = trim( $formData['htmlclass'] ) ?: strtolower( preg_replace( '/\W/', '', $langname ) );

        $allowedTypes = [
            'font/ttf',
            'application/x-font-ttf',
            'application/font-sfnt',
            'application/octet-stream',
            'font/woff2',
            'application/font-woff2',
            'application/x-font-woff2',
            'application/font-woff',
            'font/woff'
        ];
        $allowedExtensions = [ 'ttf', 'woff2', 'woff' ];
        $ext = strtolower( pathinfo( $fileInfo['name'], PATHINFO_EXTENSION ) );

        if (
            !in_array( $fileInfo['type'], $allowedTypes ) &&
            !in_array( $ext, $allowedExtensions )
        ) {
            return "Invalid font type or extension! Got MIME type: " . htmlspecialchars($fileInfo['type']) .
                " and extension: " . htmlspecialchars($ext);
        }
        $filename = strtolower( preg_replace( '/\W/', '', $langname ) ) . '_' . time() . '.' . pathinfo( $fileInfo['name'], PATHINFO_EXTENSION );
        $dest = dirname( __DIR__ ) . '/fonts/' . $filename;
        if ( !move_uploaded_file( $fileInfo['tmp_name'], $dest ) ) {
            return 'Could not move font file!';
        }

        Storage::addFont( $langname, $htmlclass, $filename, $fileInfo['type'], $user->getId() );
        return true;
    }

    private function deleteFontById( $id ) {
        $font = Storage::getFontById( $id );
        if ( $font ) {
            $filepath = dirname( __DIR__ ) . '/fonts/' . $font->cf_fontfile;
            if ( file_exists( $filepath ) ) {
                unlink( $filepath );
            }
            Storage::deleteFont( $id );
        }
    }
}
