<?php

namespace gcgov\arcgis\DPUWaterSystemEditorFeatureService\HydrantMaintenanceInspection;

class FeatureProperties extends \gcgov\arcgis\sdk\FeatureProperties {

	public ?int    $objectid         = null;
	public ?float  $pressure         = null;
	public ?string $inspector        = null;
	public ?int    $chains           = null;
	public ?int    $paint            = null;
	public ?int    $marker           = null;
	public ?int    $oil              = null;
	public ?int    $stamped          = null;
	public ?int    $greased          = null;
	public ?int    $drain            = null;
	public ?string $notes            = null;
	public ?int    $insdate          = null;
	public ?float  $flowduration     = null;
	public ?float  $flowrate         = null;
	public ?string $assetguid        = null;
	public ?string $globalid         = null;
	public ?string $created_user     = null;
	public ?int    $created_date     = null;
	public ?string $last_edited_user = null;
	public ?int    $last_edited_date = null;

}
