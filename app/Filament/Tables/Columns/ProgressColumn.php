<?php

namespace App\Filament\Tables\Columns;

use Filament\Support\Components\Contracts\HasEmbeddedView;
use Filament\Tables\Columns\Column;

class ProgressColumn extends Column implements HasEmbeddedView
{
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
