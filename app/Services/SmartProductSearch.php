<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SmartProductSearch
{
    /**
     * Gợi ý sản phẩm theo thời gian thực: kết hợp LIKE đa từ + điểm tương đồng (similar_text) để hỗ trợ gõ sai nhẹ.
     */
    public function suggestions(string $q, int $limit = 8, int $candidateCap = 200): Collection
    {
        $q = trim($q);
        if (mb_strlen($q) < 2) {
            return collect();
        }

        $candidates = $this->candidateQuery($q)->limit($candidateCap)->get();

        $qLower = mb_strtolower($q);
        $tokens = $this->tokens($q);

        $scored = $candidates->map(function (Product $p) use ($q, $qLower, $tokens) {
            return [
                'product' => $p,
                'score' => $this->relevanceScore($q, $qLower, $tokens, $p),
            ];
        });

        return $scored
            ->sortByDesc('score')
            ->take($limit)
            ->pluck('product')
            ->values();
    }

    /**
     * Áp dụng điều kiện tìm kiếm “mềm” cho query builder (trang /search).
     */
    public function applySearchFilter(Builder $query, string $raw): void
    {
        $raw = trim($raw);
        if ($raw === '') {
            return;
        }

        $tokens = $this->tokens($raw);

        $query->where(function (Builder $w) use ($raw, $tokens) {
            $w->where('name', 'like', '%' . $raw . '%')
                ->orWhere('sku', 'like', '%' . $raw . '%')
                ->orWhere('description', 'like', '%' . $raw . '%');

            $w->orWhereHas('brand', function (Builder $b) use ($raw) {
                $b->where('name', 'like', '%' . $raw . '%');
            });

            foreach ($tokens as $t) {
                if (mb_strlen($t) < 2) {
                    continue;
                }
                $w->orWhere('name', 'like', '%' . $t . '%')
                    ->orWhere('sku', 'like', '%' . $t . '%');
            }
        });
    }

    private function candidateQuery(string $q): Builder
    {
        $tokens = $this->tokens($q);
        $prefix = mb_substr($q, 0, max(2, min(4, mb_strlen($q))));

        return Product::query()
            ->with(['brand'])
            ->active()
            ->inStock()
            ->where(function (Builder $w) use ($q, $tokens, $prefix) {
                $w->where('name', 'like', '%' . $q . '%')
                    ->orWhere('sku', 'like', '%' . $q . '%');

                $w->orWhereHas('brand', function (Builder $b) use ($q) {
                    $b->where('name', 'like', '%' . $q . '%');
                });

                foreach ($tokens as $t) {
                    if (mb_strlen($t) < 2) {
                        continue;
                    }
                    $w->orWhere('name', 'like', '%' . $t . '%')
                        ->orWhere('sku', 'like', '%' . $t . '%');
                }

                if (mb_strlen($prefix) >= 2) {
                    $w->orWhere('name', 'like', $prefix . '%')
                        ->orWhere('name', 'like', '%' . $prefix . '%');
                }
            });
    }

    /**
     * @return list<string>
     */
    private function tokens(string $q): array
    {
        $parts = preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_filter($parts, fn ($t) => mb_strlen($t) >= 2));
    }

    private function relevanceScore(string $q, string $qLower, array $tokens, Product $p): float
    {
        $name = mb_strtolower($p->name);
        $sku = mb_strtolower((string) $p->sku);
        $brand = mb_strtolower((string) ($p->brand?->name ?? ''));

        $score = 0.0;

        if (mb_strpos($name, $qLower) !== false) {
            $score += 1000.0;
            $score += min(50.0, 50.0 / (1 + abs(mb_strlen($name) - mb_strlen($q))));
        }

        if ($sku !== '' && mb_strpos($sku, $qLower) !== false) {
            $score += 800.0;
        }

        if ($brand !== '' && mb_strpos($brand, $qLower) !== false) {
            $score += 600.0;
        }

        foreach ($tokens as $t) {
            if (mb_strlen($t) < 2) {
                continue;
            }
            $tl = mb_strtolower($t);
            if (mb_strpos($name, $tl) !== false) {
                $score += 120.0;
            }
            if ($sku !== '' && mb_strpos($sku, $tl) !== false) {
                $score += 80.0;
            }
        }

        similar_text($q, $p->name, $pct);
        $score += (float) $pct;

        if ($sku !== '') {
            similar_text($q, $p->sku, $pctSku);
            $score += (float) $pctSku * 0.5;
        }

        // Gợi ý thêm khi chuỗi ASCII (tên model): khoảng cách Levenshtein nhỏ (PHP levenshtein chỉ hỗ trợ byte ASCII)
        if ($this->isAscii($q) && $this->isAscii($p->name) && strlen($q) <= 64) {
            $slice = substr($p->name, 0, min(strlen($p->name), strlen($q) + 8));
            if (strlen($q) <= 255 && strlen($slice) <= 255) {
                $lev = levenshtein($q, $slice);
                if ($lev >= 0 && $lev <= 2) {
                    $score += 40.0;
                } elseif ($lev >= 0 && $lev <= 4) {
                    $score += 15.0;
                }
            }
        }

        return $score;
    }

    private function isAscii(string $s): bool
    {
        return $s === '' || preg_match('/^[\x00-\x7F]+$/u', $s) === 1;
    }
}
