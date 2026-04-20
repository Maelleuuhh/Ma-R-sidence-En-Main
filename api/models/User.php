<?php

namespace api\core\middleware\User;

use api\core\models\Cookie;

class User
{
    private string $email;
    private string $name;
    private string $surname;
    private Cookie $cookie;
    private array $roles;

    public function __construct(Cookie $userCookie)
    {
        $this->cookie = $userCookie;
    }
}

?>
