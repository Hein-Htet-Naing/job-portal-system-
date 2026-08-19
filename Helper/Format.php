<?php

namespace Helper;

use DateTime;

class Format
{
      public static function timeAgo(string $datetime): string
      {
            $time = new DateTime($datetime);
            $now = new DateTime();
            $diff = $now->diff($time);

            if ($diff->y > 0) return $diff->y . " year" . ($diff->y > 1 ? "s" : "") . " ago";
            if ($diff->m > 0) return $diff->m . " month" . ($diff->m > 1 ? "s" : "") . " ago";
            if ($diff->d > 1) return $diff->d . " days ago";
            if ($diff->d == 1) return "yesterday";
            if ($diff->h > 0) return $diff->h . " hour" . ($diff->h > 1 ? "s" : "") . " ago";
            if ($diff->i > 0) return $diff->i . " minute" . ($diff->i > 1 ? "s" : "") . " ago";
            return "just now";
      }
}
