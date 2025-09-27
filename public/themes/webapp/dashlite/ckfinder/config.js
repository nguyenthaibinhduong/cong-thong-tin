/*
 Copyright (c) 2007-2019, CKSource - Frederico Knabben. All rights reserved.
 For licensing, see LICENSE.html or https://ckeditor.com/sales/license/ckfinder
 */

var config = {};
var $url = location.origin;
config.filebrowserBrowseUrl = $url + '/themes/webapp/ckfinder/ckfinder.html';
 
config.filebrowserImageBrowseUrl = $url + '/themes/webapp/ckfinder/ckfinder.html?type=Images';
 
config.filebrowserFlashBrowseUrl = $url + '/themes/webapp/ckfinder/ckfinder.html?type=Flash';
 
config.filebrowserUploadUrl = $url + '/themes/webapp/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files';
 
config.filebrowserImageUploadUrl = $url + '/themes/webapp/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images';
 
config.filebrowserFlashUploadUrl = $url + '/themes/webapp/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash';

// Set your configuration options below.

// Examples:
// config.language = 'pl';
// config.skin = 'jquery-mobile';

CKFinder.define( config );
