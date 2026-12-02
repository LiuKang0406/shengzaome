<?php

namespace App\Http\Controllers\Home\Home;

use App\Http\Controllers\Home\Common\CommonController;
use App\Models\Article;
use App\Models\Column;
use Jenssegers\Agent\Agent;

class ArticleController extends CommonController
{
    public function details($category, $aid)
    {
        $article = new Article();
        $column = new Column();

        $typeinfo = $column->category($category);
        $top_category = $column->getTopCategory($typeinfo->id);

        // $previousArticle = Article::where('id', '<', $aid)->orderBy('id', 'desc')->first();
        // $nextArticle     = Article::where('id', '>', $aid)->orderBy('id', 'asc')->first();
        $articleData = $article->article($aid);

        // 说明书 ↔ 产品 双向关联
        $relatedManuals = collect();
        $relatedProducts = collect();
        if ($articleData) {
            if ($typeinfo->template_article === 'image-article') {
                $relatedManuals = Article::manualsForModel($articleData->conf_data['arccfg_xinghao'] ?? '');
            } elseif ($typeinfo->template_article === 'manual-article') {
                $relatedProducts = Article::productsByModels($articleData->conf_data['arccfg_models'] ?? '');
            }
        }

        $data = [
            'category' => $typeinfo,
            'top_category' => $top_category,
            'bread_crumb' => $column->bread_crumb($category),
            'children_category' => $column->children_tree($top_category->id),
            'article' => $articleData,
            'arclist' => $article,
            'relatedManuals' => $relatedManuals,
            'relatedProducts' => $relatedProducts,
            // 同栏目相关产品（排除当前文章），用于详情页底部推荐
            'related' => Article::arclist([$typeinfo->id], 6, 'id', 'desc')->reject(function ($item) use ($articleData) {
                return (int) $item->id === (int) $articleData->id;
            })->take(4),
        ];

        $agent = new Agent();

        if ($agent->isMobile()) {
            return view('Home/' . $typeinfo->template_article, $data);
        } else {
            return view('Home/' . $typeinfo->template_article, $data);
        }
    }
}
