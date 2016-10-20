mobilekit-api
=============

PHP backend for the MobileKit mobile apps (2016).
Device registration, change sync and push tokens.

Endpoints
---------
    POST /api/v1/devices      {app, model, os} -> {device_id}
    GET  /api/v1/sync?since=  -> {changes, ts}
    POST /api/v1/push-tokens  {device_id, token}

Layout
------
    public/index.php   front controller
    lib/Database.php   PDO wrapper
    lib/Devices.php    device registry
    lib/Sync.php       change-log pull, 500 per page

Run (dev)
---------

    cp config/config.example.php config/config.php
    php -S localhost:8080 -t public

Status: legacy. The mobilekit 1.x apps kept running on
it until 2019, when the backends moved to Go.
