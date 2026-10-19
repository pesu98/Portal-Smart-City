<?php

return [
    // Public portal requests never extend this admin-only idle timeout.
    'idle_timeout' => (int) env('ADMIN_IDLE_TIMEOUT', 30),
];
