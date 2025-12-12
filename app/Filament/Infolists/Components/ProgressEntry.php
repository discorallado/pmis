<?php

namespace App\Filament\Infolists\Components;

use Filament\Infolists\Components\Entry;
use Filament\Support\Components\Contracts\HasEmbeddedView;

class ProgressEntry extends Entry implements HasEmbeddedView
{
    // protected string $view = 'filament.infolists.components.progress-entry';
    public function toEmbeddedHtml(): string
    {
        ob_start(); ?>

        <div class="progress-bar">
            <div class="progress-bar-value" style="width: <?= e($this->getState()) ?>%;">
                <?= e($this->getState()) ?>
            </div>
        </div>


<?php return ob_get_clean();
    }
}
