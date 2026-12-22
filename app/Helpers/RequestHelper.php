<?php

namespace App\Helpers;

class RequestHelper
{
    public static function pageSize(int $limit = 20): int
    {
        $pageSize = (int)request()->query('page_size', 20);
        return $pageSize >= 1 && $pageSize <= $limit ? $pageSize : $limit;
    }

    public static function page(int $limit = 300): int
    {
        $page = (int)request()->query('page', 1);
        return $page >= 1 && $page <= $limit ? $page : $limit;
    }
}
