#!/bin/bash

echo ""
echo "---- Unit Test check of $PHP_VERSION ----"
echo ""

composer install --prefer-dist --no-progress && php configure.php && composer test

if [ "$?" == "0" ]; then
    echo "Unit Tests Passed"
    exit 0
else
    echo "Unit Tests Failed"
    exit 1
fi
