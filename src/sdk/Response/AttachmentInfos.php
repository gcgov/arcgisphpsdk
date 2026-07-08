<?php

namespace gcgov\arcgis\sdk\Response;

use andrewsauder\jsonDeserialize\jsonDeserialize;

class AttachmentInfos extends jsonDeserialize {

	public ?ResponseError $error = null;

	/** @var ?\gcgov\arcgis\sdk\Response\AttachmentInfos\AttachmentInfo[] $attachmentInfos */
	public ?array $attachmentInfos = null;


	public function __construct() {
	}

}
