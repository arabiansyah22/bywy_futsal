<?php

// Load semua file Midtrans
foreach (glob(__DIR__ . '/Midtrans/*.php') as $file) {
    require_once $file;
}

// Config
\Midtrans\Config::$serverKey = 'SB-Mid-server-zl6ENUXhRV32XDGcc6Q6PMdu';
\Midtrans\Config::$clientKey = 'SB-Mid-client-0zYHvNZBdCfDbiMT';
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;