<?php

namespace Tests\Unit;

use App\Models\Lot;
use App\Models\LotViewpoint;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LotViewpointTest extends TestCase
{
    #[Test]
    public function it_casts_coordinates_to_an_array(): void
    {
        $coordinates = ['lat' => 14.6, 'lng' => 121.05];
        $viewpoint = new LotViewpoint(['coordinates' => $coordinates]);

        $this->assertSame($coordinates, $viewpoint->coordinates);
    }

    #[Test]
    public function it_belongs_to_a_lot(): void
    {
        $viewpoint = new LotViewpoint();
        $relation = $viewpoint->lot();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertSame('lot_id', $relation->getForeignKeyName());
        $this->assertSame(Lot::class, $relation->getRelated()::class);
    }
}
