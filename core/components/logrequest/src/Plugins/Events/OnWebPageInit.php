<?php
/**
 * @package logrequest
 * @subpackage plugin
 */

namespace TreehillStudio\LogRequest\Plugins\Events;

use LogRequestLog;
use TreehillStudio\LogRequest\Archive;
use xPDO;
use TreehillStudio\LogRequest\Plugins\Plugin;

class OnWebPageInit extends Plugin
{
    public function process()
    {
        $triggers = array_filter(array_map('trim', explode(',', (string)$this->logrequest->getOption('trigger'))), 'strlen');
        $requestKeys = array_filter(array_map('trim', explode(',', (string)$this->logrequest->getOption('request_keys'))), 'strlen');
        foreach ($triggers as $trigger) {
            $value = $this->modx->request->getParameters($trigger, 'REQUEST');
            $request = $this->modx->request->getParameters([], 'REQUEST');
            unset($request[$this->modx->getOption('request_param_alias')]);
            // Restrict the logged request parameters to the allowed keys and the trigger keys
            if ($requestKeys) {
                $request = array_intersect_key($request, array_flip(array_merge($requestKeys, $triggers)));
            }
            // Only log single values, that are not empty
            if (is_scalar($value) && (string)$value !== '') {
                // The value column is limited to 100 characters
                $value = mb_substr((string)$value, 0, 100, 'UTF-8');
                /** @var LogRequestLog $logEntry */
                if (!$this->modx->getCount('LogRequestLog', [
                    'trigger' => $trigger,
                    'value' => $value,
                    'request' => json_encode($request),
                    'loggedon:>=' => time() - 10,
                    'loggedon:<=' => time() + 10
                ])
                ) {
                    $logEntry = $this->modx->newObject('LogRequestLog');
                    $logEntry->set('trigger', $trigger);
                    $logEntry->set('value', $value);
                    $logEntry->set('request', json_encode($request));
                    $logEntry->set('loggedon', time());
                    $logEntry->save();
                }
            }
        }
        $this->archive();
    }

    /**
     * Move old log entries into the archive, once a day
     */
    protected function archive()
    {
        $days = (int)$this->logrequest->getOption('archive_days');
        if ($days <= 0) {
            return;
        }
        $cacheManager = $this->modx->getCacheManager();
        $cacheOptions = [xPDO::OPT_CACHE_KEY => 'logrequest'];
        if ($cacheManager->get('archive', $cacheOptions)) {
            return;
        }
        $archive = new Archive($this->modx);
        // If entries are left, the next request continues
        if ($archive->run(time() - $days * 86400, $this->logrequest->getOption('archive_period'))) {
            $cacheManager->set('archive', time(), 86400, $cacheOptions);
        }
    }
}
