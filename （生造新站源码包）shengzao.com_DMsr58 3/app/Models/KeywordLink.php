<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 关键词 → 链接 映射表，用于文章正文自动内链替换。
 *
 * 匹配规则（见 Article model 的 getProcessedContentAttribute）：
 *   - sort 降序（权重高优先），keyword 长的优先（避免短词嵌套在长词里先被替换）
 *   - 每篇文章每个关键词最多替换 max_replace 次（0 = 不限）
 *   - 跳过 <a> / <script> / <style> / <h1-h6> / <img alt> / <title> / <meta> 内的关键词
 */
class KeywordLink extends Model
{
    protected $table = 'cms_keyword_links';
    protected $primaryKey = 'id';
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = ['keyword', 'url', 'target', 'sort', 'max_replace', 'state'];

    /**
     * 取所有启用的关键词，按 sort 降序 + 关键词长度降序排列。
     * 缓存 10 分钟，避免每次文章详情都查库。
     */
    public static function active(): \Illuminate\Support\Collection
    {
        return cache()->remember('keyword_links_active', 600, function () {
            return self::where('state', 1)
                ->orderByDesc('sort')
                ->orderByRaw('CHAR_LENGTH(keyword) DESC')
                ->get();
        });
    }

    /**
     * 清缓存（增删改后调用）
     */
    public static function flushCache(): void
    {
        cache()->forget('keyword_links_active');
    }
}
