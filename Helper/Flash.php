<?php

namespace Helper;

class Flash
{
      public static function set(string $key, string $message)
      {
            $_SESSION[$key] = $message;
      }
      public static  function get(string  $key)
      {
            if (!isset($_SESSION[$key])) {
                  return  null;
            }

            $value = $_SESSION[$key];
            unset($_SESSION[$key]);
            return $value;
      }
}
