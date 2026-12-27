# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.2.0] - 2026-12-27

### Security

- Fix a stored XSS vulnerability in the rank widget on MODX 2, please upgrade. MODX 3 is not affected.

### Added

- Archive old log entries (`logrequest.archive_days`, `logrequest.archive_period`)
- Restrict the logged request parameters (`logrequest.request_keys`)
- Indexes on the log table

### Fixed

- Fix the paging of the rank widget and double escaped values in the log widget
- Fix the logging of array, long and `0` values and of trigger keys with spaces
- Fix cached scripts after an upgrade and the deprecated strftime function

## [1.1.2] - 2022-01-11

### Fixed

- Fix grid size issue in the widget

## [1.1.1] - 2022-08-15

### Fixed

- Fix showing NaN dates in Safari

## [1.1.0] - 2022-01-12

### Changed

- Code refactoring
- Full MODX 3 compatibility

## [1.0.3] - 2019-12-09

### Changed

- Fix full_group_by issue

## [1.0.2] - 2019-08-04

### Changed

- Fix a stored XSS issue in the manager widget

## [1.0.1] - 2019-08-22

### Changed

- PHP/MODX version check
- Normalized/refactored code 

## [1.0.0] - 2016-12-30

### Added

- Initial release for MODX Revolution
