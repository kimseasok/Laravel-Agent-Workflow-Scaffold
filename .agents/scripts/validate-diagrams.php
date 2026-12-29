<?php

declare(strict_types=1);

// php .agents/scripts/validate-diagrams.php [file-or-directory ...]
// Render and inspect project diagrams in private temporary storage. No previews retained.
require __DIR__.'/render-diagrams.php';

exit(diagramMain(array_slice($argv, 1), null));
