#!/bin/bash

echo ""
echo "---- Lint check of $PHP_VERSION ----"
echo ""

if (find ./src/ -type f -name '*.php' -exec php -l {} \; | (! grep -v "No syntax errors detected" )) ; then
    echo "Syntax Check Passed"
    exit 0
else
    echo "Syntax Check Failed"
    exit 1
fi
