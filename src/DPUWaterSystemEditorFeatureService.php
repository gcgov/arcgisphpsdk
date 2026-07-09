<?php

namespace gcgov\arcgis;

use gcgov\arcgis\sdk\FeatureService;

class DPUWaterSystemEditorFeatureService extends FeatureService {

	public const LAYER_SERVICE_CONNECTION             = 501012;
	public const LAYER_SERVICE_METER                  = 501010;
	public const LAYER_SYSTEM_METER                   = 501013;
	public const LAYER_FIRE_HYDRANT                   = 501007;
	public const LAYER_SYSTEM_VALVE                   = 501002;
	public const LAYER_SERVICE_VALVE                  = 501006;
	public const LAYER_BACKFLOW                       = 505003;
	public const LAYER_FLOW_VALVE                     = 501001;
	public const LAYER_PRESSURE_VALVE                 = 501003;
	public const LAYER_PUMP                           = 501005;
	public const LAYER_STORAGE                        = 501020;
	public const LAYER_SUPPLY                         = 501015;
	public const LAYER_STATION                        = 501004;
	public const LAYER_FLUSHING_AND_BLOW_OFF          = 501009;
	public const LAYER_SERVICE                        = 515002;
	public const LAYER_WATER_MAIN                     = 515001;
	public const LAYER_PIPE_CASING                    = 905001;
	public const LAYER_WATER_PUMP_STATION_BOUNDARY    = 910505;
	public const LAYER_WATER_STORAGE_BOUNDARY         = 910503;
	public const LAYER_WATER_SUPPLY_BOUNDARY          = 910507;
	public const LAYER_SERVICE_TERRITORY              = 920;
	public const TABLE_HYDRANT_MAINTENANCE_INSPECTION = 5010070;
	public const TABLE_SYSTEM_VALVE_INSPECTION        = 5010020;
	public const TABLE_METER_RELATE                   = 5010100;
	public const TABLE_BACKFLOW_INSPECTION            = 5050030;
	public const TABLE_HYDRANT_RELATE                 = 5010071;

	/** DEVELOPMENT_DPU_Water_System_Editor publishes the same layers and tables with re-sequenced ids */
	private const DEVELOPMENT_LAYER_IDS = [
		self::LAYER_SERVICE_CONNECTION             => 20,
		self::LAYER_SERVICE_METER                  => 19,
		self::LAYER_SYSTEM_METER                   => 18,
		self::LAYER_FIRE_HYDRANT                   => 17,
		self::LAYER_SYSTEM_VALVE                   => 16,
		self::LAYER_SERVICE_VALVE                  => 15,
		self::LAYER_BACKFLOW                       => 14,
		self::LAYER_FLOW_VALVE                     => 13,
		self::LAYER_PRESSURE_VALVE                 => 12,
		self::LAYER_PUMP                           => 11,
		self::LAYER_STORAGE                        => 10,
		self::LAYER_SUPPLY                         => 9,
		self::LAYER_STATION                        => 8,
		self::LAYER_FLUSHING_AND_BLOW_OFF          => 7,
		self::LAYER_SERVICE                        => 6,
		self::LAYER_WATER_MAIN                     => 5,
		self::LAYER_PIPE_CASING                    => 4,
		self::LAYER_WATER_PUMP_STATION_BOUNDARY    => 3,
		self::LAYER_WATER_STORAGE_BOUNDARY         => 2,
		self::LAYER_WATER_SUPPLY_BOUNDARY          => 1,
		self::LAYER_SERVICE_TERRITORY              => 0,
		self::TABLE_HYDRANT_MAINTENANCE_INSPECTION => 25,
		self::TABLE_SYSTEM_VALVE_INSPECTION        => 24,
		self::TABLE_METER_RELATE                   => 23,
		self::TABLE_BACKFLOW_INSPECTION            => 22,
		self::TABLE_HYDRANT_RELATE                 => 21
	];


	public function __construct( config $config ) {
		if( $config->isDevelopment() ) {
			$serviceUrl = $config->getBaseUrl( 'server/rest/services/Hosted/DEVELOPMENT_DPU_Water_System_Editor/FeatureServer/' );
			$adminUrl   = $config->getBaseUrl( 'server/rest/admin/services/Hosted/DEVELOPMENT_DPU_Water_System_Editor/FeatureServer/' );
		}
		else {
			$serviceUrl = $config->getBaseUrl( 'server/rest/services/Hosted/DPU_Water_System_Editor/FeatureServer/' );
			$adminUrl   = $config->getBaseUrl( 'server/rest/admin/services/Hosted/DPU_Water_System_Editor/FeatureServer/' );
		}

		parent::__construct( $config, $serviceUrl, $adminUrl );
	}


