<?php

namespace Tests\Unit;

use App\Models\Activity;
use App\Models\Lot;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    #[Test]
    public function it_casts_the_scheduled_date_to_a_date_value(): void
    {
        $activity = new Activity([
            'scheduled_date' => '2026-11-18',
        ]);

        $this->assertSame('2026-11-18', $activity->scheduled_date->format('Y-m-d'));
    }

    #[Test]
    public function it_belongs_to_a_lot_and_creator(): void
    {
        $activity = new Activity();

        $this->assertInstanceOf(BelongsTo::class, $activity->lot());
        $this->assertSame('lot_id', $activity->lot()->getForeignKeyName());
        $this->assertInstanceOf(BelongsTo::class, $activity->creator());
        $this->assertSame('created_by', $activity->creator()->getForeignKeyName());
        $this->assertSame(Lot::class, $activity->lot()->getRelated()::class);
        $this->assertSame(User::class, $activity->creator()->getRelated()::class);
    }
}
