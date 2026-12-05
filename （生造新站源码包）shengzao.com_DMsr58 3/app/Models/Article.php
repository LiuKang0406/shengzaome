<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Column;
use App\Traits\BilingualFields;
class Article extends Model
{
    use BilingualFields;

    protected $table = 'cms_article';
    protected $primaryKey = "id";
    protected $fillable = ['*'];
    public    $timestamps = true;
    public    $incrementing = false;

    /**
     * 追加访问器：自动内链处理后的正文 HTML。
     */
    protected $appends = ['processed_content'];

    /**
     * 自动内链处理后的正文。
     * 当 autolink='1' 时，从 cms_keyword_links 取启用关键词，替换正文中的关键词为内链。
     */
    public function getProcessedContentAttribute(): string
    {
        return self::applyAutoLink((string) ($this->attributes['content'] ?? ''), $this->attributes['autolink'] ?? '0');
    }

    /**
     * 静态包装器：按 autolink 开关决定是否对 HTML 做内链替换。
     * video-article 等需要手动拆分 content 的模板可直接调用。
     */
    public static function applyAutoLink(string $html, $autolink = '0'): string
    {
        if ($html === '' || $autolink !== '1') {
            return $html;
        }
        $links = KeywordLink::active();
        if ($links->isEmpty()) {
            return $html;
        }
        return self::applyKeywordLinks($html, $links);
    }

