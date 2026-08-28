<?php
namespace Components\Psrsearch\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Components\Psrsearch\Models\PlotsTranche;

/**
 * F28: PlotsTranche::offset() (and offsetSet) did `throw OutOfBoundsException;`
 * — a bareword, which on PHP 8 is a fatal Error (undefined constant / "Can
 * only throw objects"), not the intended exception. These tests pin that an
 * out-of-range offset raises a real \OutOfBoundsException.
 *
 * The constructor is pure (no DB), so this is a plain unit test.
 */
class PlotsTrancheOffsetTest extends TestCase
{
	public function testOutOfRangeOffsetThrowsOutOfBoundsException(): void
	{
		$t = new PlotsTranche(1, 1);   // empty tranche, count = 0
		$this->expectException(\OutOfBoundsException::class);
		$t->offset(5);                 // 5 > count(0) -> out of range
	}

	public function testInRangeOffsetDoesNotThrow(): void
	{
		$t = new PlotsTranche(1, 1);
		$t->offset(-1);                // -1 is the "before first" sentinel, allowed
		$t->offset(0);                 // 0 == count is allowed by the guard
		$this->assertSame(0, $t->current);
	}

	public function testOutOfRangeOffsetSetThrowsOutOfBoundsException(): void
	{
		$t = new PlotsTranche(1, 1);
		$this->expectException(\OutOfBoundsException::class);
		$t[7] = 'x';                   // offset 7, not set and != count -> out of range
	}
}
