<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class KeywordSearchService
{
    public function search(string $query)
    {
        return DB::table('chunks')
            ->select('*')
            ->whereRaw("MATCH(content) AGAINST(? IN NATURAL LANGUAGE MODE)", [$query])
            ->limit(5)
            ->get()
            ->map(function ($row) {
                return [
                    'payload' => [
                        'text' => $row->content,
                        'document_id' => $row->document_id
                    ],
                    'score' => 0.5 // base score
                ];
            });
    }
}