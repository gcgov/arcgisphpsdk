<?php

namespace gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterPumpStationBoundary;

class FeatureProperties extends \gcgov\arcgis\sdk\FeatureProperties {

	public ?int    $objectid          = null;
	public ?int    $assettype         = null;
	public ?string $assetid           = null;
	public ?string $name              = null;
	public ?int    $installdate       = null;
	public ?int    $lifecyclestatus   = null;
	public ?int    $inservicedate     = null;
	public ?int    $retireddate       = null;
	public ?string $notes             = null;
	public ?int    $spatialsource     = null;
	public ?int    $spatialconfidence = null;
	public ?string $globalid          = null;
	public ?int    $created_date      = null;
	public ?string $created_user      = null;
	public ?int    $last_edited_date  = null;
	public ?string $last_edited_user  = null;
	public ?float  $SHAPE__Length     = null;
	public ?float  $SHAPE__Area       = null;

}
