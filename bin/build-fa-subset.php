<?php
/**
 * Builds the Font Awesome subset the plugin loads instead of the full stylesheet.
 *
 * Usage (from the plugin folder): php bin/build-fa-subset.php
 *
 * Reads  src/Frontend/assets/css/fontawesome.css (Font Awesome Free 6.2.0, 101 KB minified)
 * Writes src/Frontend/assets/css/fontawesome-subset.css  (the base classes, the @font-face
 *        rules and the icons below; same webfonts, so icons render exactly as before)
 *        src/Frontend/Helpers/fontawesome-subset-icons.php (every icon name in the subset,
 *        aliases included; EventfulForElementorIcons uses it to load the full stylesheet
 *        for a widget whose icon controls hold anything else)
 *
 * Icons kept: every fa-* class the plugin prints (scanned from src/), both arrows of every
 * carousel navigation set, the icon controls' defaults and recommended icons, and the
 * extras below. Run `gulp minifyCss` afterwards for the .min.css file. Re-run when a
 * template or script starts printing a new icon.
 */

if ('cli' !== PHP_SAPI) {
	exit(1);
}

$root = dirname(__DIR__);
$src  = $root . '/src/Frontend/assets/css/fontawesome.css';
$out  = $root . '/src/Frontend/assets/css/fontawesome-subset.css';
$list = $root . '/src/Frontend/Helpers/fontawesome-subset-icons.php';

// Not class names the plugin prints but icons a user is offered or may expect.
$extras = array(
	'tag', 'tags', 'map-marker', 'map-marker-alt', 'map-marked-alt', 'location-dot', 'phone', 'phone-alt',
	'blender-phone', 'user', 'clock', 'copy', 'dollar-sign', 'ticket-alt', 'ticket', 'calendar', 'calendar-alt',
	'folder', 'link', 'search', 'undo', 'envelope', 'plus', 'minus', 'chevron-down',
	'long-arrow-alt-left', 'long-arrow-alt-right', // the "Long Arrow" navigation set
	'facebook-f', 'twitter', 'x-twitter', 'linkedin-in', 'pinterest-p', 'instagram', 'vk', 'digg', 'tumblr',
	'reddit-alien', 'whatsapp', 'get-pocket', 'xing',
);
// Style classes, not icons.
$not_icons = array('fa-solid', 'fa-regular', 'fa-brands', 'fa-classic', 'fa-sharp', 'fa-fw');

$want = array_flip($extras);
$it   = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/src', FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
	$path = $file->getPathname();
	if (!preg_match('/\.(php|js)$/', $path) || preg_match('/\.min\.js$|swiper-bundle|bxslider|fontawesome-subset-icons\.php$/', $path)) {
		continue;
	}
	$code = file_get_contents($path);
	// Carousel navigation sets: the option key plus -left / -right (templates/carousel.php).
	if (preg_match("/'navigation_icons',.*?'options'\s*=>\s*\[(.*?)'default'/s", $code, $nav)) {
		foreach (array_unique(preg_match_all("/'(fa-[a-z0-9-]+)'\s*=>\s*\[/", $nav[1], $m) ? $m[1] : array()) as $set) {
			$want[substr($set, 3) . '-left']  = true;
			$want[substr($set, 3) . '-right'] = true;
		}
	}
	// Recommended icons in the icon controls.
	if (preg_match_all("/'recommended'\s*=>\s*\[(.*?)\n\s{16}\],/s", $code, $rec)) {
		foreach ($rec[1] as $block) {
			foreach (preg_match_all("/'([a-z0-9-]+)'\s*,/", $block, $m) ? $m[1] : array() as $name) {
				$want[preg_replace('/^fa-/', '', $name)] = true;
			}
		}
	}
	foreach (preg_match_all('/\bfa-([a-z0-9]+(?:-[a-z0-9]+)*)/', $code, $m) ? $m[1] : array() as $name) {
		if (!in_array('fa-' . $name, $not_icons, true)) {
			$want[$name] = true;
		}
	}
}

$css = file_get_contents($src);
if (false === $css) {
	fwrite(STDERR, "Cannot read $src\n");
	exit(1);
}
$license = preg_match('#^/\*!.*?\*/#s', ltrim($css), $lm) ? $lm[0] : '';
$css     = preg_replace('#/\*.*?\*/#s', '', $css);

// Top-level blocks, keeping @-rules with nested braces intact.
$blocks = array();
$depth  = 0;
$buf    = '';
for ($i = 0, $n = strlen($css); $i < $n; $i++) {
	$c    = $css[$i];
	$buf .= $c;
	if ('{' === $c) {
		$depth++;
	} elseif ('}' === $c) {
		$depth--;
		if (0 === $depth) {
			$blocks[] = trim($buf);
			$buf      = '';
		}
	}
}

$kept  = array();
$names = array();
foreach ($blocks as $b) {
	$sel  = trim(substr($b, 0, strpos($b, '{')));
	$body = substr($b, strpos($b, '{'));
	if (0 === strpos($sel, '@font-face')) {
		$kept[] = $b; // Same font files as the full stylesheet.
		continue;
	}
	if ('@' === $sel[0]) {
		continue; // Animations and other utilities the plugin does not use.
	}
	if (false !== strpos($body, 'content:')) {
		// An icon rule. Kept whole (every alias) when any of its names is wanted.
		$sels  = array_map('trim', explode(',', $sel));
		$found = array();
		foreach ($sels as $s) {
			if (preg_match('/^\.fa-([a-z0-9-]+):(?::)?before$/', $s, $m)) {
				$found[] = $m[1];
			}
		}
		if ($found && array_intersect($found, array_keys($want))) {
			$kept[] = $b;
			$names  = array_merge($names, $found);
		}
		continue;
	}
	// Base rules: those that target the family / style classes.
	if (preg_match('/(^|,)\s*(:root|:host|\.fa|\.fas|\.far|\.fab|\.fa-solid|\.fa-regular|\.fa-brands|\.fa-classic|\.fa-sharp)\s*(,|$)/', $sel)) {
		$kept[] = $b;
	}
}

$names   = array_values(array_unique($names));
sort($names);
$missing = array_values(array_diff(array_keys($want), $names));

$header = $license . "\n/* Subset for Eventful: the icons the plugin prints. Generated by bin/build-fa-subset.php. */\n";
file_put_contents($out, $header . implode("\n", $kept) . "\n");
file_put_contents(
	$list,
	"<?php\n// Generated by bin/build-fa-subset.php: icon names in fontawesome-subset.css.\n// phpcs:ignoreFile\nreturn " . var_export($names, true) . ";\n"
);
printf("Wrote %s (%d bytes, %d icons)\n", basename($out), filesize($out), count($names));
if ($missing) {
	printf("Not in Font Awesome 6.2.0 (left out): %s\n", implode(', ', $missing));
}
