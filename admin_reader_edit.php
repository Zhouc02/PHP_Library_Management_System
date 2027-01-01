<?php
require __DIR__ . '/profile.php';
requireRole('admin');
profileForm(positiveId($_GET['id'] ?? null, 2147483647), true);
