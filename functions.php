<?php

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($skillsInput) {
    $skillsArray = explode(',', $skillsInput);
    $cleanSkills = [];

    foreach ($skillsArray as $skill) {
        $skill = trim($skill);
        if ($skill !== "") {
            $cleanSkills[] = $skill;
        }
    }

    return $cleanSkills;
}
