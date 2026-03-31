<?php

if (version_compare(PHP_VERSION, '8.0') >= 0) {
    // Version 8 or higher
    copy('phpspec.php8.yml', 'phpspec.yml');
} elseif (version_compare(PHP_VERSION, '7.4') >= 0) {
    // Version 7.4 or higher
} elseif (version_compare(PHP_VERSION, '7.2') >= 0) {
    // Version 7.2 or higher
} else {
    // Version 5.6
}
