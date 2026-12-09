<?php

namespace KittyShare\Http;

/**
 * HTTP Request object
 */
class Request
{
    /**
     * @param Method                $method
     * @param string                $uri
     * @param array<string, string> $parameters
     */
    public function __construct(
        private Method $method,
        private string $uri,
        private array $parameters,
    ) {
    }

    public function getMethod(): Method
    {
        return $this->method;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    /**
     * @return array<string, string>
     */
    public function getUrlParams(): array
    {
        return $this->parameters;
    }

    /**
     * Returns a request header value.
     *
     * The usual header spelling is translated to its HTTP_* server variable.
     *
     * @param string      $name    The header name, for example "Accept-Language".
     * @param string|null $default Value returned when the header is absent.
     *
     * @return string|null The header value, or the default when it is missing.
     */
    public function header(string $name, ?string $default = null): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));

        if (!isset($_SERVER[$key]) || !is_string($_SERVER[$key])) {
            return $default;
        }

        return $_SERVER[$key];
    }

    public function urlParam(string $key, ?string $default = null): ?string
    {
        return $this->parameters[$key] ?? $default;
    }

    public function get(string $key, ?string $default = null): ?string
    {
        // I am just assuming the $_GET is an array of strings to strings. Which is not the case.
        if (!isset($_GET[$key]) || !is_string($_GET[$key])) {
            return $default;
        }

        /**
         * @var array<string, string> $_POST
         */
        return $_GET[$key];
    }

    public function post(string $key, ?string $default = null): ?string
    {
        // I am just assuming the $_POST is an array of strings to strings. Which is not the case.
        if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
            return $default;
        }

        /**
         * @var array<string, string> $_POST
         */
        return $_POST[$key];
    }
}
