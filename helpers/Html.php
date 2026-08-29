<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Helpers;

class Html
{
	static function survey_activity_navbar($active, $alias)
	{
		$summary = ($active == 'summary') ? " id ='nav-active'" : '';
		$plots = ($active == 'all') ? " id ='nav-active'" : '';
		$bestplots = ($active == 'best') ? " id ='nav-active'" : '';
		$knownpulsars = ($active == 'knownpulsars') ? " id ='nav-active'" : '';
		$rfi = ($active == 'rfi') ? " id ='nav-active'" : '';
		$noise = ($active == 'noise') ? " id ='nav-active'" : '';
		$newpulsars = ($active == 'newpulsars') ? " id ='nav-active'" : '';
		$maybe = ($active == 'maybe') ? " id ='nav-active'" : '';

		if ($alias == null)
		{
			return;
		}

		echo "<nav class='activity'>
			<div$plots><a href='/psrsearch/surveys/$alias/plots/all'>All Plots</a></div>
			<div$bestplots><a href='/psrsearch/surveys/$alias/plots/best'>Best Plots</a></div>
			<div$noise><a href='/psrsearch/surveys/$alias/plots/noise'>Noise</a></div>
			<div$rfi><a href='/psrsearch/surveys/$alias/plots/rfi'>RFI</a></div>
			<div$maybe><a href='/psrsearch/surveys/$alias/plots/maybe'>Maybe</a></div>
			<div$knownpulsars><a href='/psrsearch/surveys/$alias/plots/knownpulsars'>Known Pulsars</a></div>
			<div$newpulsars><a href='/psrsearch/surveys/$alias/plots/newpulsars'>New Pulsars</a></div>
		</nav>";
	}



	static function team_activity_navbar($active, $team_id)
	{
		$summary = ($active == 'summary') ? " id ='nav-active'" : '';
		$plots = ($active == 'all') ? " id ='nav-active'" : '';
		$bestplots = ($active == 'best') ? " id ='nav-active'" : '';
		$knownpulsars = ($active == 'knownpulsars' || $active == 'known') ? " id ='nav-active'" : '';
		$rfi = ($active == 'rfi') ? " id ='nav-active'" : '';
		$noise = ($active == 'noise') ? " id ='nav-active'" : '';
		$maybe = ($active == 'maybe') ? " id ='nav-active'" : '';
		$newpulsars = ($active == 'newpulsars' || $active == 'new') ? " id ='nav-active'" : '';


		if ($team_id == null)
		{
			$slug = 'myteam';
		}
		else
		{
			$slug = "$team_id";
		}

		echo "<nav class='activity'>
			<div$plots><a href='/psrsearch/teams/$slug/plots/all'>All Plots</a></div>
			<div$bestplots><a href='/psrsearch/teams/$slug/plots/best'>Best Plots</a></div>
			<div$knownpulsars><a href='/psrsearch/teams/$slug/plots/knownpulsars'>Known Pulsars</a></div>
			<div$newpulsars><a href='/psrsearch/teams/$slug/plots/newpulsars'>New Pulsars</a></div>
			<div$rfi><a href='/psrsearch/teams/$slug/plots/rfi'>RFI</a></div>
			<div$noise><a href='/psrsearch/teams/$slug/plots/noise'>Noise</a></div>
			<div$maybe><a href='/psrsearch/teams/$slug/plots/maybe'>Maybe</a></div>
		</nav>";
	}

	static function teammember_activity_navbar($active, $team_id, $member_id)
	{
		$summary = ($active == 'summary') ? " id ='nav-active'" : '';
		$plots = ($active == 'all') ? " id ='nav-active'" : '';
		$bestplots = ($active == 'best') ? " id ='nav-active'" : '';
		$knownpulsars = ($active == 'knownpulsars' || $active == 'known') ? " id ='nav-active'" : '';
		$rfi = ($active == 'rfi') ? " id ='nav-active'" : '';
		$maybe = ($active == 'maybe') ? " id ='nav-active'" : '';
		$noise = ($active == 'noise') ? " id ='nav-active'" : '';
		$newpulsars = ($active == 'newpulsars' || $active == 'new') ? " id ='nav-active'" : '';

		echo "<nav class='activity'>
			<div$plots><a href='/psrsearch/teams/$team_id/$member_id/plots/all'>All Plots</a></div>
			<div$bestplots><a href='/psrsearch/teams/$team_id/$member_id/plots/best'>Best Plots</a></div>
			<div$knownpulsars><a href='/psrsearch/teams/$team_id/$member_id/plots/knownpulsars'>Known Pulsars</a></div>
			<div$newpulsars><a href='/psrsearch/teams/$team_id/$member_id/plots/newpulsars'>New Pulsars</a></div>
			<div$rfi><a href='/psrsearch/teams/$team_id/$member_id/plots/rfi'>RFI</a></div>
			<div$noise><a href='/psrsearch/teams/$team_id/$member_id/plots/noise'>Noise</a></div>
			<div$maybe><a href='/psrsearch/teams/$team_id/$member_id/plots/maybe'>Maybe</a></div>
		</nav>";
	}

