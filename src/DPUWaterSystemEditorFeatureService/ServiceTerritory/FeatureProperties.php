<?php

namespace gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceTerritory;

class FeatureProperties extends \gcgov\arcgis\sdk\FeatureProperties {

	public ?int    $objectid         = null;
	public ?string $name             = null;
	public ?string $globalid         = null;
	public ?string $created_user     = null;
	public ?int    $created_date     = null;
	public ?string $last_edited_user = null;
	public ?int    $last_edited_date = null;
	public ?float  $SHAPE__Length    = null;
	public ?float  $SHAPE__Area      = null;

}
