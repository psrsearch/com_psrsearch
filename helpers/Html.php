<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Helpers;

class Html
{
	static function team_activity_navbar($active, $team_id)
	{
		$summary = ($active == 'summary') ? " id ='nav-active'" : '';
		$plots = ($active == 'all') ? " id ='nav-active'" : '';
		$bestplots = ($active == 'best') ? " id ='nav-active'" : '';
		$known = ($active == 'known') ? " id ='nav-active'" : '';
		$rfi = ($active == 'rfi') ? " id ='nav-active'" : '';
		$noise = ($active == 'noise') ? " id ='nav-active'" : '';
		$new = ($active == 'new') ? " id ='nav-active'" : '';


		if ($team_id == null)
		{
			$slug = '';
		}
		else
		{
			$slug = "$team_id";
		}

		echo "	<nav class='activity'>
				<div></div>
				<div></div>
			<div$plots><a href='/psrsearch/teams/$slug/plots/all'>All Plots</a></div>
			<div$bestplots><a href='/psrsearch/teams/$slug/plots/best'>Best Plots</a></div>
			<div$known><a href='/psrsearch/teams/$slug/plots/knownpulsars'>Known Pulsars</a></div>
			<div$new><a href='/psrsearch/teams/$slug/plots/newpulsars'>New Pulsars</a></div>
			<div$rfi><a href='/psrsearch/teams/$slug/plots/rfi'>RFI</a></div>
			<div$noise><a href='/psrsearch/teams/$slug/plots/noise'>Noise</a></div>
		</nav>";
	}

	static function activity_navbar($active, $member_id)
	{
		$summary = ($active == 'summary') ? " id ='nav-active'" : '';
		$plots = ($active == 'all') ? " id ='nav-active'" : '';
		$bestplots = ($active == 'best') ? " id ='nav-active'" : '';
		$known = ($active == 'known') ? " id ='nav-active'" : '';
		$rfi = ($active == 'rfi') ? " id ='nav-active'" : '';
		$noise = ($active == 'noise') ? " id ='nav-active'" : '';
		$new = ($active == 'new') ? " id ='nav-active'" : '';


		if ($member_id == null)
		{
			$slug = '';
		}
		else
		{
			$slug = "$member_id";
		}

		echo "	<nav class='activity'>
			<div$summary><a href='/psrsearch/activity/$slug'>Summary</a></div>
			<div$plots><a href='/psrsearch/activity/plots/$slug'>Plots</a></div>
			<div$bestplots><a href='/psrsearch/activity/best/$slug'>Best Plots</a></div>
			<div$known><a href='/psrsearch/activity/knownpulsars/$slug'>Known Pulsars</a></div>
			<div$new><a href='/psrsearch/activity/newpulsars/$slug'>New Pulsars</a></div>
			<div$rfi><a href='/psrsearch/activity/rfi/$slug'>RFI</a></div>
			<div$noise><a href='/psrsearch/activity/noise/$slug'>Noise</a></div>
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

	static function team_navbar($active, $role, $team_id)
	{
		if ($role == 'student')
		{
			$overview = ($active == 'overview') ? " id='nav-active'" : '';
			$plots  = ($active == 'plots') ? " id='nav-active'" : '';
			$summary = ($active == 'summary') ? " id='nav-active'" : '';

			echo "		<nav class='teams'>
				<div$overview><a href='/psrsearch/teams'>Overview</a></div>
				<div$plots><a href='/psrsearch/teams/$team_id/plots'>Plots</a></div>
				<div$summary><a href='/psrsearch/teams/summary'>Teams Summary</a></div>
			</nav>";
		}

		if ($role === 'teacher')
		{
			$view  = ($active == 'overview') ? " id='nav-active'" : '';
			$plots  = ($active == 'plots') ? " id='nav-active'" : '';
			$manage = ($active == 'manage') ? " id='nav-active'" : '';

			echo "		<nav class='teams'>
				<div$view><a href='/psrsearch/teams/$team_id'>Overview</a></div>
				<div$plots><a href='/psrsearch/teams/$team_id/plots'>Plots</a></div>
				<div$manage><a href='/psrsearch/teams/$team_id/manage'>Manage</a></div>
			</nav>";
		}
	}

	static function admin_navbar($active)
	{
		$dashboard  = ($active == 'dashboard') ? " id='nav-active'" : '';
		$teams = ($active == 'teams') ? " id='nav-active'" : '';
		$teachers = ($active == 'teachers') ? " id='nav-active'" : '';
		$members = ($active == 'members') ? " id='nav-active'" : '';
		$mentors = ($active == 'mentors') ? " id='nav-active'" : '';
		$astronomers = ($active == 'astronomers') ? " id='nav-active'" : '';
		$schools = ($active == 'schools') ? " id='nav-active'" : '';
		$certifications = ($active == 'certifications') ? " id='nav-active'" : '';

		echo "		<nav class='admin'>
			<div$dashboard><a href='/psrsearch/admin/dashboard'>Dashboard</a></div>
			<div$members><a href='/psrsearch/admin/members'>Members</a></div>
			<div$teams><a href='/psrsearch/admin/teams'>Teams</a></div>
			<div$certifications><a href='/psrsearch/admin/certifications'>Certifications</a></div>
			<div$teachers><a href='/psrsearch/admin/teachers'>Teachers</a></div>
			<div$mentors><a href='/psrsearch/admin/mentors'>Mentors</a></div>
			<div$astronomers><a href='/psrsearch/admin/astronomers'>Astronomers</a></div>
			<div$schools><a href='/psrsearch/admin/schools'>Schools</a></div>
		</nav>";
	}



	static function member_type_badge($member_type)
	{
		if ($member_type == 'student')
		{
			$class = 'chip student';
			$text = 'Team Member';
		}
		else if ($member_type == 'teacher')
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
}