	static function activity_navbar($active, $member_id)
	{
		$summary = ($active == 'summary') ? " id ='nav-active'" : '';
		$plots = ($active == 'all') ? " id ='nav-active'" : '';
		$bestplots = ($active == 'best') ? " id ='nav-active'" : '';
		$known = ($active == 'known' || $active == 'knownpulsars') ? " id ='nav-active'" : '';
		$rfi = ($active == 'rfi') ? " id ='nav-active'" : '';
		$noise = ($active == 'noise') ? " id ='nav-active'" : '';
		$new = ($active == 'new' || $active == 'newpulsars') ? " id ='nav-active'" : '';
		$maybe = ($active == 'maybe') ? " id ='nav-active'" : '';


		if ($member_id == null)
		{
			$slug = '';
		}
		else
		{
			$slug = "$member_id";
		}

		echo "	<nav class='activity'>
			<div$plots><a href='/psrsearch/activity/$slug/all'>All Plots</a></div>
			<div$bestplots><a href='/psrsearch/activity/$slug/best'>Best Plots</a></div>
			<div$known><a href='/psrsearch/activity/$slug/knownpulsars'>Known Pulsars</a></div>
			<div$new><a href='/psrsearch/activity/$slug/newpulsars'>New Pulsars</a></div>
			<div$rfi><a href='/psrsearch/activity/$slug/rfi'>RFI</a></div>
			<div$noise><a href='/psrsearch/activity/$slug/noise'>Noise</a></div>
			<div$maybe><a href='/psrsearch/activity/$slug/maybe'>Maybe</a></div>
		</nav>";
	}

	static function psrsearch_navbar($active, $role = 'student')
	{
		$dashboard = ($active == 'dashboard') ? " id='nav-active'" : '';
		$plots = ($active == 'plots') ? " id='nav-active'" : '';
		$activity = ($active == 'activity') ? " id='nav-active'" : '';
		$teams = ($active == 'teams') ? " id='nav-active'" : '';
		$search = ($active == 'search') ? " id='nav-active'" : '';
		$faq = ($active == 'faq') ? " id='nav-active'" : '';
		$profile = ($active == 'profile') ? " id='nav-active'" : '';

		if ($role == 'student')
		{
			$teams_menu = "<div$teams><a href='/psrsearch/teams/view'>Teams</a></div>";
		}
		else if ($role == 'teacher')
		{
			$teams_menu = "<div$teams><a href='/psrsearch/teams/manage'>My Teams</a></div>";
		}
		return;
		echo "	<nav class='psr'>
		<div$dashboard><a href='/psrsearch/dashboard'>Dashboard</a></div>
		<div$profile><a href='/psrsearch/profile'>Profile</a></div>
		<div$plots><a href='/psrsearch/plots'>Plots</a></div>
		<div$activity><a href='/psrsearch/activity'>Activity</a></div>
		<div$teams><a href='/psrsearch/teams'>Teams</a></div>
		<div$search><a href='/psrsearch/search'>Search</a></div>
		<div$faq><a href='/psrsearch/faq'>FAQ</a></div>
		
	</nav>";
	}

	static function team_navbar($active, $team_id, $manager=false)
	{
		$summary = ($active == 'summary') ? " id='nav-active'" : '';
		$plots  = ($active == 'plots') ? " id='nav-active'" : '';
		$manage  = ($active == 'manage') ? " id='nav-active'" : '';

		echo "		<nav class='teams'>
			<div$summary><a href='/psrsearch/teams/$team_id'>Summary</a></div>
			<div$plots><a href='/psrsearch/teams/$team_id/plots'>Plots</a></div>";

		if ($manage || $manager)
		{
			echo "	<div$manage><a href='/psrsearch/teams/$team_id/manage'>Manage</a></div>";
		}

		echo "</nav>";
	}

	static function admin_navbar($active)
	{
		$teams = ($active == 'teams') ? " id='nav-active'" : '';
		$teachers = ($active == 'requests') ? " id='nav-active'" : '';
		$members = ($active == 'members') ? " id='nav-active'" : '';
		$schools = ($active == 'schools') ? " id='nav-active'" : '';
		// 'certifications' kept as an accepted active key for the training editor,
		// which still lives under the certifications routes.
		$trainings = ($active == 'trainings' || $active == 'certifications') ? " id='nav-active'" : '';

		echo "		<nav class='admin'>
			<div$members><a href='/psrsearch/admin/members'>Members</a></div>
			<div$teams><a href='/psrsearch/admin/teams'>Teams</a></div>
			<div$trainings><a href='/psrsearch/admin/trainings'>Trainings</a></div>
			<div$teachers><a href='/psrsearch/admin/requests'>Requests</a></div>
			<div$schools><a href='/psrsearch/admin/schools'>Schools</a></div>
		</nav>";
	}

	static function cert_admin_navbar($active)
	{
		$content  = ($active == 'content')  ? " class='is-active'" : '';
		$progress = ($active == 'progress') ? " class='is-active'" : '';

		echo "		<nav class='cadmin-subnav'>
			<a$content href='/psrsearch/admin/certifications'>Content</a>
			<a$progress href='/psrsearch/admin/certifications/progress'>Member progress</a>
		</nav>";
	}

