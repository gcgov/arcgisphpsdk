<?php

namespace gcgov\arcgis\DPUWaterSystemEditorFeatureService\HydrantRelate;

class FeatureProperties extends \gcgov\arcgis\sdk\FeatureProperties {

	public ?int    $objectid         = null;
	public ?string $notes            = null;
	public ?string $assetguid        = null;
	public ?string $globalid         = null;
	public ?string $created_user     = null;
	public ?int    $created_date     = null;
	public ?string $last_edited_user = null;
	public ?int    $last_edited_date = null;

}
