#!/bin/bash

php56_test="Skipped"
php72_test="Skipped"
php74_test="Skipped"
php80_test="Skipped"
php56_lint="Passed"
php72_lint="Passed"
php74_lint="Passed"
php80_lint="Passed"
php80_style="Passed"
php80_analyse="Passed"
php80_coverage="Skipped"

if ! docker-compose run php56 bin/lint.sh ; then
    php56_lint="Failed"
elif ! docker-compose run php56 bin/test.sh ; then
    php56_test="Failed"
else
    php56_test="Passed"
fi

if ! docker-compose run php72 bin/lint.sh ; then
    php72_lint="Failed"
elif ! docker-compose run php72 bin/test.sh ; then
    php72_test="Failed"
else
    php72_test="Passed"
fi

if ! docker-compose run php74 bin/lint.sh ; then
    php74_lint="Failed"
elif ! docker-compose run php74 bin/test.sh ; then
    php74_test="Failed"
else
    php74_test="Passed"
fi

if ! docker-compose run php80 bin/lint.sh ; then
    php80_lint="Failed"
elif ! docker-compose run php80 bin/test.sh ; then
    php80_test="Failed"
elif ! docker-compose run php80 bin/coverage.sh ; then
    php80_coverage="Failed"
    php80_test="Passed"
else
    php80_coverage="Passed"
    php80_test="Passed"
fi

if ! docker-compose run php80 bin/style.sh ; then
    php80_style="Failed"
fi

if ! docker-compose run php80 bin/analyse.sh ; then
    php80_analyse="Failed"
fi

echo ""
echo "---- Results ----"
echo "PHP 5.6    Syntax        $php56_lint"
echo "PHP 5.6    Unit Tests    $php56_test"
echo "PHP 7.2    Syntax        $php72_lint"
echo "PHP 7.2    Unit Tests    $php72_test"
echo "PHP 7.4    Syntax        $php74_lint"
echo "PHP 7.4    Unit Tests    $php74_test"
echo "PHP 8.0    Syntax        $php80_lint"
echo "PHP 8.0    Unit Tests    $php80_test"
echo "PHP 8.0    Test Coverage $php80_coverage"
echo "PHP 8.0    Code Style    $php80_style"
echo "PHP 8.0    Analysis      $php80_analyse"
