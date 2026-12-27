<?php
/**
 * @package logrequest
 */
require_once (strtr(realpath(dirname(dirname(__FILE__))), '\\', '/') . '/logrequestarchive.class.php');
class LogRequestArchive_mysql extends LogRequestArchive {}
