<?php
/**
 * Setting Lexicon Entries for LogRequest
 *
 * @package logrequest
 * @subpackage lexicon
 */
$_lang['setting_logrequest.archive_days'] = 'Archive After Days';
$_lang['setting_logrequest.archive_days_desc'] = 'Log entries older than this number of days are summarized in the archive table and removed from the log. 0 disables the archive.';
$_lang['setting_logrequest.archive_period'] = 'Archive Period';
$_lang['setting_logrequest.archive_period_desc'] = 'The archived log entries are summarized per week, month or year. Possible values: week, month, year and total (one entry per value for the whole time).';
$_lang['setting_logrequest.debug'] = 'Debug';
$_lang['setting_logrequest.debug_desc'] = 'Load the uncompressed scripts and styles of the dashboard widgets (for development).';
$_lang['setting_logrequest.request_keys'] = 'Logged Request Keys';
$_lang['setting_logrequest.request_keys_desc'] = 'Comma-separated list of request keys that are saved with a logged request. The trigger keys are always saved. If empty, all request parameters are saved.';
$_lang['setting_logrequest.trigger'] = 'Request Trigger';
$_lang['setting_logrequest.trigger_desc'] = 'Comma-separated list of request keys that triggers the request logging.';
