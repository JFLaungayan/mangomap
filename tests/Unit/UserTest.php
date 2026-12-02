<?php

namespace Tests\Unit;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserTest extends TestCase
{
    #[Test]
    public function it_hashes_passwords_and_hides_secrets_from_serialized_output(): void
    {
        $user = new User([
            'username' => 'mango-user',
            'email' => 'mango@example.com',
            'password' => 'plain-text-password',
            'role' => 'user',
            'status' => 'active',
        ]);

        $this->assertTrue(Hash::check('plain-text-password', $user->password));
        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }

    #[Test]
    public function it_has_activities_it_created(): void
    {
        $relation = (new User())->createdActivities();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertSame('created_by', $relation->getForeignKeyName());
        $this->assertSame(Activity::class, $relation->getRelated()::class);
    }
}
