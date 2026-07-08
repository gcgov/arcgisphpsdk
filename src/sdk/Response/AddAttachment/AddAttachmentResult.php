<?php

namespace gcgov\arcgis\sdk\Response\AddAttachment;

use andrewsauder\jsonDeserialize\jsonDeserialize;

class AddAttachmentResult extends jsonDeserialize {

	public bool                      $success  = true;
	public string                    $globalId = '';
	public int                       $objectId = 0;
	public ?AddAttachmentResultError $error    = null;


	public function __construct() {
	}

}
