<?php

class Validator {

    public static function required($data, $fields) {
        foreach ($fields as $field) {
            if (empty($data[$field])) {
                return "$field is required";
            }
        }
        return null;
    }
}
