<?php
namespace App\Http\Controllers\Home\Common;
use App\Http\Controllers\Controller;
use App\Models\Webset;
use App\Models\Company;
use App\Models\Column;
use App\Models\Friendlinks;
use App\Models\Set;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class CommonController extends Controller
{
    // Helper: pick English value from JSON object, fall back to Chinese
    private function enOrZh($obj, $key)
    {
        $locale = app()->bound('app.locale_bilingual') ? app('app.locale_bilingual') : 'zh';
        if ($locale === 'en' && isset($obj->{$key.'_en'}) && !empty($obj->{$key.'_en'})) {
            return $obj->{$key.'_en'};
        }
        return isset($obj->{$key}) ? $obj->{$key} : '';
    }

    public function __construct()
    {
        $this->registerViewComposers();
    }

    private function registerViewComposers()
    {
        View::composer('Home.*', function ($view) {
            $locale = app()->bound('app.locale_bilingual') ? app('app.locale_bilingual') : 'zh';

            // === Company ===
            $subsite = app()->bound('app.subsite') ? app('app.subsite') : null;
            $overrides = app()->bound('app.subsite_overrides') ? app('app.subsite_overrides') : [];

            // 缓存键必须带 subsite，否则不同前缀共享默认缓存
            $companyKey = 'company_' . $locale . '_' . ($subsite ?? 'default');
            if (!Cache::has($companyKey)) {
                $companyRaw = (new Company())->first();
                $companyArr = json_decode($companyRaw->company, true);
                // Build localized object
                $company = new \stdClass();
                $allKeys = array_unique(array_merge(array_keys($companyArr), array_map(function($k){ return rtrim($k, '_en'); }, array_keys($companyArr))));
                foreach ($allKeys as $baseKey) {
                    $enKey = $baseKey . '_en';
                    if ($locale === 'en' && isset($companyArr[$enKey]) && !empty($companyArr[$enKey])) {
                        $company->$baseKey = $companyArr[$enKey];
                    } elseif (isset($companyArr[$baseKey])) {
                        $company->$baseKey = $companyArr[$baseKey];
                    } else {
                        $company->$baseKey = '';
                    }
                }
                // 应用 subsite overrides（数据库默认值上再覆盖，未声明的字段走默认）
                foreach ($overrides as $k => $v) {
                    if ($v !== null) { $company->$k = $v; }
                }
                Cache::put($companyKey, $company, 10);
            } else {
                $company = Cache::get($companyKey);
            }
            $view->with('company', $company);

            // === Set (kefu etc.) — no locale switch needed ===
            $setKey = 'set';
            if (!Cache::has($setKey)) {
                $set = (new Set())->first();
                $set = json_decode($set->set);
                if (!empty($set->kf_qq)) {
                    $set->kf_qq = explode('|', $set->kf_qq);
                } else {
                    $set->kf_qq = null;
                }
                Cache::put($setKey, $set, 10);
            } else {
                $set = Cache::get($setKey);
            }
            $view->with('set', $set);

            // === Webset ===
            $websetKey = 'webset_' . $locale;
            if (!Cache::has($websetKey)) {
                $websetRaw = (new Webset())->first();
                $websetArr = json_decode($websetRaw->webset, true);
                $webset = new \stdClass();
                $allKeys = array_unique(array_merge(array_keys($websetArr), array_map(function($k){ return rtrim($k, '_en'); }, array_keys($websetArr))));
                foreach ($allKeys as $baseKey) {
                    $enKey = $baseKey . '_en';
                    if ($locale === 'en' && isset($websetArr[$enKey]) && !empty($websetArr[$enKey])) {
                        $webset->$baseKey = $websetArr[$enKey];
                    } elseif (isset($websetArr[$baseKey])) {
                        $webset->$baseKey = $websetArr[$baseKey];
                    } else {
                        $webset->$baseKey = '';
                    }
                }
                Cache::put($websetKey, $webset, 10);
            } else {
                $webset = Cache::get($websetKey);
            }
            $view->with('webset', $webset);

            // === Nav (uses BilingualFields on Column model) ===
            $web_nav = Column::get_indexnav();
            // subsite 模式下给每个导航的 controller 字符串加前缀，让绝对路径自动变成 /user1/xxx
            if ($subsite !== null && is_array($web_nav)) {
                $prefix = '/' . $subsite;
                $prepend = function (&$item) use ($prefix, &$prepend) {
                    if (is_array($item)) {
                        if (isset($item['controller']) && is_string($item['controller']) && !str_starts_with($item['controller'], $prefix)) {
                            // controller 本来是 "/" 或 "/xxx"，加前缀后变成 "/user1" 或 "/user1/xxx"
                            $item['controller'] = $item['controller'] === '/'
                                ? $prefix
                                : $prefix . $item['controller'];
                        }
                        if (isset($item['dropdown']) && is_array($item['dropdown'])) {
                            foreach ($item['dropdown'] as &$sub) { $prepend($sub); }
                            unset($sub);
                        }
                    }
                };
                foreach ($web_nav as &$nav) { $prepend($nav); }
                unset($nav);
            }
            $view->with('web_nav', $web_nav);

            // === Index TDK ===
            $INDEXTDK = <<<EOF
                <title>{$webset->web_title}</title>
                <meta name="keywords" content="{$webset->web_keywords}"/>
                <meta name="description" content="{$webset->web_description}"/>
EOF;
            $view->with('INDEXTDK', $INDEXTDK);

            // === Site base URL（SEO canonical/OG 用） ===
            $view->with('baseUrl', rtrim(config('app.url', 'https://shengzaome.com'), '/'));

            // === Friendlinks ===
            if (!Cache::has('friendlinks')) {
                $friendlinks = Friendlinks::get_frientlinks(50);
                Cache::put('friendlinks', $friendlinks, 10);
            } else {
                $friendlinks = Cache::get('friendlinks');
            }
            $view->with('friendlinks', $friendlinks);
        });
    }
}
