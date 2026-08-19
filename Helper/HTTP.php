<?php

namespace Helper;

class HTTP
{
      static $base = 'http://localhost/jobSeeker/';

      static function redirect(string $page, string $q = "")
      {
            // If absolute URL
            if (preg_match('/^https?:\/\//i', $page)) {
                  header("Location: $page");
                  exit;
            }

            // Internal redirect
            $page = ltrim($page, '/');
            $url = static::$base . $page;

            if ($q) {
                  $url .= "?$q";
            }

            header("Location: $url");
            exit;
      }
}
