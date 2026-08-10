<?php
// app/Observers/ChurchObserver.php

namespace App\Observers;

use App\Models\Church;
use App\Services\EmbeddingService;

class ChurchObserver
{
    public function saved(Church $church): void
    {
        if ($church->wasChanged('embedding') && ! $church->wasChanged()) {
            return;
        }

        $text = $church->toEmbeddingText();
        $embedding = app(EmbeddingService::class)->embed($text);

        if (! empty($embedding)) {
            $church->withoutEvents(function () use ($church, $embedding) {
                $church->update(['embedding' => $embedding]);
            });
        }
    }
}