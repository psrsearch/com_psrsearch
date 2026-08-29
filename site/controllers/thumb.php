<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

namespace Components\Psrsearch\Site\Controllers;

use Hubzero\Component\SiteController;
use \Components\Psrsearch\Models;

include_once dirname(dirname(__DIR__)) . DS . 'models' . DS . 'Certifications.php';

/**
 * On-demand thumbnail server for certification plot images.
 *
 * The full plot PNGs are ~1.2 MB each, so rendering a level's list with the
 * originals scaled in CSS is slow. This endpoint generates a small thumbnail
 * with GD, caches it on disk next to the source images, and serves it with
 * long-lived cache headers (so the browser re-fetches at most once a week).
 *
 * It deliberately extends the plain SiteController — NOT the psrsearch Base —
 * so it skips the per-request member/session/event-log machinery: the source
 * images are already public via the /static alias, so a public thumbnail
 * endpoint is consistent and avoids logging an event for every <img> on the
 * page.
 *
 * Route:  /psrsearch/certthumb/<plot_id>
 */
class Thumb extends SiteController
{
	/** Root of the /static alias (the Flask certification image store). */
	const STATIC_ROOT = '/var/www/flask/certification/psc/static';

	/** Thumbnail width in pixels (height scales to preserve aspect). */
	const MAXW = 300;

	public function displayTask()
	{
		$plot_id = Request::getInt('plot_id', 0);
		$plot = $plot_id ? Models\Certifications::plot($plot_id) : null;

		if (!$plot || (string) $plot['plot_filename'] === '')
		{
			$this->fail(404);
		}

		// Resolve the source path and confine it under the static root (the
		// path/filename come from the DB, but guard against traversal anyway).
		$root = realpath(self::STATIC_ROOT);
		$src  = realpath(self::STATIC_ROOT . '/' . $plot['plot_path'] . '/' . $plot['plot_filename']);

		if ($src === false || $root === false || strpos($src, $root . DIRECTORY_SEPARATOR) !== 0 || !is_file($src))
		{
			$this->fail(404);
		}

		$ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
		if (!in_array($ext, array('png', 'jpg', 'jpeg')))
		{
			$this->fail(404);
		}

		$mtime = filemtime($src);
		$cache_dir = self::STATIC_ROOT . '/certifications/thumbs';
		if (!is_dir($cache_dir))
		{
			@mkdir($cache_dir, 0755, true);
		}

		$etag  = md5($src) . '_' . $mtime . '_w' . self::MAXW;
		$cache = $cache_dir . '/' . $etag . '.png';

		if (!is_file($cache) && !$this->generate($src, $ext, $cache))
		{
			$this->fail(500);
		}

		$this->serve($cache, $etag);
	}

	/** Root for admin-uploaded certification media (images / videos). */
	const MEDIA_ROOT = self::STATIC_ROOT . '/certifications/media';

	/**
	 * Serve an uploaded certification media file (image or video) by name,
	 * streamed via the HubZero content server (inline, byte-range so video
	 * seeks). Public, like the plot images. Route: /psrsearch/certmedia/<name>.
	 */
	public function mediaTask()
	{
		$name = (string) Request::getVar('name', '', 'get');

		// Safe basename only — no path traversal.
		if ($name === '' || !preg_match('/^[A-Za-z0-9._-]+$/', $name))
		{
			$this->fail(404);
		}

		$root = realpath(self::MEDIA_ROOT);
		$path = $root ? realpath($root . '/' . $name) : false;

		if ($path === false || $root === false || strpos($path, $root . DIRECTORY_SEPARATOR) !== 0 || !is_file($path))
		{
			$this->fail(404);
		}

		$server = new \Hubzero\Content\Server();
		$server->serve_inline($path); // inline + byte-range

		exit;
	}

	/** Render a downscaled PNG thumbnail of $src into $dest. */
	private function generate($src, $ext, $dest)
	{
		$info = @getimagesize($src);
		if (!$info)
		{
			return false;
		}

		$w = (int) $info[0];
		$h = (int) $info[1];
		if ($w < 1 || $h < 1)
		{
			return false;
		}

		$img = ($ext === 'png') ? @imagecreatefrompng($src) : @imagecreatefromjpeg($src);
		if (!$img)
		{
			return false;
		}

		$nw = min(self::MAXW, $w);
		$nh = max(1, (int) round($h * $nw / $w));

		$thumb = imagecreatetruecolor($nw, $nh);
		imagecopyresampled($thumb, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

		// Write atomically so a partial file is never cached.
		$tmp = $dest . '.' . getmypid() . '.tmp';
		$ok = imagepng($thumb, $tmp, 6);
		imagedestroy($img);
		imagedestroy($thumb);

		if ($ok && is_file($tmp))
		{
			@rename($tmp, $dest);
			return true;
		}

		@unlink($tmp);
		return false;
	}

	/** Stream the cached thumbnail with conditional-GET + cache headers, then exit. */
	private function serve($file, $etag)
	{
		$inm = isset($_SERVER['HTTP_IF_NONE_MATCH']) ? trim($_SERVER['HTTP_IF_NONE_MATCH']) : '';
		if ($inm === '"' . $etag . '"')
		{
			header('HTTP/1.1 304 Not Modified');
			header('ETag: "' . $etag . '"');
			header('Cache-Control: public, max-age=604800');
			exit;
		}

		header('Content-Type: image/png');
		header('Content-Length: ' . filesize($file));
		header('Cache-Control: public, max-age=604800');
		header('ETag: "' . $etag . '"');
		readfile($file);
		exit;
	}

	private function fail($code)
	{
		$messages = array(404 => 'Not Found', 500 => 'Internal Server Error');
		header('HTTP/1.1 ' . $code . ' ' . ($messages[$code] ?? 'Error'));
		exit;
	}
}
