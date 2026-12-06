<?php
// The old tokenless onboarding form lived here; it let anyone upload files.
// Candidates now use the token link (public/onboarding.php) that HR issues.
header('Location: login');
exit;