    /**
     * 关键词内链替换核心函数。
     *
     * 策略（避免破坏 HTML）：
     *   1. 先把 <a>...</a>、<script>...</script>、<style>...</style>、
     *      <h1-h6>...</h1-h6>、<!-- --> 整体替换为占位符（保护区）
     *   2. 再把 <img [^>]*alt="..."[^>]*> 里的 alt 值替换为占位符
     *   3. 对剩余纯文本部分做关键词替换（长词优先、每词限次）
     *   4. 还原占位符
     *
     * @param  string                                      $html   原始 HTML
     * @param  \Illuminate\Support\Collection              $links  KeywordLink 集合
     * @return string
     */
    public static function applyKeywordLinks(string $html, $links): string
    {
        // ========== 第 1 步：标记保护区 ==========
        // 占位符：以 \x00 包裹的唯一 token（正常 HTML 不会出现 \x00）
        $placeholders = [];
        $counter = 0;
        $protect = function (string $chunk) use (&$placeholders, &$counter): string {
            $key = "\x00KWPH{$counter}\x00";
            $placeholders[$key] = $chunk;
            $counter++;
            return $key;
        };

        // 保护成对标签 + HTML 注释
        $tagsProtect = ['a', 'script', 'style', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
        $tagPattern = '#(?is)<!--.*?-->|<(' . implode('|', $tagsProtect) . ')\b[^>]*>.*?</\\1\s*>#';
        $html = preg_replace_callback($tagPattern, fn ($m) => $protect($m[0]), $html);

        // 保护 <img ... alt="..." ...> 的 alt 属性值（保留 img 标签本身，只保护 alt 内容）
        $html = preg_replace_callback(
            '#(?i)(<img\b[^>]*?\balt\s*=\s*)(["\'])(.*?)(\2)([^>]*>)#',
            function ($m) use ($protect) {
                $altValue = $protect($m[3]);
                return $m[1] . $m[2] . $altValue . $m[2] . $m[5];
            },
            $html
        );

        // 保护其它属性值（href、title、data-* 等），避免关键词刚好命中属性值
        $html = preg_replace_callback(
            '#(?is)\b([a-zA-Z_:-][a-zA-Z0-9_:-]*)\s*=\s*(["\'])(.*?)(\2)#',
            function ($m) use ($protect) {
                $attrName = strtolower($m[1]);
                // src、style、class 里出现的关键词也不该被替换，但它们的格式不像正文，保护起来
                if (in_array($attrName, ['href', 'src', 'action', 'poster', 'data-src'])) {
                    return $m[0]; // URL 里一般不会出现纯关键词，跳过
                }
                $attrValue = $protect($m[3]);
                return $m[1] . '=' . $m[2] . $attrValue . $m[2];
            },
            $html
        );

        // ========== 第 2 步：准备替换表 ==========
        // 去掉空关键词，按 "长度降序 → sort 降序" 自然排列
        $replacements = []; // [ keyword_lower => [ ['raw'=>..., 'url'=>..., 'target'=>..., 'max'=>...], ... ] ]
        foreach ($links as $link) {
            $kw = trim((string) $link->keyword);
            if ($kw === '') continue;
            $key = mb_strtolower($kw, 'UTF-8');
            $replacements[$key][] = [
                'raw'    => $kw,
                'url'    => $link->url,
                'target' => $link->target ?: '_blank',
                'max'    => (int) ($link->max_replace ?? 1),
                'used'   => 0,
            ];
        }
        // 按关键词长度降序
        uksort($replacements, function ($a, $b) {
            return mb_strlen($b, 'UTF-8') <=> mb_strlen($a, 'UTF-8');
        });

        // ========== 第 3 步：构建正则并替换 ==========
        // 一次性把所有关键词合并成 alternation，避免对同一段文本做 N 次扫描
        if (empty($replacements)) {
            goto RESTORE;
        }

        // 正则：(?i) 不区分大小写，匹配整个关键词（两边不能是字母/数字/下划线，避免 "weld" 匹配到 "welding"）
        // 但英文有连字符型号如 "SZ-1800"，中文无此问题。用 \b 对中文无效，所以：
        //   - 如果关键词含 ASCII 字母/数字，两边加 \b
        //   - 如果纯中文/非 ASCII，不加边界（中文词间无空格）
        // 简化方案：全部不加边界（对英文型号概率极低误命中），靠长词优先规避。
        $escaped = [];
        foreach (array_keys($replacements) as $k) {
            $escaped[] = preg_quote($k, '#');
        }
        $pattern = '#(' . implode('|', $escaped) . ')#iu';

        $usedGlobal = []; // keyword_lower => 已用次数（避免不同 url 的同关键词撞车）

        $html = preg_replace_callback($pattern, function ($m) use ($replacements, &$usedGlobal) {
            $hitLower = mb_strtolower($m[1], 'UTF-8');

            // 找到第一个还有配额的 entry
            foreach ($replacements[$hitLower] as &$entry) {
                // 该 entry 的本次调用内计数
                if ($entry['max'] > 0 && $entry['used'] >= $entry['max']) {
                    continue;
                }
                // 全局同关键词总次数（跨多个 entry 共享）
                $globalUsed = $usedGlobal[$hitLower] ?? 0;
                // 取第一个有配额的就停（不叠加多个 entry 的上限，简单化）
                $entry['used']++;
                $usedGlobal[$hitLower] = $globalUsed + 1;

                $url = htmlspecialchars($entry['url'], ENT_QUOTES, 'UTF-8');
                $target = htmlspecialchars($entry['target'], ENT_QUOTES, 'UTF-8');
                $class = ' class="auto-inner-link"';
                return '<a href="' . $url . '" target="' . $target . '" rel="noopener"' . $class . '>' . $m[1] . '</a>';
            }
            unset($entry);

            // 所有 entry 都耗尽 → 原文返回
            return $m[0];
        }, $html);

        // ========== 第 4 步：还原保护区 ==========
RESTORE:
        // 占位符之间可能有嵌套（极罕见但保险），循环直到全部还原
        $maxIter = 5;
        for ($i = 0; $i < $maxIter && !empty($placeholders); $i++) {
            $html = strtr($html, $placeholders);
            // 删掉已经替换的 key
            foreach (array_keys($placeholders) as $k) {
                if (strpos($html, $k) === false) {
                    unset($placeholders[$k]);
                }
            }
        }

        return $html;
    }

    /**
     * Return empty prefix for single-language mode
     */
    public static function localePrefix()
    {
        return '';
    }

    public    static $selectField = [
        'id',
        'cid',
        'title',
        'title_en',
        'slug',
        'sort',
        'flag',
        'click',
        'writer',
        'source',
        'litpic',
        'keywords',
        'keywords_en',
        'description',
        'description_en',
        'content',
        'content_en',
        'state',
        'target',
        'fabulous',
        'is_delete',
        'created_at'
    ];




    # 传递一个栏目ID获取所有后代栏目内容
    public static function arclist($cid=[],$row=10,$orderBy='id',$sortBy='desc',$flag=''){
        $cids=Column::getAllChildIds($cid);
        $list = self::select(self::$selectField)
        ->with('article_column')
        ->with('articlemfids')
        ->where(function ($query) use ($flag) {
            if ($flag) {
                $query->where('flag', $flag);
            }
        })
        ->where([
            ['state', '1'],
            ['is_delete', '1']
        ])
        ->whereIn('cid',$cids)
        ->orderBy($orderBy, $sortBy)
        ->take($row)
        ->get();
        foreach ($list as $item) {
            if(!file_exists(public_path($item->litpic)) || $item->litpic==''){
                $item->litpic="/Static/Default/default.jpg";
            }
            $item->arcurl = self::localePrefix() . '/' . $item->article_column->controller . '/' . ($item->slug ?: $item->id).'.html';
        }
        return $list;
    }

    public static function prev($aid,$cid){
        $prefix = self::localePrefix();
        $prevArticle = self::where('id', '<', $aid)
            ->with('article_column')
            ->where([
                ['cid',$cid],
                ['state', '1'],
                ['is_delete', '1']
            ])
            ->orderBy('id', 'desc')
            ->first();

        if($prevArticle){
            $label = 'Previous: ';
            $html = "<li>" . $label . "<a href='" . $prefix . "/" . $prevArticle->article_column->controller . '/' . ($prevArticle->slug ?: $prevArticle->id).'.html' . " '> ".$prevArticle->title." </a></li>";
        }else{
            $html ='';
        }
        return $html;
    }

    public static function next($aid){
        $prefix = self::localePrefix();
        $nextArticle = self::where('id', '>', $aid)
            ->with('article_column')
            ->where([
                ['state', '1'],
                ['is_delete', '1']
            ])
            ->orderBy('id', 'asc')
            ->first();
            if($nextArticle){
                $label = 'Next: ';
                $html = "<li>" . $label . "<a href='" . $prefix . "/" . $nextArticle->article_column->controller . '/' . ($nextArticle->slug ?: $nextArticle->id).'.html' . " '> ".$nextArticle->title." </a></li>";
            }else{
                $html ='';
            }
            return $html;
    }

    # 获取当前栏目下的所有文章
    public static function listarticle($category){
        $column = Column::where('controller', $category)->first();
        if (!$column) {
            abort(404, '栏目不存在');
        }
        $cid = Column::getAllChildIds([$column->id]);

        $list_article = self::select(self::$selectField)
        ->with('articlemfids')
        ->whereIn('cid', $cid)
        ->where([
            ['state', '1'],
            ['is_delete', '1']
        ])
         ->orderByRaw("FIELD(cid, " . implode(',', $cid) . ")")
        ->orderBy('sort', 'asc')
        ->paginate($column->pagination);

        $list_article->load('articlemfids');

        $page = request()->input('page');

        if($page>$list_article->lastPage()){
            abort(404, '列表不存在');
        }

        foreach ($list_article as $item) {
            if(!file_exists(public_path($item->litpic)) || $item->litpic==''){
                $item->litpic="/Static/Default/default.jpg";
            }
            $item->arcurl = self::localePrefix() . '/' . $item->article_column->controller . '/' . ($item->slug ?: $item->id).'.html';
        }
        return $list_article;
    }

    // 定义与Articlemfids模型的关联关系
    public function articlemfids()
    {
        return $this->hasMany(Articlemfids::class, 'aid', 'id');
    }

    // 定义访问器获取关联的数据
    public function getConfDataAttribute()
    {
        $confData = [];
        foreach ($this->articlemfids as $articlemfid) {
            $confData[$articlemfid->conf_name] = $articlemfid->conf_value;
        }
        return $confData;
    }

    # 获取文章
    public function article($aid){
        $query = $this->with('articlemfids')->where(
            [
                ['state', '1'],
                ['is_delete', '1']
            ]
        );
        // 数字按 ID 查，其余按 URL Slug 查
        if (is_numeric($aid)) {
            $query->where('id', $aid);
        } else {
            $query->where('slug', $aid);
        }
        $article = $query->first();
        if($article){
            return $article;
        }else{
            abort(404, '文章不存在');
        }
    }

    // 获取所有文档（不含回收站、不含审核状态的）用作生成sitemap
    public static function all_article()
    {
        $list = self::select(self::$selectField)->where([
            ['state', '1'],
            ['is_delete', '1']
        ])
        ->orderBy('id', 'desc')
        ->take(5000)
        ->get();

        foreach ($list as $item) {
            $item->arcurl = self::localePrefix() . '/' . $item->article_column->controller . '/' . ($item->slug ?: $item->id).'.html';
        }
        return $list;
    }

    # 关联模型
    public function article_column()
    {
        return $this->hasOne('App\Models\Column', 'id', 'cid'); //id:为被关联模型的自增ID字段  iid:为本模型的关联字段
    }

    /**
     * 按产品型号取对应说明书（说明书 arccfg_models 字段，多个型号用逗号分隔）
     */
    public static function manualsForModel($model)
    {
        $model = strtoupper(str_replace(' ', '', trim((string) $model)));
        if ($model === '') {
            return collect();
        }
        $aids = \Illuminate\Support\Facades\DB::table('cms_article_mfids')
            ->where('conf_name', 'arccfg_models')
            ->whereRaw("FIND_IN_SET(?, REPLACE(UPPER(conf_value), ' ', ''))", [$model])
            ->pluck('aid')->all();
        if (empty($aids)) {
            return collect();
        }
        return self::whereIn('id', $aids)
            ->where('state', '1')
            ->where('is_delete', '1')
            ->get()
            ->each(function ($item) {
                $item->arcurl = self::localePrefix() . '/' . $item->article_column->controller . '/' . ($item->slug ?: $item->id) . '.html';
            });
    }

    /**
     * 按说明书的适用型号取对应产品（与产品 arccfg_xinghao 匹配）
     */
    public static function productsByModels($models)
    {
        $list = array_values(array_filter(array_map(function ($m) {
            return strtoupper(str_replace(' ', '', trim($m)));
        }, explode(',', (string) $models))));
        if (empty($list)) {
            return collect();
        }

        $productCids = \App\Models\Column::where('template_article', 'image-article')->pluck('id')->all();
        if (empty($productCids)) {
            return collect();
        }

        $aids = \Illuminate\Support\Facades\DB::table('cms_article_mfids as m')
            ->join('cms_article as a', 'a.id', '=', 'm.aid')
            ->where('m.conf_name', 'arccfg_xinghao')
            ->whereIn('a.cid', $productCids)
            ->where(function ($q) use ($list) {
                foreach ($list as $model) {
                    $q->orWhereRaw("UPPER(REPLACE(TRIM(m.conf_value), ' ', '')) = ?", [$model]);
                }
            })
            ->pluck('m.aid')->all();
        if (empty($aids)) {
            return collect();
        }
        return self::whereIn('id', $aids)
            ->where('state', '1')
            ->where('is_delete', '1')
            ->get()
            ->each(function ($item) {
                $item->arcurl = self::localePrefix() . '/' . $item->article_column->controller . '/' . ($item->slug ?: $item->id) . '.html';
            });
    }

}