	/**
	 * Focused section header for the certification admin area: a back link to
	 * the main admin, the section title, and the Content / Member-progress tabs.
	 * Replaces the generic admin navbar within this section (drill-in pattern).
	 */
	static function cert_admin_header($active, $training = null, $base = null)
	{
		$content  = ($active == 'content')  ? ' cadmin-tab is-active' : ' cadmin-tab';
		$progress = ($active == 'progress') ? ' cadmin-tab is-active' : ' cadmin-tab';

		$title = $training ? htmlspecialchars($training['title']) : 'Certifications';
		$base  = $base ?: '/psrsearch/admin/certifications';

		echo "	<div class='cadmin-sectionbar'>
		<a class='cadmin-back' href='/psrsearch/admin/trainings'>&larr; Trainings</a>
		<span class='cadmin-section-title'>" . $title . "</span>
		<nav class='cadmin-tabs'>
			<a class='$content' href='$base'>Content</a>
			<a class='$progress' href='$base/progress'>Member progress</a>
		</nav>
	</div>";
	}

	/**
	 * Quick-nav pills for the certification levels, used on the content pages so
	 * an admin can jump between levels without returning to the overview.
	 *
	 * @param  array  $certs        rows with id, cert_type, cert_name
	 * @param  int    $current_id   the level currently being viewed (highlighted)
	 */
	static function cert_level_pills($certs, $current_id)
	{
		$out = "	<nav class='cadmin-levels' aria-label='Certification levels'>
		<span class='cadmin-levels__label'>Levels</span>
		<a class='cadmin-level" . (!$current_id ? " is-active" : "") . "' href='/psrsearch/admin/certifications'>All</a>";

		foreach ($certs as $c)
		{
			$active = ((int) $c['id'] === (int) $current_id) ? ' is-active' : '';
			$out .= "\n\t\t<a class='cadmin-level$active' href='/psrsearch/admin/certifications/level/" . (int) $c['id'] . "'>"
				. (int) $c['cert_type'] . ' &middot; ' . htmlspecialchars($c['cert_name']) . '</a>';
		}

		$out .= "\n\t</nav>";

		echo $out;
	}

	static function requests_navbar($active)
	{
		$all = ($active == 'all') ? " id='nav-active'" : '';
		$roles = ($active == 'roles') ? " id='nav-active'" : '';
		$teams = ($active == 'teams') ? " id='nav-active'" : '';
		$surveys = ($active == 'surveys') ? " id='nav-active'" : '';

		echo "		<nav class='activity'>
			<div$all><a href='/psrsearch/admin/requests'>All</a></div>
			<div$roles><a href='/psrsearch/admin/requests/roles'>Roles</a></div>
			<div$teams><a href='/psrsearch/admin/requests/teams'>Teams</a></div>
			<div$surveys><a href='/psrsearch/admin/requests/surveys'>Surveys</a></div>
		</nav>";
	}


	static function member_type_badge($member_type)
	{
		if (($member_type == 'student') || ($member_type == 'member'))
		{
			$class = 'chip student';
			$text = 'Team Member';
		}
		else if (($member_type == 'teacher') || ($member_type == 'leader'))
		{
			$class = 'chip teacher';
			$text = 'Team Leader';
		}
		else if ($member_type == 'mentor')
		{
			$class = 'chip mentor';
			$text = 'Mentor';
		}
		else if ($member_type == 'astronomer')
		{
			$class = 'chip astronomer';
			$text = 'Astronomer';
		}
		else if ($member_type == 'Admin')
		{
			$class = 'chip admin';
			$text = 'Admin';
		}
		else
		{
			$class = 'chip guest';
			$text = 'Guest';
		}
		echo "<span class='$class'>$text</span>";
	}

    static function survey_experience($experience)
	{
		switch($experience)
		{
			case 0: echo "None (0)"; break;
			case 1: echo "Novice (1)"; break;
			case 2: echo "Advanced Beginner (2)"; break;
			case 3: echo "Competent (3)"; break;
			case 4: echo "Proficient (4)"; break;
			case 5: echo "Expert (5)"; break;
			default: echo "($experience)"; break;
		}
	}
	static function role_badge($role)
	{
		if ($role == 'team_member')
		{
			$class = 'chip student';
			$text = 'Team Member';
		}
		else if ($role == 'team_leader')
		{
			$class = 'chip teacher';
			$text = 'Team Leader';
		}
		else if ($role == 'team_mentor')
		{
			$class = 'chip mentor';
			$text = 'Team Mentor';
		}
		else if ($role == 'survey_member')
		{
			$class = 'chip student';
			$text = 'Survey Member';
		}
		else if ($role == 'survey_manager')
		{
			$class = 'chip teacher';
			$text = 'Survey Manager';
		}
		else if ($role == 'survey_owner')
		{
			$class = 'chip mentor';
			$text = 'Survey Owner';
		}

		echo "<span class='$class'>$text</span>";
	}
}