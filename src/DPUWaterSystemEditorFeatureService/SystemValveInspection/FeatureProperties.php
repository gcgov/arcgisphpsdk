<?php

namespace gcgov\arcgis\DPUWaterSystemEditorFeatureService\SystemValveInspection;

class FeatureProperties extends \gcgov\arcgis\sdk\FeatureProperties {

	public ?int    $objectid         = null;
	public ?int    $paved            = null;
	public ?int    $gsurface         = null;
	public ?float  $fintorque        = null;
	public ?float  $depthtonut       = null;
	public ?float  $turns            = null;
	public ?string $operator         = null;
	public ?int    $stem             = null;
	public ?int    $package          = null;
	public ?int    $gears            = null;
	public ?int    $lube             = null;
	public ?int    $other            = null;
	public ?string $notes            = null;
	public ?int    $insdate          = null;
	public ?string $assetguid        = null;
	public ?string $globalid         = null;
	public ?string $created_user     = null;
	public ?int    $created_date     = null;
	public ?string $last_edited_user = null;
	public ?int    $last_edited_date = null;

}
