# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.2.0] - 2026-12-27

### Added

- Add indexes to the log table
- Add an archive table for old log entries and the system settings `logrequest.archive_days` and `logrequest.archive_period`
- Add the system setting `logrequest.request_keys` to restrict the logged request parameters

### Changed

- Don't return the request parameters in the getlist processor of the log widget
- Don't expose server paths in the manager page options

### Fixed

- Add the version to the asset URLs, so browsers don't use cached scripts after an upgrade
- Fix a stored XSS vulnerability in the rank widget on MODX 2
- Fix the paging of the rank widget
- Fix double escaped values in the log widget on MODX 3
- Fix the aborting build script
- Don't log array parameters and truncate values to 100 characters
- Trim the request trigger keys and log the value 0
- Replace the deprecated strftime function
- Correct the description of the debug setting and the cleanup log message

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
