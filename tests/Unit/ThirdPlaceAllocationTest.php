<?php

namespace Tests\Unit;

use App\Support\ThirdPlaceAllocation;
use PHPUnit\Framework\TestCase;

class ThirdPlaceAllocationTest extends TestCase
{
    private const SLOTS = ['3ADEF', '3DEF', '3ABCD', '3ABC'];

    public function test_euro_2024_real_case(): void
    {
        // Euro 2024: passano le terze di C, D, E, F. Spagna-Georgia, Inghilterra-Slovacchia, Romania-Olanda, Portogallo-Slovenia.
        $this->assertSame(
            ['3ADEF' => 'F', '3DEF' => 'E', '3ABCD' => 'D', '3ABC' => 'C'],
            ThirdPlaceAllocation::allocate(self::SLOTS, ['D', 'F', 'E', 'C']),
        );
    }

    public function test_every_euro_combination_respects_the_slots(): void
    {
        $groups = ['A', 'B', 'C', 'D', 'E', 'F'];
        foreach ($groups as $skip1) {
            foreach ($groups as $skip2) {
                if ($skip1 >= $skip2) {
                    continue;
                }
                $qualified = array_values(array_diff($groups, [$skip1, $skip2]));
                $result = ThirdPlaceAllocation::allocate(self::SLOTS, $qualified);

                $this->assertEqualsCanonicalizing($qualified, array_values($result));
                foreach ($result as $slot => $group) {
                    $this->assertStringContainsString($group, substr($slot, 1), implode('', $qualified).' '.$slot);
                }
            }
        }
    }

    public function test_fallback_without_table(): void
    {
        $this->assertSame(
            ['3AB' => 'B', '3CD' => 'C'],
            ThirdPlaceAllocation::allocate(['3AB', '3CD'], ['B', 'C']),
        );
    }
}
