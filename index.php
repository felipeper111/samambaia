<?php
// Serve the static site. Overrides any index.php left from the old cPanel install.
readfile(__DIR__ . "/index.html");
