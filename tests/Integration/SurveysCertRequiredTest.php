<?php
namespace Components\Psrsearch\Tests\Integration;

use Components\Psrsearch\Tests\DatabaseTestCase;
use Components\Psrsearch\Models\Surveys;

/**
 * F31: search.php's cert-required pre-flight checked $survey['cert_required']
 * but never defined $survey, so the check always evaluated false. The fix
 * loads the survey via Surveys::survey(); this pins that survey() exposes
 * cert_required so the corrected check keys on the right field.
 */
class SurveysCertRequiredTest extends DatabaseTestCase
{
	public function testSurveyExposesCertRequired(): void
	{
		$this->insertRow('surveys', [
			'survey_id'      => 1,
			'alias'          => 's1',
			'title'          => 'S1',
			'grade_nmembers' => 5,
			'grade_nteams'   => 5,
			'cert_required'  => 1,
		]);

		$survey = Surveys::survey(1);

		$this->assertNotEmpty($survey);
		$this->assertArrayHasKey('cert_required', $survey);
		$this->assertSame(1, (int) $survey['cert_required']);
	}
}
