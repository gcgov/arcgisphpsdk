# CLAUDE.md — arcgisphpsdk specification for Claude Code

This file is the working specification for AI-assisted changes to this repository. Read it before editing anything. The README.md covers *how to use* the SDK; this file covers *how the SDK works internally*, the invariants you must not break, and the context you can't see from this repo alone.

## What this library is

`gcgov/arcgisphpsdk` (namespace `gcgov\arcgis`, PSR-4 from `src/`) is a typed PHP client for Garrett County, Maryland's ArcGIS Enterprise REST API at `https://gis.garrettcounty.org/`. It handles token auth, feature queries, feature edits (add/update/delete), layer schema administration (fields + coded-value domains), and geocoding.

- PHP >= 8.1. Dependencies: `guzzlehttp/guzzle` ^7.8 || ^8.6, `andrewsauder/json-deserialize` ^3.0.
- No test suite, no CI, no linter, no build step. The only automated check available is `php -l <file>` per file (and `composer validate` for composer.json). Syntax-check every PHP file you touch.
- Consumed in production by `gcgov/bridge-api` (pinned `^2.0` from tagged releases) and consumed locally as a composer **path repository with symlink** (`dev-main`), meaning local edits here are live immediately in the consuming app. Breaking changes require a new major version tag.

## Consumer contract — the most important thing to know

`bridge-api` (and its Vue front end `bridge-app`) depend on this SDK's public surface as a **wire format**, not just an API:

