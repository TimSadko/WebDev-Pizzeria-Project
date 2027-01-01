<?php
/** @var ?string $error */
/** @var array $error_data */
?>

<? if(isset($error) || isset($error_data)): ?>
    <div class="alert_box" role="alert">
        <? if(!empty($error)): ?>
            <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <? endif; ?>
        <? if(!empty($error_data)): ?>
            <? foreach($error_data as $er): ?>
                <div><?= htmlspecialchars($er, ENT_QUOTES, 'UTF-8') ?></div>
            <? endforeach; ?>
        <? endif; ?>
    </div>
<? endif; ?>