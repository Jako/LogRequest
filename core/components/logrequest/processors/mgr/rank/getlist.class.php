<?php
/**
 * Get Rank
 *
 * @package logrequest
 * @subpackage processors
 */

use TreehillStudio\LogRequest\Archive;
use TreehillStudio\LogRequest\Processors\ObjectGetListProcessor;

class LogrequestRankGetProcessor extends ObjectGetListProcessor
{
    public $classKey = 'LogRequestLog';
    public $defaultSortField = 'count';
    public $defaultSortDirection = 'DESC';
    public $objectType = 'logrequest.log';

    public function process()
    {
        $archive = new Archive($this->modx);
        $rank = $archive->getRank(
            $this->getProperty('start', 0),
            $this->getProperty('limit', 10),
            $this->getProperty('sort', $this->defaultSortField),
            $this->getProperty('dir', $this->defaultSortDirection)
        );
        if ($rank === false) {
            return $this->failure('Could not retrieve data');
        }
        return $this->outputArray($rank['list'], $rank['total']);
    }
}

return 'LogrequestRankGetProcessor';
