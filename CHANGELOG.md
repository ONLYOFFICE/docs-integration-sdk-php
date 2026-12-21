# Change Log

## 1.4.1
## Changed
- SettingsManager::isIgnoreSSL parses the ignoreSSL setting and DOCS_INTEGRATION_SDK_HTTP_IGNORE_SSL as booleans, so "false" and "0" no longer disable SSL certificate verification
- an ignoreSSL setting of "0" is no longer overridden by DOCS_INTEGRATION_SDK_HTTP_IGNORE_SSL
- HttpClientInterface::request parameters declared as ($url, $method, $options), the order RequestService passes them
- declare RequestService::$httpClient to avoid the dynamic property deprecation on PHP 8.2+

## 1.4.0
## Changed
- updated list supported formats

## 1.3.1
## Changed
- split RequestService::checkDocServiceUrl into checkDocServiceUrl, checkCommandService, and checkConvertService
- add missing DocEditorConfig::setMode in DocEditorConfigService::getDocEditorConfig

## 1.3.0
## Added
- ca-ES, cs-CZ, da-DK, hu-HU, id-ID, ro-RO, sq-AL, ur-PK empty file templates
- diagram documentType for vsdx, vssx, vstx, vsdm, vssm, vstm
- view odg, md
- edit xlsb

## Changed
- MIN_EDITORS_VERSION as 8.0

## 1.2.0
## Added
- JwtManager - support of JWT token generation with expiration
- support hwp, hwpx, pages, numbers, key formats
- sq-AL empty file templates

## 1.1.0
## Added
- methods for check PDF form
- Callback - support of formsdataurl and userdata params
- support of complete&submit button
- ConvertService - support of error codes -9, -10
- ConvertService - support of JSON format response from Conversion API

## 1.0.1
- minor fixes
- fix settings check

## 1.0.0
- common interfaces
- list supported formats
- empty file templates
- demo server settings

## 0.0.5
- default empty templates

## 0.0.4
- minor fixes

## 0.0.3
- support pdf form

## 0.0.2
- remove git submodules

## 0.0.1
- Initial release
