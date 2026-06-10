<?php
$link = mysql_connect('localhost', 'root', 'skdlxm01');
if (!$link) {
    die('Could not connect: ' . mysql_error());
}
mysql_select_db('opentutorials');
mysql_query("set session character_set_connection=utf8;");
mysql_query("set session character_set_results=utf8;");
mysql_query("set session character_set_client=utf8;");
