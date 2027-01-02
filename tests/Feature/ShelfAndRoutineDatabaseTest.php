<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ShelfItem;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShelfAndRoutineDatabaseTest extends TestCase
{
    use RefreshDatabase;

    private function createShelfItem(User $user, string $name): ShelfItem
    {
        $category = Category::firstOrCreate([
            'name' => 'Skincare',
        ]);

        $product = $category->products()->create([
            'name' => $name,
        ]);

        return $user->shelfItems()->create([
            'product_id' => $product->id,
        ]);
    }

    public function test_shelf_item_belongs_to_user_and_product(): void
    {
        $user = User::factory()->create();

        $item = $this->createShelfItem($user, 'Cleanser');

        $this->assertEquals($user->id, $item->user->id);
        $this->assertSame('Cleanser', $item->product->name);
        $this->assertCount(1, $user->shelfItems);
    }

    public function test_routines_can_share_shelf_items_in_order(): void
    {
        $user = User::factory()->create();

        $cleanser = $this->createShelfItem($user, 'Cleanser');
        $moisturizer = $this->createShelfItem($user, 'Moisturizer');

        $morning = $user->routines()->create([
            'name' => 'Morning Routine',
            'type' => 'morning',
        ]);

        $evening = $user->routines()->create([
            'name' => 'Evening Routine',
            'type' => 'evening',
        ]);

        $morning->routineItems()->create([
            'shelf_item_id' => $moisturizer->id,
            'step_order' => 2,
        ]);

        $morning->routineItems()->create([
            'shelf_item_id' => $cleanser->id,
            'step_order' => 1,
        ]);

        $evening->routineItems()->create([
            'shelf_item_id' => $moisturizer->id,
            'step_order' => 1,
        ]);

        $this->assertEquals(
            [$cleanser->id, $moisturizer->id],
            $morning->shelfItems->pluck('id')->all()
        );

        $this->assertCount(2, $moisturizer->routines);
    }

    public function test_deleting_routine_removes_items_but_keeps_shelf(): void
    {
        $user = User::factory()->create();

        $item = $this->createShelfItem($user, 'Cleanser');

        $routine = $user->routines()->create([
            'name' => 'Morning Routine',
            'type' => 'morning',
        ]);

        $routineItem = $routine->routineItems()->create([
            'shelf_item_id' => $item->id,
            'step_order' => 1,
        ]);

        $routine->delete();

        $this->assertModelMissing($routineItem);
        $this->assertModelExists($item);
    }

    public function test_duplicate_routine_step_is_rejected(): void
    {
        $user = User::factory()->create();

        $cleanser = $this->createShelfItem($user, 'Cleanser');
        $moisturizer = $this->createShelfItem($user, 'Moisturizer');

        $routine = $user->routines()->create([
            'name' => 'Morning Routine',
            'type' => 'morning',
        ]);

        $routine->routineItems()->create([
            'shelf_item_id' => $cleanser->id,
            'step_order' => 1,
        ]);

        $this->expectException(QueryException::class);

        $routine->routineItems()->create([
            'shelf_item_id' => $moisturizer->id,
            'step_order' => 1,
        ]);
    }
}