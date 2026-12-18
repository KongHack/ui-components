<?php

declare(strict_types=1);

use GCWorld\UIComponents\Action;
use GCWorld\UIComponents\Bootstrap\BootstrapRenderer;
use GCWorld\UIComponents\Definition;
use GCWorld\UIComponents\Registry;
use GCWorld\UIComponents\Tone;
use GCWorld\UIComponents\UI;

require dirname(__DIR__) . '/vendor/autoload.php';

$registry = Registry::standard()
    ->register('foundry.open', new Definition('Open in Foundry', 'hammer', Tone::Success))
    ->register('foundry.reviewed', new Definition('Foundry reviewed', 'circle-check', Tone::Success))
    ->override(Action::Manage, new Definition('View & manage', 'pen-to-square', Tone::Light));

$ui = new UI($registry, new BootstrapRenderer(['foundry']));
$hackId = 82306;
$canManage = in_array('--manage', $argv ?? [], true);
$detailsUrl = '#details'; // Supply the application router's URL here.
?>
<div class="d-flex flex-wrap align-items-center gap-2">
    <?= $ui->badge('foundry.reviewed') ?>
    <?= $ui->button('foundry.open')->url('foundry://hack/' . $hackId)->small() ?>
    <?= $ui->button($canManage ? Action::Manage : Action::View)->url($detailsUrl)->outline()->small() ?>
</div>
