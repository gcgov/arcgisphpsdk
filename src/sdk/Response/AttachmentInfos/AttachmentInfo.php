<?php

namespace gcgov\arcgis\sdk\Response\AttachmentInfos;

use andrewsauder\jsonDeserialize\jsonDeserialize;

class AttachmentInfo extends jsonDeserialize {

	public ?int    $id             = null;
	public ?string $globalId       = null;
	public ?string $parentGlobalId = null;
	public ?string $name           = null;
	public ?string $contentType    = null;
	public ?int    $size           = null;
	public ?string $keywords       = null;


	public function __construct() {
	}

}
