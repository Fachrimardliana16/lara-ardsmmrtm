<?php

declare(strict_types=1);

namespace Ardson;

/**
 * Bounded list pagination shared by admin endpoints.
 */
final class Paginate
{
    /**
     * @param list<array<string,mixed>> $rows
     * @return array{rows:list<array<string,mixed>>,total:int,limit:int,offset:int}
     */
    public static function rows(array $rows, Request $request): array
    {
        $limit = max(1, min(500, (int) ($request->query('limit', 200) ?: 200)));
        $offset = max(0, (int) ($request->query('offset', 0) ?: 0));
        return [
            'rows' => array_slice($rows, $offset, $limit),
            'total' => count($rows),
            'limit' => $limit,
            'offset' => $offset,
        ];
    }
}
