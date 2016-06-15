<?php
/**
 * Sync: pull changes since a client timestamp.
 * The client stores `ts` locally and passes it back
 * as ?since=. Bounded page keeps 3G responses small.
 */
class Sync {
    public static function pull($since) {
        $rows = Database::fetch(
            'SELECT id, kind, payload, ts FROM changes
             WHERE ts > ? ORDER BY ts LIMIT 500',
            array($since));
        return array(
            'changes' => $rows,
            'ts'      => time(),
        );
    }
}
