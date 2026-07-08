<?php

namespace gcgov\arcgis\sdk\Response;

use andrewsauder\jsonDeserialize\jsonDeserialize;

class AddAttachment extends jsonDeserialize {

	public ?ResponseError $error = null;

	public ?\gcgov\arcgis\sdk\Response\AddAttachment\AddAttachmentResult $addAttachmentResult = null;


	public function __construct() {
	}

}
