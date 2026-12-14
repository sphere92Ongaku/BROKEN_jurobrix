<?php
// Maintenance access is managed through the database by the site operator.
// The old public hardcoded bypass key has been retired.
http_response_code(410);
header('Content-Type: text/plain; charset=utf-8');
exit("Maintenance bypass has been disabled. Contact the site administrator.");
