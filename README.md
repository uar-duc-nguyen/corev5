# corev5

The package provides database models and business logic shared across all Essential Education applications.

The model layer is based on [Doctrine](https://www.doctrine-project.org/).

We have packages that provide framework integration (corev5-laravel, corev5-prestashop) for services provided by this
package.

The codebase is PSR-12 compliant.

## Code Structure

Each database table requires five files:
  - An entity interface at `Entity/<Project>/<Table>Interface.php`
  - An entity implementation at `Entity/<Project>/<Table>.php`
  - A repository implementation at `Repository/<Project>/<Table>Repository.php`
  - A unit test for the entity implementation at `spec/EssentialEd/Core/Entity/<Project>/<Table>Spec.php`
  - A unit test for the repository implementation at `spec/EssentialEd/Core/Repository/<Project>/<Table>RepositorySpec.php`

`<Project>` is the reference of the project that manages the entity. Possible values: Platform, Payment, Qps, Api, Cms

All business logic should be defined in service classes. Services should use model interfaces.
All service classes should be covered by a corresponding unit test.

## Best Practices

### Manager service traits

Common functionality (managing entities, logging, dispatching events) required by manager classes has been extracted
into traits. Following traits are available:

  - **EntityManagerAware**: provides property and methods for getting/setting the entity manager
  - **EventDispatcherAware**: provides property and methods for getting/setting the event dispatcher
  - **LoggerAware**: provides property and methods for getting/setting the logger

### Events

It's a common scenario that the application using the library needs to perform actions after/while the library is
executing. For example after an enrollment is created an email needs to be sent or QPS payload dispatched. For this
purpose services should dispatch events that application services can listen to and act on.

Example of dispatching an event from EnrollmentManager::create method:

```
$this->getEventDispatcher()->dispatch(new EnrollmentCreatedEvent($enrollment));
```

### Exceptions

When the library needs to throw an exception it should use `EssentialEd\Core\Exception\CoreV5Exception` or one that
extends it.  

## Development

### Entity Implementation, Interface, and Unit Test

The entity implementation should contain:

- A protected class variable for each field in the table, with annotations for:
    - type
    - the database column definition
- A protected class variable for each relationship in the table, with relevant annotations
- A get method for each class variable and relationship, with annotations for the return type
- A set method for each class variable and relationship, with:
    - annotations for the return type and parameter type
    - assertions enforcing the parameter type and value

The entity implementation should not contain any business logic.  Assertions for enforcing parameter type and value
should not contain any references to values other than the one parameter passed into the method.

The entity interface should fully define the entity implementation.

The unit test should provide full coverage of the entity implementation.  In particular, the test should carefully
validate the assertion behavior for set methods with both positive and negative test cases.

### Repository Implementation

The repository interface should contain all queries run on the table.  All queries should have appropriate indexes.

The unit test should provide full coverage of the repository implementation.

### Install

First install dependencies with:

```shell
composer install
```

### Integration

Integration branches exist for the following projects:

  - [Platform](https://github.com/essentialed/platform/tree/epic/EEC-6199-core-library) 

#### Update Corev5

The library can be updated by running the following command from the project (Platform, Payment etc.) root

```
composer require "essentialed/corev5-laravel:dev-development" --update-with-dependencies
```

#### Development

When the library is installed for easier development the following actions can be taken:

- manually symlink the package

```shell
ln -s /path/to/corev5 /path/to/project/vendor/essentialed/corev5
```
- changing composer.json repository entry
  Composer will try to symlink a library to a local corev5 repository path by adding the following
  to "repositories" entry

```
    "essentialed/corev5": {
      "type": "path",
      "url": "../corev5",
      "options": {
        "symlink": true
      }
    }
```

## Testing

### Running Tests and Checks with Docker

Tests and checks can be run with Docker for PHP 5.6, 7.2, 7.4, and 8.0.  To perform all checks and tests under all
versions of PHP, run: `bin/check.sh`.

The following individual tests and checks are available:
- `bin/lint.sh` - Checks for valid PHP syntax
- `bin/test.sh` - Runs unit tests (phpspec)
- `bin/style.sh` - Checks for correct code styles (Code Sniffer)
- `bin/analyse.sh` - Checks the code for best practices (Psalm)
- `bin/coverage.sh` - Checks code coverage of the unit tests

These tests and checks can be run using the following command: `docker-compose run <php version> <script path>`

Where <php version> is one of:
- `php56`
- `php72`
- `php74`
- `php80`

For example, to run unit tests under PHP 7.2, run: `docker-compose run php72 bin/test.sh`

The test, lint, and style scripts are available for all PHP versions. The analyse and coverage scripts are only
available for PHP 8.0.

Note that the coverage script depends on output from the test script, so the test script must be run before the coverage
script for the results to be valid.

### Running Tests with composer

All supported test suites can be run with following command:

```shell
composer test
```

#### phpspec

The tests for this package are provided with [phpspec](http://www.phpspec.net/).

To run the full test suite please execute the following command:

```shell
./vendor/bin/phpspec run
```

### Static analysis and PSR-12 compliance check

Static analysis and PSR-12 compliance can be checked using the following command:

```shell
composer analyse
```

#### Psalm

Static analysis is done with [Psalm](https://psalm.dev/).

To run the analysis please execute the following command:

```shell
./vendor/bin/psalm
```

#### PHP_CodeSniffer

PSR-12 compliance is checked with [PHP_CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer).

To check PSR-12 compliance check please execute the following command:

```shell
./vendor/bin/phpcs --standard=phpcs.xml ./
```

## References

- [Doctrine](https://www.doctrine-project.org/)
- [Annotations Reference](https://www.doctrine-project.org/projects/doctrine-orm/en/2.8/reference/annotations-reference.html)
- [Entity Documentation](https://www.doctrine-project.org/projects/doctrine-orm/en/2.8/reference/working-with-objects.html)
- [Relationships Documentation](https://www.doctrine-project.org/projects/doctrine-orm/en/2.8/reference/working-with-associations.html)
- [Query Builder](https://www.doctrine-project.org/projects/doctrine-orm/en/2.8/reference/query-builder.html)
- [Assert / Basic Validation](https://github.com/beberlei/assert)
- [phpspec](http://www.phpspec.net/)
