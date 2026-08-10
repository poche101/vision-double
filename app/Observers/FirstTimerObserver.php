<?php
// app/Observers/FirstTimerObserver.php

namespace App\Observers;

use App\Models\FirstTimer;
use App\Services\EmbeddingService;

class FirstTimerObserver
{
    public function saved(FirstTimer $firstTimer): void
    {
        // Avoid infinite loop: only re-embed if something other than the embedding itself changed
        if ($firstTimer->wasChanged('embedding') && ! $firstTimer->wasChanged()) {
            return;
        }

        $text = $firstTimer->toEmbeddingText();
        $embedding = app(EmbeddingService::class)->embed($text);

        if (! empty($embedding)) {
            $firstTimer->withoutEvents(function () use ($firstTimer, $embedding) {
                $firstTimer->update(['embedding' => $embedding]);
            });
        }
    }
}