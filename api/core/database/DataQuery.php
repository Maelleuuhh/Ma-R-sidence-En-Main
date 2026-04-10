<?php

namespace core/database/DataQuery;

class DataQuery
{
    public static function getName(session) {
        $query = QueryBuilder::select('name')
        ->from('User', 'u')
        ->where('u.session = :session', ['session' => session])
    }

    public static function getEmail(masession) {
        $query = QueryBuilder::select('email')
        ->from('User', 'u')
        ->where('u.session = :session', ['session' => session])
    }

    public static function getUser(masession) {
        $query = QueryBuilder::select('name', 'surname', 'email')
        ->from('User', 'u')
        ->where('u.session = :session', ['session' => session])
    }
}

?>
