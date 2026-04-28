<?php

namespace Database\Factories;

use App\Models\Visitor;
use App\Models\VisitorVisit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class VisitorVisitFactory extends Factory
{
    protected $model = VisitorVisit::class;

    public function definition(): array
    {
        $entryAt = Carbon::instance($this->faker->dateTimeBetween('-1 year', 'now'));
        $exitAt = $this->faker->boolean(85)
            ? $entryAt->copy()->addMinutes($this->faker->numberBetween(30, 480))
            : null;

        return [
            'visitor_id' => Visitor::factory(),
            'entry_at'   => $entryAt,
            'exit_at'    => $exitAt,
        ];
    }
}
