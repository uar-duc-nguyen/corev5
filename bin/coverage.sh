#!/bin/bash

echo ""
echo "---- Unit Test check of $PHP_VERSION ----"
echo ""

if [ "$PHP_VERSION" == "8.0" ]; then
    (! (grep bg-danger coverage/index.html > /dev/null || grep bg-warning coverage/index.html > /dev/null))
    if [ "$?" == "0" ]; then
        echo "Code Coverage Check Passed"
        exit 0
    else
        echo "Code Coverage Check Failed"
        exit 1
    fi
else
    echo "Code Coverage Check Skipped (Only available under PHP 8.0; PHP $PHP_VERSION detected)"
    exit 0
fi
