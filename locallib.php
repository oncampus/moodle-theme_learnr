<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Theme Boost Union Child - Local library
 *
 * @package    theme_learnr
 * @copyright  2023 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/* This file is empty by purpose.
You can add your Boost Union Child local functions here if you need to. */
// Begin DBN Update.
function theme_learnr_get_course_activities() {
    GLOBAL $CFG, $PAGE, $OUTPUT;
    // A copy of block_activity_modules.
    $course = $PAGE->course;
    $content = new stdClass();
    $modinfo = get_fast_modinfo($course);
    $modfullnames = array();

    $archetypes = array();

    foreach ($modinfo->cms as $cm) {
        // Exclude activities which are not visible or have no link (=label).
        if (!$cm->uservisible or !$cm->has_view()) {
            continue;
        }
        if (array_key_exists($cm->modname, $modfullnames)) {
            continue;
        }
        if (!array_key_exists($cm->modname, $archetypes)) {
            $archetypes[$cm->modname] = plugin_supports('mod', $cm->modname, FEATURE_MOD_ARCHETYPE, MOD_ARCHETYPE_OTHER);
        }
        if ($archetypes[$cm->modname] == MOD_ARCHETYPE_RESOURCE) {
            if (!array_key_exists('resources', $modfullnames)) {
                $modfullnames['resources'] = get_string('resources');
            }
        } else {
            $modfullnames[$cm->modname] = $cm->modplural;
        }
    }
    core_collator::asort($modfullnames);

    return $modfullnames;
}

/**
 * Returns the course header image url for the current course.
 *
 * Delegates to Boost Union, so the image source setting of its enhanced course header (course image, dedicated
 * course header image and/or global image) and the excluded course formats apply to LearnR as well.
 *
 * @return string|null The image url or null if no image should be shown.
 */
function theme_learnr_get_course_header_image_url() {
    $url = theme_boost_union_get_course_header_image_url();
    if (empty($url)) {
        return null;
    }
    return $url instanceof \core\url ? $url->out(false) : (string) $url;
}

/**
 * Maps the Boost Union text-on-image style of the stacked course header layout to the LearnR header class suffix.
 *
 * LearnR puts a dark background behind light text (class courseheaderimage-dark) and a light background behind
 * dark text (class courseheaderimage-light).
 *
 * @param string|false $textonimagestyle Value of the Boost Union setting courseheadertextonimagestyle.
 * @return string 'dark', 'light' or an empty string for no extra background.
 */
function theme_learnr_get_course_header_stacked_class($textonimagestyle) {
    if (is_string($textonimagestyle) && str_starts_with($textonimagestyle, 'light')) {
        return 'dark';
    }
    if (is_string($textonimagestyle) && str_starts_with($textonimagestyle, 'dark')) {
        return 'light';
    }
    return '';
}
// End DBN Update.