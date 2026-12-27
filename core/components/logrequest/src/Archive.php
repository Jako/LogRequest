<?php
/**
 * Archive of the logged requests
 *
 * @package logrequest
 * @subpackage classfile
 */

namespace TreehillStudio\LogRequest;

use DateTime;
use PDO;
use xPDO;

/**
 * Class Archive
 */
class Archive
{
    /** @var xPDO $modx */
    protected $modx;

    /**
     * @param xPDO $modx A reference to the modX instance.
     */
    public function __construct($modx)
    {
        $this->modx = $modx;
    }

    /**
     * Move the log entries, that were logged before a date, into the archive.
     * The archive contains one row per key, value and period.
     *
     * @param int $before Timestamp of the first log entry that is kept
     * @param string $period week, month, year or total (one row per key and value)
     * @param int $limit Maximum number of log entries moved in one run
     * @return bool True, if no log entries are left to be moved
     */
    public function run($before, $period = 'month', $limit = 5000)
    {
        $table = $this->modx->getTableName('LogRequestLog');

        // Only one process is allowed to move entries at the same time, so nothing is counted twice
        $lock = $this->modx->quote('logrequest_archive_' . md5($table));
        if (!$this->fetchColumn('SELECT GET_LOCK(' . $lock . ', 0)')) {
            return false;
        }

        $period = in_array($period, ['week', 'month', 'year', 'total']) ? $period : 'month';
        $before = (int)$before;
        $limit = max(1, (int)$limit);
        $done = false;
        $ids = $this->modx->query("SELECT id FROM $table WHERE loggedon < $before ORDER BY id LIMIT $limit");
        $ids = $ids ? $ids->fetchAll(PDO::FETCH_COLUMN) : false;
        if ($ids === []) {
            $done = true;
        } elseif ($ids && $this->movePeriods($table, "loggedon < $before AND id <= " . (int)end($ids), $period)) {
            $done = count($ids) < $limit;
        }

        $this->fetchColumn('SELECT RELEASE_LOCK(' . $lock . ')');
        return $done;
    }

    /**
     * Get the number of requests per value of the log and the archive
     *
     * @param int $start
     * @param int $limit 0 for all values
     * @param string $sort count or value
     * @param string $dir ASC or DESC
     * @return array|false Array with the total number of values and the list
     */
    public function getRank($start = 0, $limit = 10, $sort = 'count', $dir = 'DESC')
    {
        $log = $this->modx->getTableName('LogRequestLog');
        $archive = $this->modx->getTableName('LogRequestArchive');
        $union = "SELECT `value`, COUNT(*) AS `count` FROM $log GROUP BY `value`
            UNION ALL SELECT `value`, SUM(`count`) AS `count` FROM $archive GROUP BY `value`";

        $total = $this->fetchColumn("SELECT COUNT(*) FROM (SELECT `value` FROM ($union) u GROUP BY `value`) t");

        $sort = ($sort === 'value') ? 'value' : 'count';
        $dir = (strtoupper($dir) === 'ASC') ? 'ASC' : 'DESC';
        $sql = "SELECT `value`, SUM(`count`) AS `count` FROM ($union) u GROUP BY `value` ORDER BY `$sort` $dir, `value`";
        if ((int)$limit > 0) {
            $sql .= ' LIMIT ' . max(0, (int)$start) . ', ' . (int)$limit;
        }
        $list = $this->modx->query($sql);

        if ($total === false || !$list) {
            return false;
        }
        return [
            'total' => (int)$total,
            'list' => $list->fetchAll(PDO::FETCH_ASSOC)
        ];
    }

    /**
     * Move the log entries period by period
     *
     * @param string $table
     * @param string $where
     * @param string $period
     * @return bool
     */
    protected function movePeriods($table, $where, $period)
    {
        if ($period === 'total') {
            return $this->move($table, $where, $period);
        }
        while ($first = $this->fetchColumn("SELECT MIN(loggedon) FROM $table WHERE $where")) {
            list($start, $end) = $this->getPeriod((int)$first, $period);
            if (!$this->move($table, "$where AND loggedon <= $end", $period, $start, $end)) {
                return false;
            }
        }
        return $first !== false;
    }

    /**
     * Get the first and the last second of the week, month or year of a timestamp
     *
     * @param int $timestamp
     * @param string $period
     * @return int[]
     */
    protected function getPeriod($timestamp, $period)
    {
        $start = (new DateTime())->setTimestamp($timestamp)->setTime(0, 0);
        if ($period === 'week') {
            // Weeks start on monday
            $start->modify('-' . ($start->format('N') - 1) . ' days');
        } else {
            $start->setDate((int)$start->format('Y'), ($period === 'year') ? 1 : (int)$start->format('n'), 1);
        }
        $next = clone $start;
        $next->modify('+1 ' . $period);
        return [$start->getTimestamp(), $next->getTimestamp() - 1];
    }

    /**
     * Add the log entries to the archive and remove them from the log in one transaction
     *
     * @param string $table
     * @param string $where
     * @param string $period
     * @param int|null $start Start of the period, the first request if not set
     * @param int|null $end End of the period, the last request if not set
     * @return bool
     */
    protected function move($table, $where, $period, $start = null, $end = null)
    {
        $groups = $this->modx->query("SELECT `trigger`, `value`, COUNT(*) AS `count`, MIN(loggedon) AS startdate, MAX(loggedon) AS enddate FROM $table WHERE $where GROUP BY `trigger`, `value`");
        if (!$groups) {
            return false;
        }
        $groups = $groups->fetchAll(PDO::FETCH_ASSOC);

        $this->modx->beginTransaction();
        foreach ($groups as $group) {
            $criteria = [
                'key' => $group['trigger'],
                'value' => $group['value'],
                'period' => $period
            ];
            if ($start !== null) {
                $criteria['startdate'] = $start;
                $group['startdate'] = $start;
                $group['enddate'] = $end;
            }
            $entry = $this->modx->getObject('LogRequestArchive', $criteria);
            if (!$entry) {
                $entry = $this->modx->newObject('LogRequestArchive');
                $entry->fromArray($criteria);
                $entry->set('startdate', $group['startdate']);
            }
            $entry->set('count', $entry->get('count') + $group['count']);
            $entry->set('startdate', min($entry->get('startdate'), $group['startdate']));
            $entry->set('enddate', max($entry->get('enddate'), $group['enddate']));
            if (!$entry->save()) {
                $this->modx->rollBack();
                return false;
            }
        }
        if ($this->modx->exec("DELETE FROM $table WHERE $where") === false) {
            $this->modx->rollBack();
            return false;
        }
        return $this->modx->commit();
    }

    /**
     * @param string $sql
     * @return mixed The first column of the first row or false
     */
    protected function fetchColumn($sql)
    {
        $statement = $this->modx->query($sql);
        if (!$statement) {
            return false;
        }
        $result = $statement->fetchColumn();
        $statement->closeCursor();
        return $result;
    }
}
