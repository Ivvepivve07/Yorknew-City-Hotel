<?php

require __DIR__ . '/createdb.php';

$deleted = $database->exec('DELETE FROM booking');

echo "Tog bort $deleted bokningar.";
