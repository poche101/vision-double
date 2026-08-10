<?php
// app/Console/Commands/BackfillEmbeddings.php

namespace App\Console\Commands;

use App\Models\Church;
use App\Models\FirstTimer;
use App\Services\EmbeddingService;
use Illuminate\Console\Command;

class BackfillEmbeddings extends Command
{
    protected $signature = 'embeddings:backfill {--fresh : Re-embed rows that already have an embedding}';

    protected $description = 'Generate Voyage embeddings for all First Timers and Churches';

    public function handle(EmbeddingService $embedder): int
    {
        $fresh = $this->option('fresh');

        $this->backfill(FirstTimer::query(), $embedder, $fresh, 'First Timers');
        $this->backfill(Church::query(), $embedder, $fresh, 'Churches');

        $this->info('Done.');
        return self::SUCCESS;
    }

    protected function backfill($query, EmbeddingService $embedder, bool $fresh, string $label): void
    {
        if (! $fresh) {
            $query->whereNull('embedding');
        }

        $records = $query->get();

        if ($records->isEmpty()) {
            $this->info("No {$label} need embedding.");
            return;
        }

        $this->info("Embedding {$records->count()} {$label}...");
        $bar = $this->output->createProgressBar($records->count());

        // Batch in chunks of 50 to respect API limits and go faster than one-by-one
        foreach ($records->chunk(50) as $chunk) {
            $texts = $chunk->map(fn ($r) => $r->toEmbeddingText())->all();
            $embeddings = $embedder->embedBatch($texts);

            if (count($embeddings) !== $chunk->count()) {
                $this->warn("\nBatch embedding count mismatch — falling back to one-by-one for this chunk.");
                foreach ($chunk as $record) {
                    $embedding = $embedder->embed($record->toEmbeddingText());
                    if (! empty($embedding)) {
                        $record->withoutEvents(fn () => $record->update(['embedding' => $embedding]));
                    }
                    $bar->advance();
                }
                continue;
            }

            foreach ($chunk->values() as $i => $record) {
                $record->withoutEvents(fn () => $record->update(['embedding' => $embeddings[$i]]));
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine();
    }
}