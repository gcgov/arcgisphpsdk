<?php

namespace gcgov\arcgis\sdk\Response\AddAttachment;

use andrewsauder\jsonDeserialize\jsonDeserialize;

class AddAttachmentResultError extends jsonDeserialize {

	public ?int    $code        = null;
	public ?string $description = null;


	public function __construct() {
	}

}
