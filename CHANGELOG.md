# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2024-01-01

### Added
- Initial release of eBay Laravel Integration package
- OAuth2 authentication flow with automatic token refresh
- Complete inventory item management (CRUD operations)
- Offer management with bulk operations
- Policy management (fulfillment, payment, return policies)
- Location management for inventory
- Trading API support for XML-based operations
- Comprehensive test coverage
- Service provider for Laravel integration
- Database migrations for token storage
- HTTP controllers for auth flow
- Detailed documentation and examples

### Features
- **Authentication**: Full OAuth2 flow with token management
- **Inventory API**: Complete inventory item lifecycle management
- **Offer Management**: Create, update, publish, and withdraw offers
- **Policy Management**: Manage business policies for listings
- **Location Management**: Handle inventory locations
- **Trading API**: Support for legacy XML API calls
- **Error Handling**: Comprehensive error handling and logging
- **Testing**: Full test suite with unit and feature tests
- **Documentation**: Complete API documentation with examples

### Security
- Secure token storage and refresh mechanisms
- Environment-based configuration
- Input validation and sanitization

[Unreleased]: https://github.com/sandy-lake/ebay-laravel-integration/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/sandy-lake/ebay-laravel-integration/releases/tag/v1.0.0
