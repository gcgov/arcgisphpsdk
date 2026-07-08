<?php

namespace gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterMain;

class FeatureProperties extends \gcgov\arcgis\sdk\FeatureProperties {

	public ?int    $objectid          = null;
	public ?int    $assettype         = null;
	public ?string $assetid           = null;
	public ?float  $diameter          = null;
	public ?int    $material          = null;
	public ?int    $designtype        = null;
	public ?int    $installdate       = null;
	public ?int    $lifecyclestatus   = null;
	public ?string $notes             = null;
	public ?float  $measuredlength    = null;
	public ?int    $adddetails        = null;
	public ?int    $inservicedate     = null;
	public ?int    $retireddate       = null;
	public ?int    $ownedby           = null;
	public ?int    $maintby           = null;
	public ?int    $spatialsource     = null;
	public ?int    $spatialconfidence = null;
	public ?string $globalid          = null;
	public ?int    $created_date      = null;
	public ?string $created_user      = null;
	public ?int    $last_edited_date  = null;
	public ?string $last_edited_user  = null;
	public ?float  $SHAPE__Length     = null;

}
