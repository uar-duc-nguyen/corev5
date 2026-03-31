#!/bin/bash

echo ""
echo "---- Analysis check of $PHP_VERSION ----"
echo ""

if [ "$PHP_VERSION" != "8.0" ]; then
    echo "Code Analysis is only available under PHP 8.0, $PHP_VERSION detected."
    exit 0
fi

composer install --prefer-dist --no-progress && ./vendor/bin/psalm

if [ "$?" == "0" ]; then
    echo "Code Analysis Check Passed"
    exit 0
else
    echo "Code Analysis Check Failed"
    exit 1
fi
