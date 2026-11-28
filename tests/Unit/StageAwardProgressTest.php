<?php

namespace Tests\Unit;

use App\Models\LearningLevel;
use PHPUnit\Framework\TestCase;

class StageAwardProgressTest extends TestCase
{
    public function test_award_remains_locked_when_stage_has_no_lessons_or_is_incomplete(): void
    {
        $empty = LearningLevel::calculateAwardMetrics([], [1, 2]);
        $this->assertFalse($empty['unlocked']);
        $this->assertSame(0, $empty['total']);

        $partial = LearningLevel::calculateAwardMetrics([10, 11, 12], [10, 12]);
        $this->assertFalse($partial['unlocked']);
        $this->assertSame(2, $partial['completed']);
        $this->assertSame(1, $partial['remaining']);
        $this->assertSame(67, $partial['percentage']);
    }

    public function test_award_unlocks_when_all_stage_lessons_are_completed(): void
    {
        $complete = LearningLevel::calculateAwardMetrics([10, 11], [11, 10, 99]);

        $this->assertTrue($complete['unlocked']);
        $this->assertSame(2, $complete['total']);
        $this->assertSame(2, $complete['completed']);
        $this->assertSame(0, $complete['remaining']);
        $this->assertSame(100, $complete['percentage']);
    }
}