	protected function resolveLayerId( int|string $layerId ): int|string {
		if( $this->getConfig()->isDevelopment() ) {
			return self::DEVELOPMENT_LAYER_IDS[ $layerId ] ?? $layerId;
		}
		return $layerId;
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceConnection\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllServiceConnectionFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_SERVICE_CONNECTION, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceConnection\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceMeter\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllServiceMeterFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_SERVICE_METER, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceMeter\FeatureQuery::class );
	}


	/**
	 * @param string $where ArcGIS SQL where clause, e.g. "meterid='123456'"
	 *
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceMeter\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getServiceMeterFeaturesWhere( string $where ): array {
		return $this->getAllLayerFeatures( self::LAYER_SERVICE_METER, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceMeter\FeatureQuery::class, $where );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\SystemMeter\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllSystemMeterFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_SYSTEM_METER, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\SystemMeter\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\FireHydrant\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllFireHydrantFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_FIRE_HYDRANT, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\FireHydrant\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\SystemValve\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllSystemValveFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_SYSTEM_VALVE, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\SystemValve\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceValve\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllServiceValveFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_SERVICE_VALVE, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceValve\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Backflow\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllBackflowFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_BACKFLOW, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Backflow\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\FlowValve\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllFlowValveFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_FLOW_VALVE, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\FlowValve\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\PressureValve\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllPressureValveFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_PRESSURE_VALVE, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\PressureValve\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Pump\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllPumpFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_PUMP, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Pump\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Storage\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllStorageFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_STORAGE, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Storage\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Supply\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllSupplyFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_SUPPLY, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Supply\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Station\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllStationFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_STATION, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Station\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\FlushingAndBlowOff\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllFlushingAndBlowOffFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_FLUSHING_AND_BLOW_OFF, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\FlushingAndBlowOff\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Service\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllServiceFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_SERVICE, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\Service\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterMain\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllWaterMainFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_WATER_MAIN, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterMain\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\PipeCasing\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllPipeCasingFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_PIPE_CASING, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\PipeCasing\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterPumpStationBoundary\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllWaterPumpStationBoundaryFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_WATER_PUMP_STATION_BOUNDARY, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterPumpStationBoundary\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterStorageBoundary\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllWaterStorageBoundaryFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_WATER_STORAGE_BOUNDARY, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterStorageBoundary\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterSupplyBoundary\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllWaterSupplyBoundaryFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_WATER_SUPPLY_BOUNDARY, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\WaterSupplyBoundary\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceTerritory\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllServiceTerritoryFeatures(): array {
		return $this->getAllLayerFeatures( self::LAYER_SERVICE_TERRITORY, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\ServiceTerritory\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\HydrantMaintenanceInspection\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllHydrantMaintenanceInspectionFeatures(): array {
		return $this->getAllLayerFeatures( self::TABLE_HYDRANT_MAINTENANCE_INSPECTION, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\HydrantMaintenanceInspection\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\SystemValveInspection\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllSystemValveInspectionFeatures(): array {
		return $this->getAllLayerFeatures( self::TABLE_SYSTEM_VALVE_INSPECTION, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\SystemValveInspection\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\MeterRelate\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllMeterRelateFeatures(): array {
		return $this->getAllLayerFeatures( self::TABLE_METER_RELATE, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\MeterRelate\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\BackflowInspection\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllBackflowInspectionFeatures(): array {
		return $this->getAllLayerFeatures( self::TABLE_BACKFLOW_INSPECTION, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\BackflowInspection\FeatureQuery::class );
	}


	/**
	 * @return \gcgov\arcgis\DPUWaterSystemEditorFeatureService\HydrantRelate\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	public function getAllHydrantRelateFeatures(): array {
		return $this->getAllLayerFeatures( self::TABLE_HYDRANT_RELATE, \gcgov\arcgis\DPUWaterSystemEditorFeatureService\HydrantRelate\FeatureQuery::class );
	}


	/**
	 * @param int|string                       $layerId
	 * @param string                           $featureQueryClassFqn
	 * @param string                           $where
	 * @param int                              $offset
	 * @param int                              $featuresPerCall
	 * @param \gcgov\arcgis\sdk\FeatureQuery[] $featureCollections
	 *
	 * @return \gcgov\arcgis\sdk\Feature[]
	 * @throws \GuzzleHttp\Exception\GuzzleException
	 * @throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException
	 */
	private function getAllLayerFeatures( int|string $layerId, string $featureQueryClassFqn, string $where = '1=1', int $offset = 0, int $featuresPerCall = 1000, array $featureCollections = [] ): array {
		$layerId           = $this->resolveLayerId( $layerId );
		$token             = $this->getConfig()->getToken();
		$url               = $this->getServiceUrl( $layerId . '/query?f=geojson&where=' . urlencode( $where ) . '&outFields=*&resultOffset=' . $offset . '&resultRecordCount=' . $featuresPerCall . '&token=' . $token );
		$client            = new \GuzzleHttp\Client();
		$res               = $client->request( 'GET', $url );
		$featureCollection = $featureQueryClassFqn::jsonDeserialize( $res->getBody() );

		$featureCollections[] = $featureCollection;

		if( $featureCollection->exceededTransferLimit ) {
			return $this->getAllLayerFeatures( $layerId, $featureQueryClassFqn, $where, $offset + $featuresPerCall, $featuresPerCall, $featureCollections );
		}

		$features = [];
		foreach( $featureCollections as $featureCollection ) {
			$features = array_merge( $features, $featureCollection->features );
		}

		return $features;
	}

}
