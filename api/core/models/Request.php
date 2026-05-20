<?php

namespace core\models;

// Uses
use core\middleware\Security;
use core\middleware\Json;
use core\middleware\Error;

/**
 * Récupération des données de la requête.
 * Objectif : simplifier l'accès aux informations essentielles,
 * dans le but de faciliter le traitement de la requête.
 */
class Request
{
    private string $port, $method, $protocol;
    private string $host, $uri, $url;
    private string $browser_lang;
    private string $session;
    private array  $body = [];

    /**
     * Stockage des données de la requête de l'utilisateur.
     * Vérification d'injection de code via la fonction clean de la classe Security.
     */
    public function __construct()
    {
        $this->port = $_SERVER["REMOTE_PORT"] ?? "";
        $this->method = $_SERVER["REQUEST_METHOD"] ?? "";
        $this->protocol = Security::sanitize(
            isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on"
                ? "https"
                : "http",
        );
        $this->host = Security::sanitize($_SERVER["HTTP_HOST"] ?? "");
        $this->uri = Security::sanitize($_SERVER["REQUEST_URI"] ?? "");
        $this->url = $this->protocol . "://" . $this->host . $this->uri;
        $this->browser_lang = Security::sanitize(
            $_SERVER["HTTP_ACCEPT_LANGUAGE"] ?? "fr",
        );
        $this->session = $_COOKIE["session"] ?? "";

        $contentType = $_SERVER["CONTENT_TYPE"] ?? "";
        if (str_contains($contentType, "application/json")) { //decode le Json du body
            $raw = file_get_contents("php://input");
            if (!empty($raw)) {
                $this->body = Json::decode($raw);
            }
        } elseif (str_contains($contentType, "multipart/form-data")) {
            $this->body = array_merge($_POST, $_FILES);
        }
    }
    /**
     * Getter pour les propriétés string (method, uri, session, host...)
     * Utilisé dans le Router : $this->request->get("method"), get("uri")
     */
    public function get(string $info): string
    {
        if (property_exists($this, $info) && is_string($this->{$info})) {
            return $this->{$info};
        }

        Error::reject(500, "$info is not available in the request parameters.");
    }

    public function getBody(): array
    {
        return $this->body;
    }

    /**
     * Getter pour un champ précis du body.
     * Utilisé dans les controllers : $this->request->input("email")
     */
    public function input(string $key): mixed
    {
        return $this->body[$key] ?? null;
    }
}
