<?php
$scenePath = '/js/views/events/' . $data['seasonalEvent'] . '.js';
$controllerPath = '/js/controllers/SeasonalEventController.js';
?>
<div class="seasonal-event" aria-hidden="true" inert
     data-scene="<?= $scenePath ?>?v=<?= filemtime(PUBLIC_PATH . $scenePath) ?>"></div>
<script type="module" src="<?= $controllerPath ?>?v=<?= filemtime(PUBLIC_PATH . $controllerPath) ?>"></script>
