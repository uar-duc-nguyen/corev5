#!/bin/bash

echo ""
echo "---- Style check of $PHP_VERSION ----"
echo ""

composer install --prefer-dist --no-progress && ./vendor/bin/phpcs --standard=phpcs.xml ./

if [ "$?" == "0" ]; then
    echo "Style Check Passed"
    exit 0
else
    echo "Style Check Failed"
    exit 1
fi
