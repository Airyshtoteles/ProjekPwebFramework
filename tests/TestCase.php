<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() === 'sqlite') {
            $db = DB::connection()->getPdo();
            
            $db->sqliteCreateFunction('DATE_FORMAT', function($date, $format) {
                if (empty($date)) return null;
                $time = strtotime($date);
                
                // Map common MySQL date format patterns to PHP date() patterns
                $formatMap = [
                    '%Y-%m-%d %H:%i:%s' => 'Y-m-d H:i:s',
                    '%Y-%m-%d'          => 'Y-m-d',
                    '%Y-%m'             => 'Y-m',
                    '%Y'                => 'Y',
                    '%m'                => 'm',
                    '%d'                => 'd',
                    '%H:%i'             => 'H:i'
                ];
                
                $phpFormat = $formatMap[$format] ?? 'Y-m-d';
                return date($phpFormat, $time);
            }, 2);

            $db->sqliteCreateFunction('YEAR', function($date) {
                if (empty($date)) return null;
                return (int)date('Y', strtotime($date));
            }, 1);

            $db->sqliteCreateFunction('MONTH', function($date) {
                if (empty($date)) return null;
                return (int)date('n', strtotime($date));
            }, 1);
        }
    }
}
