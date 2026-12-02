/**
 * @license Copyright (c) 2003-2016, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see LICENSE.md or http://ckeditor.com/license
 */

CKEDITOR.editorConfig = function (config) {
    config.filebrowserBrowseUrl = '../../../elfinder/ckeditor';

    // Compact, admin-friendly toolbar (2 rows max)
    config.toolbar = [
        ['Source', 'Maximize', '-', 'Undo', 'Redo', '-', 'Bold', 'Italic', 'Underline', 'Strike', '-', 'Format', 'Font', 'FontSize', '-', 'TextColor', 'BGColor'],
        ['Link', 'Unlink', '-', 'Image', 'Table', 'HorizontalRule', 'Youtube', 'wenzgmap', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'NumberedList', 'BulletedList', 'Outdent', 'Indent', '-', 'Blockquote', 'btgrid', 'RemoveFormat']
    ];

    // Shared editor presentation
    config.height = 340;
    config.resize_enabled = false;
    config.removePlugins = 'elementspath';
    config.toolbarCanCollapse = false;
    config.contentsCss = [
        CKEDITOR.basePath + 'contents.css',
        CKEDITOR.basePath + '../../css/editor-content.css'
    ];

    // Remove buttons that are not part of this admin's workflow
    config.removeButtons = 'Subscript,Superscript,Flash,Smiley,PageBreak,BidiRtl,BidiLtr,Scayt,SpecialChar,ShowBlocks,Cut,Copy,Templates,Paste,PasteText,PasteFromWord,Anchor,CreateDiv,Print,Preview,Find,Replace,SelectAll,About';

    config.font_names =
        'Arial/Arial, Helvetica, sans-serif;' +
        'Times New Roman/Times New Roman, Times, serif;' +
        'Verdana';

    config.font_names = 'Arial;Times New Roman;Verdana;Nepali';
};
