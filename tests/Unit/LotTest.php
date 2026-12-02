<?php

namespace Tests\Unit;

use App\Models\Activity;
use App\Models\Lot;
use App\Models\LotViewpoint;
use Illuminate\Database\Eloquent\Relations\HasMany;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LotTest extends TestCase
{
    #[Test]
    public function it_casts_coordinates_to_an_array(): void
    {
        $coordinates = [
            ['lat' => 14.6, 'lng' => 121.05],
            ['lat' => 14.7, 'lng' => 121.15],
        ];
        $lot = new Lot(['coordinates' => $coordinates]);

        $this->assertSame($coordinates, $lot->coordinates);
    }

    #[Test]
    public function it_has_viewpoints_and_activities(): void
    {
        $lot = new Lot();

        $this->assertInstanceOf(HasMany::class, $lot->viewpoints());
        $this->assertSame('lot_id', $lot->viewpoints()->getForeignKeyName());
        $this->assertSame(LotViewpoint::class, $lot->viewpoints()->getRelated()::class);
        $this->assertInstanceOf(HasMany::class, $lot->activities());
        $this->assertSame('lot_id', $lot->activities()->getForeignKeyName());
        $this->assertSame(Activity::class, $lot->activities()->getRelated()::class);
    }
}
