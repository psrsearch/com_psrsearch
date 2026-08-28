<?php
namespace Components\Psrsearch\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Components\Psrsearch\Models\Certifications;

/**
 * Pure-logic tests for Certifications::evaluate_answer() — the per-level answer
 * check ported from the Flask certification app (views.py). No database.
 *
 * This is the risky part of the migration: the five levels each score an answer
 * differently, and the "full"/"singlepulse" levels gate on an average sub-plot
 * score with a 2.0 threshold that is easy to get subtly wrong. Each case here
 * encodes one row of the truth table in CERT_MIGRATION_PLAN.md §5.
 *
 * Contract of evaluate_answer($cert_name, $plot, $answer):
 *   returns ['correct' => bool, 'category' => 'success'|'warning', 'feedback' => string]
 *   - $plot   : the certification_plot answer key (pulsar/rfi/noise/jname/hint_text/plot_type)
 *   - $answer : the member's submission (type, jname, and sub-scores)
 *   - on a wrong answer the feedback surfaces the plot's hint_text where the
 *     original app did.
 */
class CertificationEvaluateTest extends TestCase
{
	/** Convenience: a certification_plot answer key with sensible defaults. */
	private function plot(array $over = []): array
	{
		return array_merge([
			'pulsar' => 0, 'rfi' => 0, 'noise' => 0,
			'jname' => '', 'hint_text' => 'HINT', 'plot_type' => 'prepfold',
		], $over);
	}

	private function assertCorrect(array $r): void
	{
		$this->assertTrue($r['correct'], 'expected a correct verdict');
		$this->assertSame('success', $r['category']);
	}

	private function assertWrong(array $r, bool $expectHint = true): void
	{
		$this->assertFalse($r['correct'], 'expected an incorrect verdict');
		$this->assertSame('warning', $r['category']);
		if ($expectHint) {
			$this->assertStringContainsString('HINT', $r['feedback'], 'wrong answer should surface the hint');
		}
	}

	// ---- Level 1: pulsar -------------------------------------------------

