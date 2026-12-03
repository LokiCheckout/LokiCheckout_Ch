# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.1] - 03 December 2026
### Fixed
- Fixed Swiss checkout address labels that appeared in English instead of the store’s configured language (Swiss German, French, or Italian).

## [1.0.0] - 27 November 2026
### Added
- Swiss (CH) address settings for the Loki Checkout: street fields labelled Street Name, Housenumber and Addition, a 4-digit postcode field with input mask, and the region field labelled Canton
- A compact layout for the house number and addition fields in the default skin
- A Swiss grid layout so the country field spans the full width

### Fixed
- The Swiss settings now apply to both billing and shipping addresses, through the new address-specific and country-specific layout handles
