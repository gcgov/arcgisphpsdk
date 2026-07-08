<?php

namespace gcgov\arcgis\sdk\FeatureServerLayer;

use andrewsauder\jsonDeserialize\jsonDeserialize;

class Domain extends jsonDeserialize {

	public ?string $splitPolicy = null;
	public ?string $name        = null;
	public ?string $description = null;
	public ?string $type        = null;

	/** @var \gcgov\arcgis\sdk\FeatureServerLayer\CodedValue[] $codedValues */
	public ?array  $codedValues = null;
	public ?string $mergePolicy = null;


	public function __construct() {
	}


	public function getCodedValueByName( string $name ): ?CodedValue {
		foreach( $this->codedValues ?? [] as $codedValue ) {
			if( $codedValue->name!==null && strcasecmp( trim( $codedValue->name ), trim( $name ) )===0 ) {
				return $codedValue;
			}
		}
		return null;
	}


	/**
	 * @return string[]
	 */
	public function getCodedValueNames(): array {
		$names = [];
		foreach( $this->codedValues ?? [] as $codedValue ) {
			if( $codedValue->name!==null ) {
				$names[] = $codedValue->name;
			}
		}
		return $names;
	}

}
