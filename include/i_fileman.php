<?php
// Specify one of these constants for "iSortBy"...

define("FILE_NAME", 0);
define("FILE_EXT", 1);
define("FILE_PATH", 2);
define("FILE_TYPE", 3);
define("FILE_SIZE", 4);
define("FILE_CREATED", 5);
define("FILE_MODIFIED", 6);
define("FILE_ACCESSED", 7);
define("FILE_TITLE", 8);

define("ASCENDING", 1);
define("DESCENDING", -1);

function getPageTitle($oFile) {
    $f = fopen($oFile, "r");

    $strTitle = pathinfo($oFile, PATHINFO_FILENAME);
    $finished = false;

    while (!$finished && !feof($f)) {
        $strLine = fgets($f);
        if (!is_null($strLine)) {
            if (stripos($strLine, "<TITLE>") !== false) {
                $iTitleStart = stripos($strLine, "<TITLE>") + 7;
                $iTitleEnd = stripos($strLine, "</TITLE>") - 1;
                if ($iTitleEnd > $iTitleStart) {
                    $strTitle = substr($strLine, $iTitleStart, $iTitleEnd - $iTitleStart + 1);
                } else {
                    $strTitle = substr($strLine, $iTitleStart);
                    while (!$finished && !feof($f)) {
                        $strLine = fgets($f);
                        if (!is_null($strLine)) {
                            if (stripos($strLine, "</TITLE>") !== false) {
                                $iTitleEnd = stripos($strLine, "</TITLE>") - 1;
                                $strTitle .= " " . substr($strLine, 0, $iTitleEnd);
                            } else {
                                $strTitle .= " " . $strLine;
                            }
                            $finished = true;
                        }
                    }
                }
                $finished = true;
            }
        }
    }

    fclose($f);
    return $strTitle;
}


// Example usage
// $arrFiles = [];
// $fileCount = getSortedDir($arrFiles, "/path/to/directory", FILE_NAME, ASCENDING);
// print_r($arrFiles);
?>
