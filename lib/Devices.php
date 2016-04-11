<?php
/**
 * Device registry: one row per app device.
 */
class Devices {
    public static function register($data) {
        $id = self::newId();
        Database::run(
            'INSERT INTO devices (id, app, model, os, created_at)
             VALUES (?, ?, ?, ?, NOW())',
            array($id, $data['app'], $data['model'], $data['os']));
        return array('device_id' => $id, 'ts' => time());
    }

    public static function savePushToken($deviceId, $token) {
        Database::run(
            'UPDATE devices SET push_token = ? WHERE id = ?',
            array($token, $deviceId));
        return array('ok' => true);
    }

    private static function newId() {
        return substr(md5(uniqid('', true)), 0, 24);
    }
}