	public function testPulsarCorrectWhenPulsarAndSaidPulsar(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('pulsar',
			$this->plot(['pulsar' => 1]), ['type' => 'pulsar']));
	}

	public function testPulsarCorrectWhenNoiseAndSaidNoise(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('pulsar',
			$this->plot(['noise' => 1]), ['type' => 'noise']));
	}

	public function testPulsarWrongWhenPulsarButSaidNoise(): void
	{
		$this->assertWrong(Certifications::evaluate_answer('pulsar',
			$this->plot(['pulsar' => 1]), ['type' => 'noise']));
	}

	// ---- Level 3: rfi ----------------------------------------------------

	public function testRfiCorrectWhenRfiAndSaidRfi(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('rfi',
			$this->plot(['rfi' => 1]), ['type' => 'RFI']));
	}

	public function testRfiCorrectWhenNoiseAndSaidNoise(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('rfi',
			$this->plot(['noise' => 1]), ['type' => 'noise']));
	}

	public function testRfiWrongWhenNoiseButSaidRfi(): void
	{
		$this->assertWrong(Certifications::evaluate_answer('rfi',
			$this->plot(['noise' => 1]), ['type' => 'RFI']));
	}

	// ---- Level 2: knownpulsar -------------------------------------------

	public function testKnownPulsarCorrectOnExactMatch(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('knownpulsar',
			$this->plot(['jname' => 'J1234+56']), ['jname' => 'J1234+56']));
	}

	public function testKnownPulsarCorrectIgnoresLeadingSpace(): void
	{
		// Flask lstrip()s the submitted name.
		$this->assertCorrect(Certifications::evaluate_answer('knownpulsar',
			$this->plot(['jname' => 'J1234+56']), ['jname' => '   J1234+56']));
	}

	public function testKnownPulsarWrongOnMismatch(): void
	{
		$this->assertWrong(Certifications::evaluate_answer('knownpulsar',
			$this->plot(['jname' => 'J1234+56']), ['jname' => 'J9999+99']));
	}

	// ---- Level 4: full (4 sub-scores, avg threshold 2.0) ----------------

	private function fullAnswer(string $type, $b, $dm, $pt, $pf, string $jname = ''): array
	{
		return ['type' => $type, 'jname' => $jname,
			'bestprofile' => $b, 'dm' => $dm, 'phasetime' => $pt, 'phasefreq' => $pf];
	}

	public function testFullNoiseWithLowAvgIsCorrect(): void
	{
		// noise plot, said noise, all sub-scores "Not a Pulsar" (1) -> avg 1.0 <= 2.0
		$this->assertCorrect(Certifications::evaluate_answer('full',
			$this->plot(['noise' => 1]), $this->fullAnswer('noise', 1, 1, 1, 1)));
	}

	public function testFullNoiseWithHighAvgIsWrong(): void
	{
		// correct type but sub-scores too high (all 3 -> avg 3.0 > 2.0)
		$r = Certifications::evaluate_answer('full',
			$this->plot(['noise' => 1]), $this->fullAnswer('noise', 3, 3, 3, 3));
		$this->assertWrong($r, false);
		$this->assertStringContainsStringIgnoringCase('too high', $r['feedback']);
	}

	public function testFullPulsarWithHighAvgAndRightNameIsCorrect(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('full',
			$this->plot(['pulsar' => 1, 'jname' => 'J0006+18']),
			$this->fullAnswer('pulsar', 3, 3, 3, 3, 'J0006+18')));
	}

	public function testFullPulsarWithLowAvgIsWrong(): void
	{
		$r = Certifications::evaluate_answer('full',
			$this->plot(['pulsar' => 1, 'jname' => 'J0006+18']),
			$this->fullAnswer('pulsar', 1, 1, 1, 1, 'J0006+18'));
		$this->assertWrong($r, false);
		$this->assertStringContainsStringIgnoringCase('too low', $r['feedback']);
	}

	public function testFullPulsarWrongNameIsWrong(): void
	{
		$this->assertWrong(Certifications::evaluate_answer('full',
			$this->plot(['pulsar' => 1, 'jname' => 'J0006+18']),
			$this->fullAnswer('pulsar', 3, 3, 3, 3, 'J9999+99')));
	}

	public function testFullAvgExactlyTwoIsBoundaryCorrectForNoise(): void
	{
		// avg == 2.0 is NOT "> 2.0", so a noise call with avg 2.0 is correct.
		$this->assertCorrect(Certifications::evaluate_answer('full',
			$this->plot(['noise' => 1]), $this->fullAnswer('noise', 2, 2, 2, 2)));
	}

	public function testFullAvgExactlyTwoIsBoundaryCorrectForPulsar(): void
	{
		// avg == 2.0 is NOT "< 2.0", so a pulsar call with avg 2.0 and right name is correct.
		$this->assertCorrect(Certifications::evaluate_answer('full',
			$this->plot(['pulsar' => 1, 'jname' => 'J0006+18']),
			$this->fullAnswer('pulsar', 2, 2, 2, 2, 'J0006+18')));
	}

	// ---- Level 5: singlepulse (3 sub-scores, avg threshold 2.0) ---------

	private function spAnswer(string $type, $npdm, $dm, $sndm, string $jname = ''): array
	{
		return ['type' => $type, 'jname' => $jname, 'npdm' => $npdm, 'dm' => $dm, 'sndm' => $sndm];
	}

	public function testSinglepulseRfiLowAvgIsCorrect(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('singlepulse',
			$this->plot(['rfi' => 1]), $this->spAnswer('RFI', 1, 1, 1)));
	}

	public function testSinglepulseRfiHighAvgIsWrong(): void
	{
		$r = Certifications::evaluate_answer('singlepulse',
			$this->plot(['rfi' => 1]), $this->spAnswer('RFI', 3, 3, 3));
		$this->assertWrong($r, false);
		$this->assertStringContainsStringIgnoringCase('too high', $r['feedback']);
	}

	public function testSinglepulsePulsarHighAvgRightNameIsCorrect(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('singlepulse',
			$this->plot(['pulsar' => 1, 'jname' => 'J2000+00']),
			$this->spAnswer('pulsar', 3, 3, 3, 'J2000+00')));
	}

	public function testSinglepulseAvgExactlyTwoIsBoundaryCorrect(): void
	{
		$this->assertCorrect(Certifications::evaluate_answer('singlepulse',
			$this->plot(['noise' => 1]), $this->spAnswer('noise', 2, 2, 2)));
	}
}
