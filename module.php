<?php

/**
 * @package Deadline
 */
// include classes
include "classes/deadline.php";
include "classes/dates.php";
// include config
include "config.php";
// init module
$Yaps->Deadline = new Deadline($Yaps->db);
// add module to modules list
$Yaps->addModule('Deadline', 'deadline', 'Deadline dates management', 'Deadline dates visualizer');

/**
 * navigation map for module
 */
function navmap_deadline()
{
    global $Yaps;
    echo "<p>";
    echo "<ul>";
    echo "<li><a href=" . $Yaps->config['site_path'] . "/deadline>Deadline</a>";
    echo "<ul>";
    echo "<li><a href=" . $Yaps->config['site_path'] . "/deadline/rchart>RChart</a>";
    if ($Yaps->user->is_logined()) {
        echo "<li><a href=" . $Yaps->config['site_path'] . "/deadline/dates>Dates</a>";
        echo "<ul>";
        echo "<li><a href=" . $Yaps->config['site_path'] . "/deadline/dates/newdate>New date</a>";
        echo "</ul>";
    }
    echo "</ul>";
    echo "</ul>";
}

/**
 * cuurent date in RFC2822
 */
function current_date()
{
    return date(DATE_RFC2822);
}
