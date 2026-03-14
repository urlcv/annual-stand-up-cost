<?php

declare(strict_types=1);

namespace URLCV\AnnualStandUpCost\Laravel;

use App\Tools\Contracts\ToolInterface;

/**
 * Laravel tool adapter for the Annual Stand-up Cost Calculator.
 * Frontend-only: all logic runs in the browser via Alpine.js.
 */
class AnnualStandUpCostCalculatorTool implements ToolInterface
{
    public function slug(): string
    {
        return 'annual-stand-up-cost';
    }

    public function name(): string
    {
        return 'Annual stand-up cost calculator';
    }

    public function summary(): string
    {
        return 'Estimate your team’s yearly spend on daily stand-ups: attendees × duration × salary (compare 10 vs 20 min) × 48 weeks. “Your daily stand-ups cost the company £X per year.”';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Annual stand-up cost calculator

See how much your team spends on stand-ups every year. Enter attendee count, average salary, and stand-up duration (e.g. 10 or 20 min) — the tool shows **“Your daily stand-ups cost the company £X per year.”**

### Inputs

- **Attendees** — number of people in the stand-up
- **Average salary per person** — annual salary (defaults to GBP; currency symbol can be changed)
- **Stand-up duration** — minutes per stand-up (e.g. 10 vs 20 to compare)
- **Working weeks per year** — used to derive hourly rate from salary (default 48)

### Output

- Bold headline: **“Your daily stand-ups cost the company £X per year.”**
- Optional breakdown: cost per stand-up, per person, and per week
- Copy-to-clipboard for the headline

### Why it resonates

Daily stand-ups are sacred in agile, but they add up. This calculator makes the invisible cost visible — perfect for justifying async updates, shorter formats, or skip days. Share the number in retros, sprint reviews, or leadership decks.
MD;
    }

    public function categories(): array
    {
        return ['productivity'];
    }

    public function tags(): array
    {
        return ['stand-up', 'meetings', 'cost', 'salary', 'productivity', 'agile'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'annual-stand-up-cost::annual-stand-up-cost';
    }

    public function rateLimitPerMinute(): int
    {
        return 30;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 105;
    }
}
