# Changelog

## [7.1.0] - 2026-12-22

### ✨ New Feature
- Added `DtoPacker\Validators\String\Sha256` validator for SHA-256 hex strings
- Added `D` (`PCRE_DOLLAR_ENDONLY`) modifier to string regex validators to reject trailing newlines

## [7.0.0] - 2026-08-09

### Set AbstractDto type for variables
```php
protected AbstractDto $dto
```

## [6.0.5] - 2026-02-27

### Autoformatting ISO-8601 to ISO-8601 extended
- from **2026-02-27T09:37:12Z** to **2026-02-27T09:37:12.000+00:00**

## [6.0.0] - 2025-10-21

### ✨ New Feature
- **[Validators](https://github.com/PerfilovStanislav/php-dto-packer/tree/master?tab=readme-ov-file#validators)** - Remove default values  
  Added attributes **FieldValidators** and **ArrayValidators**
- **[Dimension](https://github.com/PerfilovStanislav/php-dto-packer/tree/master?tab=readme-ov-file#validators)** - Remove default values  
  Added attributes **FieldValidators** and **ArrayValidators**

## [5.3.0] - 2025-09-11

### ✨ New Feature
- **[Method pack()](https://github.com/PerfilovStanislav/php-dto-packer/blob/master/example/Example.php#L55)** - Remove default values  
  This method intelligently reduces the payload size by removing values that match their default state.
  This ensures leaner data transfer without losing essential information, making your DTOs more efficient for serialization and transport.

## [5.2.0] - 2025-09-10

### ✨ New Feature
- **[Mutators](https://github.com/PerfilovStanislav/php-dto-packer/blob/master/example/UserDto.php#L22)** - Support mutators for DTO fields  
  You can change values before they are added to the DTO.

## [5.1.0] - 2025-09-09

### ✨ New Feature
- **[Aliases](https://github.com/PerfilovStanislav/php-dto-packer/blob/master/example/UserDto.php#L21)** - Support for aliases in DTO fields  
  Now you can define alternative names for fields during packing,  
  which makes integration with inconsistent APIs and external services much easier.
