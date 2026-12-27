<?php
/**
 * Get Log
 *
 * @package logrequest
 * @subpackage processors
 */

use TreehillStudio\LogRequest\Processors\ObjectGetListProcessor;

class LogrequestLogGetProcessor extends ObjectGetListProcessor
{
    public $classKey = 'LogRequestLog';
    public $defaultSortField = 'loggedon';
    public $defaultSortDirection = 'DESC';
    public $objectType = 'logrequest.log';

    public function prepareRow(xPDOObject $object)
    {
        $ta = $object->toArray();
        // The request parameters can contain sensitive data and are not used in the manager
        unset($ta['request']);
        $ta['loggedon'] = !empty($ta['loggedon']) ? date('Y-m-d H:i:s', $ta['loggedon']) : '';
        return $ta;
    }
}

return 'LogrequestLogGetProcessor';