1. **`FeatureProperties` property names ARE ESRI field names.** Each concrete `FeatureProperties` subclass declares one public property per field on the hosted layer, named exactly as the field is named on the server (`county_number`, `RDNAMELOCAL`, …). They serialize verbatim into `addFeatures`/`updateFeatures` payloads. Never rename, re-case, or "clean up" these property names — you would silently drop data on the next sync. Casing follows the layer: county hosted layers are lowercase snake_case, the SHA centerlines schema is UPPERCASE.
2. **Coordinate order is GeoJSON `[longitude, latitude]`**, WGS84 / wkid 4326, everywhere. `sdk\AddFeature\Geometry::fromFeatureGeometry()` and `sdk\UpdateFeature\Geometry::fromFeatureGeometry()` map `coordinates[0] → x` and `coordinates[1] → y`. The bridge-app front end (`@arcgis/core`) consumes the same ordering (`longitude: coordinates[0], latitude: coordinates[1]`).
3. **`getObjectId()` / `getGlobalId()`** are how consumers correlate GIS features with their own database records (`esriObjectId` / `esriGlobalId` on bridge-api's `structure` model). `deleteFeatures()` also relies on `getObjectId()`.
4. **Exception types are part of the contract.** Consumers catch `GuzzleException | jsonDeserializeException` around every call. Don't swallow these or wrap them in new exception types without a major version.
5. **Return types are part of the contract.** e.g. `addFeatures()` returns `Response\AddFeature` whose `addResults[0]->objectId/globalId` consumers persist.

## File map

```
composer.json                       name=gcgov/arcgisphpsdk, PSR-4 gcgov\arcgis\ => src/
src/
  config.php                        class `config` (lowercase!) — baseUrl/username/password/development + token cache
  MajorMinorFeatureService.php      wrapper: Hosted/Major_and_Minor_Structures layer 0 (DEVELOPMENT_ variant when development=true)
  MajorMinorFeatureService/         Feature, FeatureProperties (61 fields), FeatureQuery
  BridgesCulvertsFeatureService.php wrapper: Hosted/Bridges_and_Culverts layer 0 (legacy import source)
  BridgesCulvertsFeatureService/    Feature, FeatureProperties, FeatureQuery
  CenterLinesCulvertsFeatureService.php  wrapper: Addresses/Garrett_Centerlines layer 1 + getAllRoadNames()
  CenterLinesFeatureService/        Feature, FeatureProperties, FeatureQuery  (note: no matching top-level class name — see Quirks)
  DPUWaterSystemEditorFeatureService.php wrapper: Hosted/DPU_Water_System_Editor (21 layers + 5 tables; DEVELOPMENT_ variant when
                                    development=true); LAYER_*/TABLE_* id constants hold the PRODUCTION layer ids — the DEVELOPMENT_
                                    copy re-sequenced them to 0-25, so the wrapper overrides resolveLayerId() with a private
                                    DEVELOPMENT_LAYER_IDS map and every request translates automatically in development mode;
                                    one typed getAll<Layer>Features() per sublayer/table, all delegating to a shared private paginator
                                    (accepts an ArcGIS SQL where clause, default 1=1); getServiceMeterFeaturesWhere() exposes
                                    where-filtered reads of the service meter layer (utility-account-lookup-api meter replacement sync)
  DPUWaterSystemEditorFeatureService/    <LayerName>/{Feature, FeatureProperties, FeatureQuery} per sublayer and table (26 sub-namespaces)
  AddressLocator.php                wrapper: Addresses/Garrett_Address_Locator GeocodeServer
  sdk/
    Token.php                       POST {baseUrl}portal/sharing/rest/generateToken (client=referer, referer=https://apps.garrettcountymd.gov)
    FeatureService.php              base class: getFeatureServer, getFeatureServerLayer, add/update/deleteFeatures,
                                    addFeatureLayerFields, updateFeatureLayerFields; caches server+layer metadata per instance;
                                    every method that takes a layer id routes it through protected resolveLayerId() (identity by
                                    default) so wrappers can remap ids per environment;
                                    getAttachmentInfos/addAttachment manage per-feature file attachments (addAttachment POSTs
                                    multipart, names are NOT deduplicated by ArcGIS - callers wanting idempotency check
                                    getAttachmentInfos for a deterministic name first)
    FeatureServer.php + FeatureServer/       typed service-level metadata (layers, extents, capabilities, …)
    FeatureServerLayer.php + FeatureServerLayer/  typed layer-level metadata; Field/Domain/CodedValue used for schema admin;
                                    getField()/getFieldCodedValueDomain() + Domain::getCodedValueByName()/getCodedValueNames()
                                    translate human readable domain names to stored codes (case-insensitive)
    Feature.php                     abstract GeoJSON feature (type/id/geometry); implements Interfaces\IFeature
    Feature/Geometry.php            GeoJSON geometry: type + coordinates[]
    FeatureProperties.php           empty base for per-layer property classes
    FeatureQuery.php                GeoJSON FeatureCollection: features[], exceededTransferLimit, properties
    FeatureQueryProperties.php      count + exceededTransferLimit
    AddFeature.php / UpdateFeature.php        ESRI edit envelope {attributes, geometry:{x,y,wkid}} built via ::fromFeature()
    AddFeature/Geometry.php / UpdateFeature/Geometry.php   point-only edit geometry, wkid 4326
    LocatorService.php              geocode base: public props = findAddressCandidates params; toQueryString() from non-null props
    Interfaces/IFeature.php         getGeometry/getProperties/getObjectId/getGlobalId
    Response/                       typed responses: AddFeature (addResults[], domain-mapped errors), UpdateFeature,
                                    DeleteFeature, AddDefinition (success/error/domainMap[]), UpdateDefinition,
                                    AddAttachment (addAttachmentResult), AttachmentInfos (attachmentInfos[]),
                                    ResponseError, Locator/FindAddressCandidates/*
```

## How the pieces work

### JSON hydration (andrewsauder/json-deserialize)

Every model extends `andrewsauder\jsonDeserialize\jsonDeserialize`. The conventions this codebase relies on:

- `ClassName::jsonDeserialize( $json )` accepts a JSON string or a Guzzle body (`$res->getBody()`), returning a typed instance. Nested objects hydrate by property type declarations.
- **Typed arrays hydrate from the `/** @var FQCN[] $prop */` docblock.** This is why every concrete `FeatureQuery` subclass re-declares `public ?array $features = [];` with a `@var` docblock naming its own `Feature` class — the docblock, not the parent declaration, decides the element type. When you create or modify one of these, the FQCN in the docblock must be exact.
- `#[excludeJsonSerialize]` / `#[excludeJsonDeserialize]` attributes exclude props from either direction (see `sdk\LocatorService` — serviceUrl/config are excluded so only request params serialize).
- Lifecycle hooks: `_afterJsonSerialize( array $export ): array` (used by `AddFeature`/`UpdateFeature` to strip the `geometry` key when no x is set, producing attribute-only edits) and `_afterJsonDeserialize(): void` (used by locator `Candidate` to backfill nested objects).

### Two geometry representations — do not merge them

- **Read path (GeoJSON):** queries use `f=geojson`; features hydrate into `sdk\Feature` subclasses with `Feature\Geometry { type, coordinates[] }`. Coordinates may nest (lines/polygons).
- **Write path (ESRI edit JSON):** `addFeatures()`/`updateFeatures()` convert each Feature via `AddFeature::fromFeature()`/`UpdateFeature::fromFeature()` into `{ attributes: FeatureProperties, geometry: { x, y, spatialReference: { wkid: 4326 } } }`. **Point-only** — only `coordinates[0]`/`coordinates[1]` are mapped. If a service ever needs line/polygon edits, extend the edit Geometry classes; don't bend the GeoJSON classes.

### Request pattern

Every network call follows the same shape — build URL from `getServiceUrl()`/`getAdminServiceUrl()`, append `f=json|geojson` and `token={config->getToken()}`, `new \GuzzleHttp\Client()`, GET with query params or POST with `form_params` (edits and schema changes POST; feature payloads are `json_encode`d into a single form field, e.g. `features`, `updateDefinition`, `addToDefinition`). Responses are never used raw — always `SomeResponse::jsonDeserialize( $res->getBody() )`.

Token handling lives entirely in `config::getToken()`: lazy fetch, cached on the config instance, auto-refresh when `expires <= time()`. Share one `config` across services; do not add per-service token logic.

### getAllFeatures pagination idiom

Each wrapper's `getAllFeatures()` recursively pages: query with `resultOffset`/`resultRecordCount=1000`, accumulate `FeatureQuery` collections while `exceededTransferLimit` is true, then merge `features` arrays. Keep this idiom when adding wrappers (copy from `MajorMinorFeatureService`, it is the canonical version). Note the layer id is embedded in the query URL string (`'0/query?...'` — centerlines uses `'1/query?...'`).

## Adding a new feature service wrapper (checklist)

1. `src/<Name>FeatureService.php` — extends `sdk\FeatureService`; constructor calls `parent::__construct( $config, $serviceUrl, $adminServiceUrl )` with URLs built from `$config->getBaseUrl(...)`; branch on `$config->isDevelopment()` if a `DEVELOPMENT_` copy exists. Add `getAllFeatures()` per the pagination idiom, deserializing into your own `FeatureQuery`.
2. `src/<Name>FeatureService/FeatureProperties.php` — extends `sdk\FeatureProperties`; one `public ?type $field = null;` per layer field, named **exactly** like the layer field (verify against `getFeatureServerLayer()->fields` or the service's REST page). Nullable with `null` defaults, types: `?string`, `?int`, `?float` (dates are epoch-ms integers).
3. `src/<Name>FeatureService/Feature.php` — extends `sdk\Feature`; declare `public ?FeatureProperties $properties = null;` typed to YOUR properties class, instantiate it in `__construct()` (after `parent::__construct()`), implement `getProperties()`, `getObjectId()`, `getGlobalId()` against that layer's id field names.
4. `src/<Name>FeatureService/FeatureQuery.php` — extends `sdk\FeatureQuery`; re-declare `$features` with `/** @var \gcgov\arcgis\<Name>FeatureService\Feature[] $features */` — this docblock drives hydration.
5. `php -l` every new file.

For a service with many sublayers/tables, follow `DPUWaterSystemEditorFeatureService` instead: one sub-namespace per sublayer (`<Name>FeatureService/<LayerName>/{Feature, FeatureProperties, FeatureQuery}`), a `LAYER_*`/`TABLE_*` id constant per sublayer, and one typed `getAll<Layer>Features()` per sublayer delegating to a single private `getAllLayerFeatures( $layerId, $featureQueryClassFqn, $where = '1=1' )` that implements the pagination idiom. Table rows hydrate as Features with null geometry and post attribute-only edits. When a consumer needs to look features up by attribute, add a typed `get<Layer>FeaturesWhere( string $where )` that passes the caller's where clause through (see `getServiceMeterFeaturesWhere()`). If the DEVELOPMENT_ copy of the service re-sequences layer ids, keep the `LAYER_*`/`TABLE_*` constants on the production ids and override `resolveLayerId()` with a production→development map (see `DPUWaterSystemEditorFeatureService::DEVELOPMENT_LAYER_IDS`) — never fork the constants themselves, consumers reference them statically.

## Code style (match exactly — this repo is consistent)

- Tabs for indentation. Opening brace on the same line. `elseif`, not `else if`.
- Spaces inside parentheses and brackets: `function foo( config $config, string $url = '' )`, `$arr[ $key ]`, `rtrim( $url, '/' )`. No space between function name and paren.
- Aligned `=` assignment blocks within a statement group (see `FeatureService::updateFeatures()`).
- One class per file; file path mirrors namespace; class `config` is intentionally lowercase, everything else PascalCase.
- Properties: `public ?type $name = null;` nullable-with-default style; fully-qualified class references in code bodies are common (`\gcgov\arcgis\sdk\Token::jsonDeserialize(...)`).
- Docblocks declare `@throws \GuzzleHttp\Exception\GuzzleException` and `@throws \andrewsauder\jsonDeserialize\exceptions\jsonDeserializeException` on every network method, plus `@return FQCN[]` on array-returning methods.
- No comments except where genuinely non-obvious; this codebase is nearly comment-free.

## Known quirks (intentional or long-standing — do not "fix" casually)

- `CenterLinesFeatureService/FeatureQuery.php`'s `@var` docblock references `BridgesCulvertsFeatureService\Feature[]` — a copy-paste artifact. Consumers (`getAllRoadNames()`, bridge-api's road import) nevertheless read centerlines-schema properties (`RDNAMELOCAL`, and even fields no properties class declares, always via `??` null-coalescing) off the hydrated objects, and this sync runs in production — so the deserializer's handling of undeclared keys is being relied on. If you correct the docblock to `CenterLinesFeatureService\Feature[]`, you are changing hydrated runtime types for a production sync job — do it only as a deliberate, tested change, not a drive-by cleanup.
- The centerlines wrapper class is named `CenterLinesCulvertsFeatureService` but its typed classes live in the `CenterLinesFeatureService` sub-namespace. Renaming either side is a breaking change for consumers.
- `BridgesCulvertsFeatureService`'s **admin** URL points at `DEVELOPMENT_Major_and_Minor_Structures`, not at Bridges_and_Culverts. That wrapper is only used for read-only legacy imports; don't run schema operations through it.
- `AddressLocator`'s dev/prod branches are currently identical (same URL both sides) — the `if` is scaffolding for a future dev locator.
- `MajorMinorFeatureService\FeatureProperties` types `created_date`/`last_edited_date` as `?string` while `BridgesCulvertsFeatureService\FeatureProperties` types them as `?int` (epoch ms). Match whatever the layer actually returns if you add fields.
- Tokens are generated with `client=referer` bound to the hard-coded referer `https://apps.garrettcountymd.gov` in `sdk\Token::get()`. If you parameterize it, default it to the current value.
- Tokens are passed as URL query parameters on GET requests, so they can appear in logs — keep that in mind before adding request logging.
- `deleteFeatures()` builds `objectIds` with `implode( ', ', ... )` and skips features whose `getObjectId()` is null. An empty array posts an empty `objectIds` — callers are expected to check `count() > 0` first (bridge-api does).

## Ecosystem context (repos you may not have open)

- **bridge-api** (PHP, gcgov/framework, MongoDB): the primary consumer. Key integration points: `app/controllers/cli/gisIntegration.php` (schema sync via reflection over `#[esriField]`/`#[categoryId]` attributes on `app/models/structure.php`; full feature sync add/update/delete; `deleteAllGisFeatures` reset), `app/controllers/system/road.php` (road import from centerlines), `app/controllers/cli/import.php` (legacy one-time import from Bridges_and_Culverts). Config values come from `appDictionary['arcgisBaseUrl'|'arcgisUsername'|'arcgisPassword']` and `isLocal()` maps to the `development` flag.
- **bridge-app** (Vue 3 + Vuetify + `@arcgis/core` ^4.29): renders `gis.garrettcounty.org` FeatureServer layers directly (e.g. `Addresses/Garrett_Centerlines/FeatureServer/1`) with `esriConfig.portalUrl = 'https://gis.garrettcounty.org/portal'`, and plots structures from `coordinates` (`[lon, lat]`) delivered by bridge-api. See `src/components/singleStructureMap.vue`.
- The GIS server itself is ArcGIS Enterprise: `server/rest/services/...` for data, `server/rest/admin/services/...` for schema admin, `portal/sharing/rest/generateToken` for auth.

## Working in this repo

- There is no way to integration-test against the live GIS server from an isolated environment; credentials live only in consuming apps. Verify changes with `php -l`, by reasoning against the ArcGIS REST API docs, and by checking consumer call sites in bridge-api if available.
- When asked to test edit operations for real, use a `config` with `development: true` so `MajorMinorFeatureService` targets the DEVELOPMENT_ service.
- Anything added to a `FeatureProperties` class must exist on the layer (or be added via `addFeatureLayerFields()`) — extra properties serialize into edit payloads.
- Keep `composer.json` requirements minimal; this package intentionally has no dev-dependencies.
