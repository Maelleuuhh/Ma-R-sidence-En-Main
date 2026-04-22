<?php

namespace core/models;

class Request
{
    private string $port, $method, $protocol, $host;
    private string $uri, $url, $query_string;
    private string $referrer, $user_agent, $ip_address, $ip_proxy;
    private string $browser_lang;

    public function __construct()
    {
        $this->port = $_SERVER["REMOTE_PORT"] ?? "";
        $this->method = $_SERVER["REQUEST_METHOD"] ?? "";
        $this->protocol =
            isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on"
                ? "https"
                : "http";
        $this->host = $_SERVER["HTTP_HOST"] ?? "";
        $this->uri = $_SERVER["REQUEST_URI"] ?? "";
        $this->url = $this->protocol . "://" . $this->host . $this->uri;
        $this->query_string = $_SERVER["QUERY_STRING"] ?? "";
        $this->referrer = $_SERVER["HTTP_REFERER"] ?? "";
        $this->user_agent = $_SERVER["HTTP_USER_AGENT"] ?? "";
        $this->ip_address = $_SERVER["REMOTE_ADDR"] ?? "";
        $this->ip_proxy = $_SERVER["HTTP_X_FORWARDED_FOR"] ?? "";
        $this->browser_lang = $_SERVER["HTTP_ACCEPT_LANGUAGE"] ?? "fr";
    }

    /**
     * Utile pour connaitre une propriété de la requête.
     */
    public function get(string $info): string
    {
        if (property_exists($this, $info)) {
            return $this->{$info};
        }

        die($info . " is not available in the request parameters.");
    }
}
?>
